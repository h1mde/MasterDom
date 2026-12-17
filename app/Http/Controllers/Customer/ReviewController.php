<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    public function create()
    {
        return view('customer.reviews.create');
    }
}
