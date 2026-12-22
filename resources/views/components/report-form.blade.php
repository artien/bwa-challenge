@props(['report', 'properties', 'months', 'action', 'cancel', 'button', 'method' => 'post'])
@php
    $invalid = fn (string $name, ?string $hint = null) => new Illuminate\Support\HtmlString(collect([
        'aria-invalid' => $errors->has($name) ? 'true' : null,
        'aria-describedby' => trim(($errors->has($name) ? "$name-error " : '').$hint) ?: null,
    ])->filter()->map(fn ($value, $key) => "$key=\"$value\"")->implode(' '));
@endphp

{{-- novalidate: semua aturan dicek di backend, jadi pesannya selalu sama dan berbahasa Indonesia. --}}
<form method="post" action="{{ $action }}" class="panel mt-6 max-w-3xl p-5 sm:p-8" novalidate>
    @csrf
    @method($method)

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="property_id" class="mb-1.5 block font-semibold">Properti</label>
            <select id="property_id" name="property_id" class="field" data-property-select {{ $invalid('property_id') }}>
                <option value="">Pilih properti</option>
                @foreach ($properties as $property)
                    <option value="{{ $property->id }}" data-units="{{ $property->total_units }}" @selected(old('property_id', $report->property_id) == $property->id)>{{ $property->name }}</option>
                @endforeach
            </select>
            <x-error name="property_id" />
        </div>

        <div>
            <label for="period_month" class="mb-1.5 block font-semibold">Bulan</label>
            <select id="period_month" name="period_month" class="field" {{ $invalid('period_month') }}>
                <option value="">Pilih bulan</option>
                @foreach ($months as $value => $label)
                    <option value="{{ $value }}" @selected(old('period_month', $report->period_month) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-error name="period_month" />
        </div>

        <div class="sm:col-span-2 sm:w-[calc(50%-0.75rem)]">
            <label for="occupied_units" class="mb-1.5 block font-semibold">Unit terisi</label>
            <input id="occupied_units" name="occupied_units" inputmode="numeric" autocomplete="off" class="field" value="{{ old('occupied_units', $report->occupied_units) }}" {{ $invalid('occupied_units', 'occupied_units-hint') }}>
            <p id="occupied_units-hint" class="mt-1.5 text-sm text-soft">Unit dengan penyewa aktif pada akhir bulan</p>
            <x-error name="occupied_units" />
        </div>

        @foreach (['rent_collected' => ['Sewa diterima', 'Total yang sudah dibayar penyewa'], 'rent_outstanding' => ['Tunggakan', 'Yang belum dibayar sampai akhir bulan. Isi 0 jika lunas']] as $name => [$label, $hint])
            <div>
                <label for="{{ $name }}" class="mb-1.5 block font-semibold">{{ $label }} (Rp)</label>
                <input id="{{ $name }}" name="{{ $name }}" inputmode="numeric" autocomplete="off" class="field" value="{{ old($name, $report->$name) }}" data-rupiah="{{ $name }}-hint" {{ $invalid($name, "$name-hint") }}>
                <p id="{{ $name }}-hint" data-hint="{{ $hint }}" class="mt-1.5 text-sm text-soft">{{ $hint }}</p>
                <x-error :$name />
            </div>
        @endforeach

        <fieldset class="sm:col-span-2" {{ $invalid('status') }}>
            <legend class="mb-1.5 font-semibold">Status</legend>
            <div class="flex flex-wrap gap-x-8">
                @foreach (['draft' => 'Draft, masih perlu dicek', 'final' => 'Final, angka sudah cocok'] as $value => $label)
                    <label class="flex min-h-11 items-center gap-2.5">
                        <input type="radio" name="status" value="{{ $value }}" class="size-5 accent-shade" @checked(old('status', $report->status->value) === $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
            <x-error name="status" />
        </fieldset>

        <div class="sm:col-span-2">
            <label for="notes" class="mb-1.5 block font-semibold">Catatan <span class="font-normal text-soft">(opsional)</span></label>
            <textarea id="notes" name="notes" rows="3" class="field" {{ $invalid('notes') }}>{{ old('notes', $report->notes) }}</textarea>
            <x-error name="notes" />
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button class="btn btn-primary">{{ $button }}</button>
        <a href="{{ $cancel }}" class="btn btn-quiet">Batal</a>
    </div>
</form>
