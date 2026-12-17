<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function main()
    {
        return view('main');
    }
    public function contacts()
    {
        return view('contacts');
    }
    public function contractors()
    {
        return view('contractors');
    }
    public function services()
    {
        return view('services');
    }
    public function howItWorks()
    {
        return view('how-it-works');
    }
}
