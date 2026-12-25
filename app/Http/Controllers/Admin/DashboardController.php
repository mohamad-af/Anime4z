<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteAnalytics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(SiteAnalytics $analytics): View
    {
        return view('admin.dashboard', $analytics->dashboard());
    }
}
