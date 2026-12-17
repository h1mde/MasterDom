<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ContractorController extends Controller
{
    public function index()
    {
        return view('admin.contractors.index');
    }

    public function show($id)
    {
        return view('admin.contractors.show');
    }
}
