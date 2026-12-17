<?php

namespace App\Http\Controllers;

class ServiceController extends Controller
{
    public function show($id)
    {
        return view('services.show');
    }
}
