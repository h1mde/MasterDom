<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SubcategoryController extends Controller
{
    public function index()
    {
        return view('admin.subcategories.index');
    }

    public function create()
    {
        return view('admin.subcategories.create');
    }

    public function edit($id)
    {
        return view('admin.subcategories.edit');
    }
}
