<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('contractor.portfolio.index');
    }
}
