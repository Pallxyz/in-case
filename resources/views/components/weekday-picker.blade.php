@props(['selected' => [], 'idPrefix' => 'wd'])

{{-- Pilihan hari untuk jadwal mingguan. Kosong = kegiatan tidak berulang. --}}
<fieldset>
    <legend class="mb-1 text-sm font-medium text-foreground">Ulangi tiap minggu (opsional)</legend>
    <p class="mb-2.5 text-xs text-muted-foreground">
        Pada hari yang dipilih, kegiatan ini otomatis aktif dengan tanggal hari itu. Cocok untuk kegiatan rutin yang harinya beda-beda.
    </p>
    <div class="flex flex-wrap gap-2">
        @foreach (\App\Models\Activity::DAY_NAMES as $num => $name)
            <label for="{{ $idPrefix }}-{{ $num }}" class="cursor-pointer">
                <input type="checkbox" id="{{ $idPrefix }}-{{ $num }}" name="weekdays[]" value="{{ $num }}"
                    @checked(in_array($num, array_map('intval', (array) $selected), true))
                    class="peer sr-only">
                <span class="inline-flex min-h-11 min-w-14 items-center justify-center rounded-lg border border-border bg-background px-3.5 text-sm font-semibold text-foreground transition-colors hover:bg-muted peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:ring-4 peer-focus-visible:ring-primary/20">
                    {{ mb_substr($name, 0, 3) }}
                </span>
            </label>
        @endforeach
    </div>
    @error('weekdays.*')
        <p class="mt-1.5 text-xs font-medium text-destructive">Hari tidak valid.</p>
    @enderror
</fieldset>