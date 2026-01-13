<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_services' => 12,
            'deploy_today' => 5,
            'server_status' => 'Healthy',
            'recent_activities' => [
                ['service' => 'backend-api', 'time' => '10 mins ago', 'status' => 'Success'],
                ['service' => 'frontend-web', 'time' => '2 hours ago', 'status' => 'Success'],
            ]
        ];
        return view('pages.dashboard', compact('stats'));
    }
}
