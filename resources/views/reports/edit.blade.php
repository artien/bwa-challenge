<x-layout title="Ubah laporan">
    <h1>Ubah laporan</h1>
    <x-report-form :$report :$properties :$months :action="route('reports.update', $report)" method="put" :cancel="route('reports.show', $report)" button="Simpan perubahan" />
</x-layout>
