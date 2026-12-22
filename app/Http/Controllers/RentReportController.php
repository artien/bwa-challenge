<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\RentReportRequest;
use App\Models\Property;
use App\Models\RentReport;
use App\Support\Format;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class RentReportController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', RentReport::class);

        $user = $request->user();

        // Hanya nilai teks yang dipakai; ?month[]=x dan sejenisnya diabaikan.
        $filters = collect($request->only(['property', 'month', 'status']))
            ->filter(fn (mixed $value) => is_string($value) && $value !== '');

        $reports = RentReport::query()
            ->visibleTo($user)
            ->when($filters->get('property'), fn (Builder $query, string $id) => $query->where('property_id', (int) $id))
            ->when($filters->get('month'), fn (Builder $query, string $month) => $query->where('period_month', $month))
            ->when(ReportStatus::tryFrom($filters->get('status', '')), fn (Builder $query, ReportStatus $status) => $query->where('status', $status))
            ->with('property')
            ->orderByDesc('period_month')
            ->orderBy('property_id')
            ->paginate(12)
            ->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'filters' => $filters,
            'properties' => Property::query()->visibleTo($user)->orderBy('id')->pluck('name', 'id'),
            'months' => RentReport::query()->visibleTo($user)
                ->distinct()
                ->orderByDesc('period_month')
                ->pluck('period_month')
                ->mapWithKeys(fn (string $month) => [$month => Format::month($month)]),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', RentReport::class);

        // Tautan "Catat laporan" di dashboard mengisi properti dan bulan lebih dulu.
        $report = new RentReport([
            'property_id' => $request->integer('property') ?: null,
            'period_month' => $request->string('month')->toString() ?: now()->format('Y-m'),
            'status' => ReportStatus::Draft,
        ]);

        return view('reports.create', ['report' => $report, ...$this->formOptions($report)]);
    }

    public function store(RentReportRequest $request): RedirectResponse
    {
        $report = $request->user()->rentReports()->create($request->validated());

        return redirect()->route('reports.show', $report)->with('success', 'Laporan disimpan.');
    }

    public function show(RentReport $report): View
    {
        Gate::authorize('view', $report);

        return view('reports.show', ['report' => $report->load('property', 'user')]);
    }

    public function edit(RentReport $report): View
    {
        Gate::authorize('update', $report);

        return view('reports.edit', ['report' => $report, ...$this->formOptions($report)]);
    }

    public function update(RentReportRequest $request, RentReport $report): RedirectResponse
    {
        $report->update($request->validated());

        return redirect()->route('reports.show', $report)->with('success', 'Perubahan disimpan.');
    }

    public function destroy(RentReport $report): RedirectResponse
    {
        Gate::authorize('delete', $report);

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Laporan dihapus.');
    }

    /**
     * @return array{properties: Collection<int, Property>, months: Collection<string, string>}
     */
    private function formOptions(RentReport $report): array
    {
        // 24 bulan terakhir, ditambah bulan laporan ini kalau lebih lama dari itu.
        $months = collect(range(0, 23))
            ->map(fn (int $i) => now()->startOfMonth()->subMonths($i)->format('Y-m'))
            ->when($report->exists, fn (Collection $months) => $months->push($report->period_month)->unique())
            ->mapWithKeys(fn (string $month) => [$month => Format::month($month)]);

        return ['properties' => Property::orderBy('id')->get(), 'months' => $months];
    }
}
