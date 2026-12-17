<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AppealController extends Controller
{
    public function index()
    {
        return view('admin.appeals.index');
    }

    public function show($id)
    {
        return view('admin.appeals.show');
    }
}
