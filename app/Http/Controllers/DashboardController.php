<?php

namespace App\Http\Controllers;

use App\Models\Api;
use App\Models\ApiLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalApis = Api::count();

        $onlineApis = ApiLog::where('status', 'online')
            ->distinct('api_id')
            ->count();

        $offlineApis = ApiLog::where('status', 'offline')
            ->distinct('api_id')
            ->count();

        $avgResponse = round(
            ApiLog::avg('response_time') ?? 0
        );

        $recentLogs = ApiLog::with('api')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalApis',
            'onlineApis',
            'offlineApis',
            'avgResponse',
            'recentLogs'
        ));
    }
}