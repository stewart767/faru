<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string',
            'date_completed' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'licence' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120'
        ]);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('licence')) {
            $path = $request->file('licence')->store('projects/licences', 'public');
            $validated['licence'] = $path;
        }
        
        Project::create($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string',
            'date_completed' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'licence' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120'
        ]);

        if ($request->hasFile('image')) {
            if ($project->image && Storage::disk('public')->exists($project->image)) {
                Storage::disk('public')->delete($project->image);
            }
            $path = $request->file('image')->store('projects', 'public');
            $validated['image'] = $path;
        }

        if ($request->hasFile('licence')) {
            if ($project->licence && Storage::disk('public')->exists($project->licence)) {
                Storage::disk('public')->delete($project->licence);
            }
            $path = $request->file('licence')->store('projects/licences', 'public');
            $validated['licence'] = $path;
        }

        $project->update($validated);
        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if ($project->image && Storage::disk('public')->exists($project->image)) {
            Storage::disk('public')->delete($project->image);
        }
        if ($project->licence && Storage::disk('public')->exists($project->licence)) {
            Storage::disk('public')->delete($project->licence);
        }
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project removed.');
    }
}

