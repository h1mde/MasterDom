<?php

namespace App\Http\Controllers;

class ContractorController extends Controller
{
    public function show($id)
    {
        return view('contractors.show');
    }
}
