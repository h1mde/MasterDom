<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class ApplicationController extends Controller
{
    public function index()
    {
        return view('customer.applications.index');
    }

    public function create()
    {
        return view('customer.applications.create');
    }

    public function show($id)
    {
        return view('customer.applications.show');
    }

    public function edit($id)
    {
        return view('customer.applications.edit');
    }
}
