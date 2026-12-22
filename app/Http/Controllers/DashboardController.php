<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        return view('dashboard.user');
    }
    public function secretaireDashboard()
    {
        return view('dashboard.secretaire');
    }
}
