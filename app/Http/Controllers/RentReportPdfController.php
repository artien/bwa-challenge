<?php

namespace App\Http\Controllers;

use App\Models\RentReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class RentReportPdfController extends Controller
{
    public function __invoke(RentReport $report): Response
    {
        Gate::authorize('view', $report);

        $filename = Str::slug("laporan-sewa-{$report->property->name}-{$report->period_month}").'.pdf';

        // Di server, hanya folder sementara yang boleh ditulis.
        return Pdf::setOption(['fontDir' => sys_get_temp_dir(), 'fontCache' => sys_get_temp_dir()])
            ->loadView('reports.pdf', ['report' => $report])
            ->download($filename);
    }
}
