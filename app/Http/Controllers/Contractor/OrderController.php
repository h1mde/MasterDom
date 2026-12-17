<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        return view('contractor.orders.index');
    }

    public function show($id)
    {
        return view('contractor.orders.show');
    }
}
