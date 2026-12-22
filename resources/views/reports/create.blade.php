<x-layout title="Tambah laporan">
    <h1>Tambah laporan</h1>
    <x-report-form :$report :$properties :$months :action="route('reports.store')" :cancel="route('reports.index')" button="Simpan laporan" />
</x-layout>
