<x-layout :title="$report->property->name.' '.$report->monthLabel()">
    <p><a href="{{ route('reports.index') }}" class="link">Semua laporan</a></p>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1>{{ $report->property->name }}</h1>
            <p class="mt-1 flex items-center gap-3 text-lg">{{ $report->monthLabel() }} <x-status :status="$report->status" /></p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.pdf', $report) }}" class="btn btn-quiet">Unduh PDF</a>
            @can('update', $report)
                <a href="{{ route('reports.edit', $report) }}" class="btn btn-primary">Ubah</a>
                <x-delete-report :$report />
            @endcan
        </div>
    </div>

    <div class="panel mt-6 grid gap-8 p-6 md:grid-cols-[auto_1fr] md:gap-12 md:p-8">
        <div>
            <x-facade :total="$report->property->total_units" :occupied="$report->occupied_units" large />
            <p class="mt-3 text-2xl font-bold">{{ $report->occupancyPercent() }}% terisi</p>
            <p class="text-soft">{{ $report->occupied_units }} dari {{ $report->property->total_units }} unit</p>
        </div>

        <dl class="grid content-start gap-x-10 gap-y-6 sm:grid-cols-2">
            <div>
                <dt class="text-soft">Sewa diterima</dt>
                <dd class="text-2xl font-bold"><x-money :amount="$report->rent_collected" /></dd>
            </div>
            <div>
                <dt class="text-soft">Tunggakan</dt>
                <dd class="text-2xl font-bold"><x-money :amount="$report->rent_outstanding" debt class="font-bold" /></dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-soft">Catatan</dt>
                <dd class="max-w-prose break-words whitespace-pre-line">{{ $report->notes ?? 'Tidak ada catatan.' }}</dd>
            </div>
            <div>
                <dt class="text-soft">Dicatat oleh</dt>
                <dd>{{ $report->user->name }}</dd>
            </div>
            <div>
                <dt class="text-soft">Terakhir diubah</dt>
                <dd>{{ $report->updated_at->translatedFormat('j F Y, H.i') }} WIB</dd>
            </div>
        </dl>
    </div>
</x-layout>
