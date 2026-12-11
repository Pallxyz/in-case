<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Services\PackingChecklistService;
use App\Services\ReturnCheckService;
use App\Services\ScanModeService;
use App\Services\WeeklyScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(
        private PackingChecklistService $checklist,
        private ReturnCheckService $returns,
        private ScanModeService $modes,
        private WeeklyScheduleService $schedule,
    ) {}

    /** Daftar kegiatan milik pengguna + form buat kegiatan baru. */
    public function index(): View
    {
        $user = Auth::user();
        $this->schedule->syncFor($user);

        $activities = Activity::where('user_id', $user->id)
            ->withCount('items')
            ->orderByDesc('is_active')
            ->latest()
            ->get();

        $items = $user->items()->where('status', 'active')->orderBy('name')->get();

        return view('activities.index', compact('activities', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $activity = DB::transaction(function () use ($data) {
            $activity = Activity::create([
                'user_id' => Auth::id(),
                'name' => trim($data['name']),
                'trip_date' => $data['trip_date'] ?? today()->toDateString(),
                'weekdays' => $this->weekdays($data),
            ]);

            $activity->items()->sync($this->itemIdsFor($data));

            return $activity;
        });

        // Kegiatan pertama langsung jadi aktif supaya scan langsung berfungsi.
        if (! Auth::user()->activeActivity) {
            $activity->activate();
        }

        $this->schedule->forget(Auth::user());

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Kegiatan dibuat.');
    }

    /** Dasbor satu kegiatan: checklist berangkat + cek pulang. */
    public function show(Activity $activity): View
    {
        abort_if($activity->user_id !== Auth::id(), 403);

        $list = $this->checklist->listItems($activity);
        $scannedIds = $this->checklist->scannedIds($activity);

        $packedCount = $list->filter(fn ($item) => $scannedIds->contains($item->id))->count();
        $totalItems = $list->count();
        $progress = $totalItems > 0 ? (int) round(($packedCount / $totalItems) * 100) : 0;

        // Barang yang discan tapi tidak ada di daftar kegiatan.
        $extraItems = $this->returns->packedItems($activity)
            ->reject(fn ($item) => $list->contains('id', $item->id))
            ->values();

        $mode = $this->modes->current(Auth::user());
        $returnCheckOpen = $this->returns->isOpen($activity, $mode);
        $notReturned = $returnCheckOpen ? $this->returns->unreturned($activity) : collect();
        $resolutions = $returnCheckOpen ? $this->returns->resolutions($activity) : collect();

        $allItems = Auth::user()->items()->where('status', 'active')->orderBy('name')->get();
        $selectedIds = $activity->items()->pluck('items.id');

        return view('activities.show', compact(
            'activity',
            'list',
            'scannedIds',
            'packedCount',
            'totalItems',
            'progress',
            'extraItems',
            'returnCheckOpen',
            'notReturned',
            'resolutions',
            'allItems',
            'selectedIds',
        ));
    }

    /** Ubah nama, tanggal, dan daftar barang kegiatan. */
    public function update(Request $request, Activity $activity): RedirectResponse
    {
        abort_if($activity->user_id !== Auth::id(), 403);

        $data = $this->validated($request, $activity);

        DB::transaction(function () use ($activity, $data) {
            $activity->update([
                'name' => trim($data['name']),
                'trip_date' => $data['trip_date'] ?? $activity->trip_date,
                'weekdays' => $this->weekdays($data),
            ]);

            $activity->items()->sync($this->itemIdsFor($data));
        });

        $this->schedule->forget(Auth::user());

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Kegiatan diperbarui.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        abort_if($activity->user_id !== Auth::id(), 403);

        $activity->delete();

        return redirect()
            ->route('activities.index')
            ->with('success', 'Kegiatan dihapus.');
    }

    /** Jadikan kegiatan ini yang dipakai untuk scan. */
    public function activate(Activity $activity): RedirectResponse
    {
        abort_if($activity->user_id !== Auth::id(), 403);

        $activity->activate();
        $this->modes->clear(Auth::user());

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', "\"{$activity->name}\" sekarang aktif.");
    }

    /** Ulangi kegiatan dengan daftar yang sama di tanggal baru (scan lama tidak dihitung lagi). */
    public function restart(Request $request, Activity $activity): RedirectResponse
    {
        abort_if($activity->user_id !== Auth::id(), 403);

        $data = $request->validate(['trip_date' => ['nullable', 'date', 'after_or_equal:today']], [
            'trip_date.date' => 'Tanggalnya tidak valid.',
            'trip_date.after_or_equal' => 'Tanggal tidak boleh hari yang sudah lewat.',
        ]);

        $activity->activate();
        $activity->restart($data['trip_date'] ?? null);
        $this->modes->clear(Auth::user());

        $when = $activity->fresh()->trip_date->locale('id')->translatedFormat('j F Y');

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', "Kegiatan diulang untuk {$when}. Scan berangkat mulai dari awal.");
    }

    private function validated(Request $request, ?Activity $activity = null): array
    {
        // Tanggal tidak boleh di masa lalu, kecuali tanggal lama kegiatan yang memang tidak diubah.
        $dateRules = ['nullable', 'date'];
        if (! $activity || $request->input('trip_date') !== $activity->trip_date->toDateString()) {
            $dateRules[] = 'after_or_equal:today';
        }

        // Baris barang baru yang kosong total dibuang (nomor barisnya dipertahankan
        // supaya pesan error tetap menunjuk baris yang benar di form).
        if (is_array($request->input('new_items'))) {
            $request->merge(['new_items' => array_filter(
                $request->input('new_items'),
                fn ($row) => is_array($row) && (filled($row['name'] ?? null) || filled($row['rfid_uid'] ?? null)),
            )]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'trip_date' => $dateRules,
            'weekdays' => ['nullable', 'array'],
            'weekdays.*' => ['integer', 'between:1,7'],
            'item_ids' => ['nullable', 'array'],
            'item_ids.*' => ['integer', Rule::exists('items', 'id')->where('user_id', Auth::id())],
            'new_items' => ['nullable', 'array', 'max:30'],
            'new_items.*.name' => ['required', 'string', 'max:255'],
            'new_items.*.rfid_uid' => ['nullable', 'string', 'max:255', 'unique:items,rfid_uid'],
            'new_items.*.is_valuable' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kegiatan wajib diisi.',
            'trip_date.after_or_equal' => 'Tanggal tidak boleh hari yang sudah lewat.',
            'new_items.*.name.required' => 'Nama barang wajib diisi.',
            'new_items.*.rfid_uid.unique' => 'Stiker RFID ini sudah dipakai barang lain.',
        ]);

        // Stiker yang sama tidak boleh dipakai dua barang baru sekaligus.
        $seen = [];
        $dupes = [];
        foreach ($data['new_items'] ?? [] as $i => $row) {
            $uid = trim((string) ($row['rfid_uid'] ?? ''));
            if ($uid === '') {
                continue;
            }
            if (isset($seen[$uid])) {
                $dupes["new_items.{$i}.rfid_uid"] = 'Stiker RFID ini sudah dipakai barang baru lain di form ini.';
            }
            $seen[$uid] = true;
        }
        if ($dupes) {
            throw ValidationException::withMessages($dupes);
        }

        return $data;
    }

    /** Hari berulang: unik, urut, atau null kalau tidak ada yang dipilih. */
    private function weekdays(array $data): ?array
    {
        $days = collect($data['weekdays'] ?? [])->map(fn ($d) => (int) $d)->unique()->sort()->values()->all();

        return $days ?: null;
    }

    /** Barang yang dicentang + barang baru yang ditambahkan lewat form kegiatan. */
    private function itemIdsFor(array $data): array
    {
        $ids = $this->ownedItemIds($data['item_ids'] ?? []);

        return array_values(array_unique(array_merge($ids, $this->createNewItems($data['new_items'] ?? []))));
    }

    /**
     * Daftarkan barang baru dari form kegiatan. Kalau namanya sama dengan barang yang
     * sudah ada, barang lama itu yang dipakai (tidak dibuat dobel).
     */
    private function createNewItems(array $rows): array
    {
        $user = Auth::user();
        $ids = [];

        foreach ($rows as $row) {
            $name = trim($row['name']);
            $uid = filled($row['rfid_uid'] ?? null) ? trim($row['rfid_uid']) : null;

            $item = $user->items()->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();

            if ($item) {
                $changes = ['status' => 'active'];
                if ($uid && ! $item->rfid_uid) {
                    $changes['rfid_uid'] = $uid;
                }
                $item->update($changes);
            } else {
                $item = $user->items()->create([
                    'name' => $name,
                    'rfid_uid' => $uid,
                    'quantity' => 1,
                    'is_valuable' => ! empty($row['is_valuable']),
                    'status' => 'active',
                ]);
            }

            $ids[] = $item->id;
        }

        return $ids;
    }

    /** Hanya id barang milik pengguna yang dipakai (dicek ulang demi keamanan). */
    private function ownedItemIds(array $ids): array
    {
        return Auth::user()->items()->whereIn('id', $ids)->pluck('id')->all();
    }
}