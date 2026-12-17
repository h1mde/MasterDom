<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('contractor.dashboard');
    }
}
