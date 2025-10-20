<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {


        Log::info('User akses dashboard:', ['user' => Auth::user()]);

        return view('backend.dashboard.index');
    }
}
