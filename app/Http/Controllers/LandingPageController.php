<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // This looks for a file named 'welcome.blade.php' or 'landing.blade.php'
        return view('landing'); 
    }
}