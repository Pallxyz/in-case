@props([
    'items',                // barang aktif milik pengguna (sudah terdaftar)
    'selected' => [],       // id barang yang tercentang
    'prefix' => 'pick',
])

@php
    $oldNew = collect(old('new_items', []))
        ->map(fn ($r) => [
            'name' => (string) ($r['name'] ?? ''),
            'rfid_uid' => (string) ($r['rfid_uid'] ?? ''),
            'is_valuable' => ! empty($r['is_valuable']),
        ])->values();
@endphp

<div x-data="itemsPicker({ rows: @js($oldNew), pollUrl: @js(route('items.scan-poll')) })" class="flex flex-col gap-5">

    {{-- ============ BARANG YANG SUDAH TERDAFTAR ============ --}}
    <div>
        <p class="mb-2 text-sm font-medium text-foreground">Pilih dari barang yang sudah terdaftar</p>

        @if ($items->isEmpty())
            <p class="rounded-xl border border-dashed border-border px-4 py-3 text-sm text-muted-foreground">
                Belum ada barang terdaftar. Tambahkan barang baru di bawah.
            </p>
        @else
            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-border bg-background px-3.5 py-2.5 text-sm text-foreground transition-colors hover:bg-muted">
                        <input type="checkbox" name="item_ids[]" value="{{ $item->id }}"
                            @checked(in_array($item->id, old('item_ids', $selected)))
                            class="h-4 w-4 shrink-0 rounded border-border text-primary focus:ring-2 focus:ring-primary/30">
                        <span class="min-w-0 flex-1">
                            <span class="block truncate">{{ $item->name }}</span>
                            @unless ($item->rfid_uid)
                                <span class="block text-[11px] text-warning">Belum ada stiker</span>
                            @endunless
                        </span>
                    </label>
                @endforeach
            </div>
        @endif

        @error('item_ids.*')
            <p class="mt-1.5 text-xs font-medium text-destructive">{{ $message }}</p>
        @enderror
    </div>

    {{-- ============ BARANG BARU ============ --}}
    <div>
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-foreground">Barang baru</p>
            <button type="button" @click="add()"
                class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-primary bg-primary/5 px-3.5 text-xs font-semibold text-primary hover:bg-primary/10">
                <x-icon.plus class="h-3.5 w-3.5" />
                Tambah barang baru
            </button>
        </div>
        <p class="mt-1 text-xs text-muted-foreground">
            Barang yang belum ada di daftarmu. Setelah disimpan, barangnya otomatis terdaftar dan masuk ke daftar bawaan kegiatan ini.
        </p>

        <div class="mt-3 flex flex-col gap-3">
            <template x-for="(row, i) in rows" :key="row.key">
                <div class="rounded-xl border border-border bg-background p-3.5">
                    <div class="flex items-start gap-2">
                        <div class="grid min-w-0 flex-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-muted-foreground">Nama barang</label>
                                <input type="text" :name="`new_items[${i}][name]`" x-model="row.name" placeholder="Mis. Power bank"
                                    class="block w-full rounded-lg border border-border bg-card px-3 py-2.5 text-sm text-foreground placeholder:text-muted-foreground/70 focus:border-primary focus:outline-none focus:ring-4 focus:ring-primary/10">
                                <template x-if="errors[`new_items.${i}.name`]">
                                    <p class="mt-1 text-xs font-medium text-destructive" x-text="errors[`new_items.${i}.name`]"></p>
                                </template>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-muted-foreground">Stiker RFID (boleh dikosongkan dulu)</label>
                                <div class="flex gap-2">
                                    <input type="text" :name="`new_items[${i}][rfid_uid]`" x-model="row.rfid_uid" placeholder="Pindai atau ketik UID"
                                        class="block w-full min-w-0 rounded-lg border border-border bg-card px-3 py-2.5 font-mono text-sm text-foreground placeholder:font-sans placeholder:text-muted-foreground/70 focus:border-primary focus:outline-none focus:ring-4 focus:ring-primary/10">
                                    <button type="button" @click="scan(i)" :disabled="scanning !== null"
                                        class="shrink-0 whitespace-nowrap rounded-lg border border-primary bg-primary/5 px-3 text-xs font-semibold text-primary hover:bg-primary/10 disabled:opacity-60">
                                        <span x-text="scanning === i ? 'Menunggu…' : 'Pindai'"></span>
                                    </button>
                                </div>
                                <p class="mt-1 text-xs" :class="row.scanError ? 'text-destructive' : 'text-muted-foreground'" x-show="row.scanMsg" x-text="row.scanMsg"></p>
                                <template x-if="errors[`new_items.${i}.rfid_uid`]">
                                    <p class="mt-1 text-xs font-medium text-destructive" x-text="errors[`new_items.${i}.rfid_uid`]"></p>
                                </template>
                            </div>
                        </div>
                        <button type="button" @click="remove(i)" aria-label="Hapus baris ini"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-muted-foreground hover:bg-destructive/10 hover:text-destructive">
                            <x-icon.x-mark class="h-4 w-4" />
                        </button>
                    </div>

                    <label class="mt-3 flex cursor-pointer items-center gap-2 text-sm text-foreground">
                        <input type="checkbox" :name="`new_items[${i}][is_valuable]`" value="1" x-model="row.is_valuable"
                            class="h-4 w-4 rounded border-border text-primary focus:ring-2 focus:ring-primary/30">
                        Barang berharga
                    </label>
                </div>
            </template>

            <p x-show="rows.length === 0" class="text-xs text-muted-foreground">
                Belum ada barang baru. Klik "Tambah barang baru" kalau ada yang belum terdaftar.
            </p>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function itemsPicker(cfg) {
                let seq = 0;
                const mk = (r = {}) => ({ key: ++seq, name: r.name || '', rfid_uid: r.rfid_uid || '', is_valuable: !!r.is_valuable, scanMsg: '', scanError: false });

                return {
                    rows: (cfg.rows || []).map(mk),
                    errors: @js($errors->getMessages() ? collect($errors->getMessages())->map(fn ($m) => $m[0])->all() : []),
                    scanning: null,
                    timer: null,

                    add() { this.rows.push(mk()); },

                    remove(i) {
                        if (this.scanning === i) this.stopScan();
                        this.rows.splice(i, 1);
                        this.errors = {};
                    },

                    stopScan() {
                        clearInterval(this.timer);
                        this.timer = null;
                        this.scanning = null;
                    },

                    // Tempelkan stiker ke box: server menyimpan UID terakhir yang belum terdaftar.
                    scan(i) {
                        if (this.scanning !== null) return;

                        const row = this.rows[i];
                        const startedAt = new Date().toISOString();
                        let left = 15;

                        this.scanning = i;
                        row.scanError = false;
                        row.scanMsg = 'Tempelkan stiker ke box… (' + left + ' dtk)';

                        this.timer = setInterval(() => {
                            left--;

                            fetch(cfg.pollUrl + '?since=' + encodeURIComponent(startedAt), { headers: { Accept: 'application/json' } })
                                .then((res) => res.json())
                                .then((data) => {
                                    if (data.found) {
                                        row.rfid_uid = data.uid;
                                        row.scanMsg = 'Stiker terbaca: ' + data.uid;
                                        this.stopScan();
                                    } else if (left <= 0) {
                                        row.scanMsg = 'Tidak ada stiker yang terbaca. Coba lagi.';
                                        row.scanError = true;
                                        this.stopScan();
                                    } else {
                                        row.scanMsg = 'Tempelkan stiker ke box… (' + left + ' dtk)';
                                    }
                                })
                                .catch(() => {
                                    row.scanMsg = 'Gagal terhubung ke server.';
                                    row.scanError = true;
                                    this.stopScan();
                                });
                        }, 1500);
                    },
                };
            }
        </script>
    @endpush
@endonce