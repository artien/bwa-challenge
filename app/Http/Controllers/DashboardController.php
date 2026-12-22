<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentReport;
use App\Support\Format;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $months = RentReport::query()->visibleTo($user)
            ->distinct()
            ->orderByDesc('period_month')
            ->pluck('period_month');

        // Bawaan: bulan terbaru yang punya laporan. Nilai di URL yang tidak dikenal diabaikan.
        $month = $months->contains($request->query('month'))
            ? $request->query('month')
            : $months->first() ?? now()->format('Y-m');

        $reports = RentReport::query()->visibleTo($user)
            ->with('property')
            ->where('period_month', $month)
            ->get()
            ->keyBy('property_id');

        $occupiedUnits = $reports->sum('occupied_units');
        $reportedUnits = $reports->sum('property.total_units');

        return view('dashboard', [
            'month' => $month,
            'months' => $months->mapWithKeys(fn (string $value) => [$value => Format::month($value)]),
            'properties' => Property::query()->visibleTo($user)->orderBy('id')->get(),
            'reports' => $reports,
            'rentCollected' => $reports->sum('rent_collected'),
            'rentOutstanding' => $reports->sum('rent_outstanding'),
            'occupiedUnits' => $occupiedUnits,
            'reportedUnits' => $reportedUnits,
            'occupancyPercent' => Format::percent($occupiedUnits, $reportedUnits),
            'draftCount' => $reports->filter->isDraft()->count(),
        ]);
    }
}
