<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class ApplicationController extends Controller
{
    public function index()
    {
        return view('contractor.applications.index');
    }
}
