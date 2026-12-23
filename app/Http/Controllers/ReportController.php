<?php

namespace App\Http\Controllers;

use App\Models\BurnScan;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function showScanReport(BurnScan $burnScan): View
    {
        $burnScan->load(['user', 'reviewer']);

        return view('reports.scan', ['scan' => $burnScan]);
    }
}
