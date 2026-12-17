<?php

namespace App\Http\Controllers\Contractor;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('contractor.profile.edit');
    }
}
