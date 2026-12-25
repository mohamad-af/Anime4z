<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteAnalytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request, SiteAnalytics $analytics): View
    {
        $period = $analytics->normalizePeriod($request->string('period')->toString() ?: null);

        return view('admin.analytics', $analytics->report($period));
    }
}
