<x-layout title="Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1>Ringkasan {{ App\Support\Format::month($month) }}</h1>
            <p class="mt-1 text-soft">{{ $reports->count() }} dari {{ $properties->count() }} properti sudah punya laporan</p>
        </div>

        <div class="flex flex-wrap items-end gap-3">
            @if ($months->isNotEmpty())
                <form method="get" data-auto-submit class="flex items-end gap-2">
                    <label for="month" class="sr-only">Pilih bulan</label>
                    <select id="month" name="month" class="field w-auto">
                        @foreach ($months as $value => $label)
                            <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button class="btn btn-quiet">Tampilkan</button></noscript>
                </form>
            @endif
            @can('create', App\Models\RentReport::class)
                <a href="{{ route('reports.create') }}" class="btn btn-primary">Tambah laporan</a>
            @endcan
        </div>
    </div>

    <section aria-label="Angka utama" class="panel mt-6">
        <dl class="grid grid-cols-1 divide-y divide-line sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-[1.35fr_1.25fr_1fr_1fr] lg:divide-x">
            <div class="p-5 sm:p-6">
                <dt class="text-soft">Sewa diterima</dt>
                <dd class="mt-1 text-3xl font-bold tracking-tight"><x-money :amount="$rentCollected" /></dd>
            </div>
            <div class="p-5 sm:p-6">
                <dt class="text-soft">Tunggakan</dt>
                <dd class="mt-1 text-3xl font-bold tracking-tight"><x-money :amount="$rentOutstanding" debt class="font-bold" /></dd>
            </div>
            <div class="p-5 sm:p-6">
                <dt class="text-soft">Tingkat hunian</dt>
                <dd class="mt-1 text-3xl font-bold tracking-tight">{{ $occupancyPercent }}%</dd>
                <dd class="mt-1 text-sm text-soft">{{ $occupiedUnits }} dari {{ $reportedUnits }} unit yang dilaporkan</dd>
            </div>
            <div class="p-5 sm:p-6">
                <dt class="text-soft">Laporan draft</dt>
                <dd class="mt-1 text-3xl font-bold tracking-tight">{{ $draftCount }}</dd>
                @if ($draftCount > 0)
                    <dd class="mt-1 text-sm"><a class="link" href="{{ route('reports.index', ['month' => $month, 'status' => 'draft']) }}">Lihat yang masih draft</a></dd>
                @endif
            </div>
        </dl>
    </section>

    <section aria-labelledby="per-properti" class="mt-10">
        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-1">
            <h2 id="per-properti" class="text-xl font-bold">Per properti</h2>
            <p class="flex items-center gap-4 text-sm text-soft" aria-hidden="true">
                <span class="flex items-center gap-1.5"><span class="h-3 w-2.5 rounded-[1px] border border-[#9a7416] bg-lamp"></span>Terisi</span>
                <span class="flex items-center gap-1.5"><span class="h-3 w-2.5 rounded-[1px] bg-[#3f6b60]"></span>Kosong</span>
            </p>
        </div>

        <div class="panel mt-3 overflow-hidden">
            <table class="table-stack">
                <thead>
                    <tr>
                        <th scope="col">Properti</th>
                        <th scope="col">Hunian</th>
                        <th scope="col" class="md:text-right">Sewa diterima</th>
                        <th scope="col" class="md:text-right">Tunggakan</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($properties as $property)
                        @php($report = $reports->get($property->id))
                        <tr>
                            <td>
                                <span class="md:block"><span class="block text-lg font-bold">{{ $property->name }}</span>
                                <span class="block text-sm text-soft">{{ $property->city }}</span></span>
                            </td>
                            @if ($report)
                                <td data-label="Hunian">
                                    <span class="flex items-end gap-3">
                                        <span class="inline-flex justify-end md:w-28 md:justify-start"><x-facade :total="$property->total_units" :occupied="$report->occupied_units" /></span>
                                        <span class="leading-tight"><b>{{ $report->occupancyPercent() }}%</b><span class="block text-sm text-soft">{{ $report->occupied_units }}/{{ $property->total_units }}</span></span>
                                    </span>
                                </td>
                                <td data-label="Sewa diterima" class="md:text-right"><x-money :amount="$report->rent_collected" /></td>
                                <td data-label="Tunggakan" class="md:text-right"><x-money :amount="$report->rent_outstanding" debt /></td>
                                <td data-label="Status"><x-status :status="$report->status" /></td>
                                <td class="md:text-right"><a href="{{ route('reports.show', $report) }}" class="link inline-flex min-h-11 items-center" aria-label="Lihat laporan {{ $property->name }}">Lihat</a></td>
                            @else
                                <td colspan="4" class="text-soft">Belum ada laporan bulan ini</td>
                                <td class="md:text-right">
                                    @can('create', App\Models\RentReport::class)
                                        <a href="{{ route('reports.create', ['property' => $property->id, 'month' => $month]) }}" class="link inline-flex min-h-11 items-center" aria-label="Catat laporan {{ $property->name }}">Catat</a>
                                    @endcan
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-soft">Belum ada properti yang terhubung ke akun ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
