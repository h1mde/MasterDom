<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index()
    {
        return view('contractor.services.index');
    }

    public function create()
    {
        return view('contractor.services.create');
    }

    public function edit($id)
    {
        return view('contractor.services.edit');
    }
}
