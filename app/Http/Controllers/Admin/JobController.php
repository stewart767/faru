<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        return view('admin.jobs.index', ['jobs' => Job::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        Job::create($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job post created successfully.');
    }

    public function edit(Job $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job post updated successfully.');
    }

    public function destroy(Job $job)
    {
        $job->delete();

        return back()->with('success', 'Job post deleted successfully.');
    }
}
