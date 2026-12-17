<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('site.home');
    }
    public function contacts()
    {
        return view('site.home');
    }
    public function contractors()
    {
        return view('contractors.index');
    }
    public function services()
    {
        return view('services.index');
    }
    public function howItWorks()
    {
        return view('site.how-it-works');
    }
}
