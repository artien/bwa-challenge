<x-layout title="Laporan sewa">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1>Laporan sewa</h1>
        @can('create', App\Models\RentReport::class)
            <a href="{{ route('reports.create') }}" class="btn btn-primary">Tambah laporan</a>
        @endcan
    </div>

    <form method="get" data-auto-submit class="mt-6 grid gap-3 sm:flex sm:flex-wrap sm:items-end">
        @foreach ([
            'property' => ['Properti', 'Semua properti', $properties],
            'month' => ['Bulan', 'Semua bulan', $months],
            'status' => ['Status', 'Semua status', ['draft' => 'Draft', 'final' => 'Final']],
        ] as $name => [$label, $all, $options])
            <div>
                <label for="filter-{{ $name }}" class="mb-1 block text-sm font-semibold">{{ $label }}</label>
                <select id="filter-{{ $name }}" name="{{ $name }}" class="field sm:w-48">
                    <option value="">{{ $all }}</option>
                    @foreach ($options as $value => $text)
                        <option value="{{ $value }}" @selected($filters->get($name) === (string) $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <noscript><button class="btn btn-quiet">Terapkan</button></noscript>
        @if ($filters->isNotEmpty())
            <a href="{{ route('reports.index') }}" class="link inline-flex min-h-11 items-center">Hapus filter</a>
        @endif
    </form>

    @if ($reports->isEmpty())
        <div class="panel mt-6 px-6 py-12 text-center">
            @if ($filters->isNotEmpty())
                <p class="text-lg font-semibold">Tidak ada laporan yang cocok dengan filter ini</p>
                <p class="mt-1 text-soft">Pilih bulan atau properti lain, atau <a class="link" href="{{ route('reports.index') }}">hapus filter</a>.</p>
            @else
                <p class="text-lg font-semibold">Belum ada laporan</p>
                <p class="mt-1 text-soft">Laporan yang dicatat akan muncul di sini.</p>
            @endif
        </div>
    @else
        <div class="panel mt-6 overflow-hidden">
            <table class="table-stack">
                <thead>
                    <tr>
                        <th scope="col">Properti</th>
                        <th scope="col">Bulan</th>
                        <th scope="col">Hunian</th>
                        <th scope="col" class="md:text-right">Sewa diterima</th>
                        <th scope="col" class="md:text-right">Tunggakan</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td><a href="{{ route('reports.show', $report) }}" class="link text-lg md:text-base">{{ $report->property->name }}</a></td>
                            <td data-label="Bulan">{{ $report->monthLabel() }}</td>
                            <td data-label="Hunian">{{ $report->occupied_units }}/{{ $report->property->total_units }}</td>
                            <td data-label="Sewa diterima" class="md:text-right"><x-money :amount="$report->rent_collected" /></td>
                            <td data-label="Tunggakan" class="md:text-right"><x-money :amount="$report->rent_outstanding" debt /></td>
                            <td data-label="Status"><x-status :status="$report->status" /></td>
                            <td class="md:text-right md:whitespace-nowrap">
                                @can('update', $report)
                                    <a href="{{ route('reports.edit', $report) }}" class="link mr-3 inline-flex min-h-11 items-center md:min-h-0" aria-label="Ubah laporan {{ $report->property->name }} {{ $report->monthLabel() }}">Ubah</a>
                                    <x-delete-report :$report link />
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-pager :paginator="$reports" />
    @endif
</x-layout>
