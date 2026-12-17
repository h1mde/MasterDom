<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class OfferController extends Controller
{
    public function show($id)
    {
        return view('customer.offers.show');
    }
}
