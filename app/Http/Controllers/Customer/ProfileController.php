<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('customer.profile.edit');
    }
}
