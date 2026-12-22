@props(['report', 'link' => false])
<button type="button" data-open-dialog="hapus-{{ $report->id }}" @class([$link ? 'link min-h-11 text-brick md:min-h-0' : 'btn btn-quiet text-brick'])
    aria-label="Hapus laporan {{ $report->property->name }} {{ $report->monthLabel() }}">Hapus</button>

<dialog id="hapus-{{ $report->id }}" aria-labelledby="hapus-{{ $report->id }}-judul" class="w-[min(28rem,calc(100%-2rem))] rounded-lg p-6 text-left text-ink">
    <h2 id="hapus-{{ $report->id }}-judul" class="text-xl font-bold">Hapus laporan ini?</h2>
    <p class="mt-2">Laporan {{ $report->property->name }} bulan {{ $report->monthLabel() }} akan hilang permanen dan tidak bisa dikembalikan.</p>
    <div class="mt-6 flex justify-end gap-3">
        <form method="dialog"><button class="btn btn-quiet" autofocus>Batal</button></form>
        <form method="post" action="{{ route('reports.destroy', $report) }}">
            @csrf
            @method('delete')
            <button class="btn btn-danger">Hapus laporan</button>
        </form>
    </div>
</dialog>
