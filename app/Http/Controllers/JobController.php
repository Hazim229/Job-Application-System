<?php

namespace App\Http\Controllers;

use App\Models\Job; // Ensure you have a Job model
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::query();

        // Search by Title or Company
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('company', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by Job Type (Full-time, Remote, etc.)
        if ($request->has('type') && $request->type !== 'All Types') {
            $query->where('type', $request->type);
        }

        $jobs = $query->latest()->get();

        return view('jobs.index', compact('jobs'));
    }
    public function create()
{
    // This shows the form to post a job
    return view('jobs.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'company' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'type' => 'required|string',
        'salary' => 'required|string',
        'description' => 'required|string',
    ]);

    // This creates the job and automatically links it to your user_id
    auth()->user()->jobs()->create($validated);

    return redirect()->route('jobs.index')->with('success', 'Job posted successfully!');
}
}
