<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class RecruiterController extends Controller
{
    public function dashboard()
    {
        // Get jobs posted by the logged-in recruiter with the count of applications
        $jobs = auth()->user()->jobs()->withCount('applications')->latest()->get();

        return view('recruiter.dashboard', compact('jobs'));
    }
}