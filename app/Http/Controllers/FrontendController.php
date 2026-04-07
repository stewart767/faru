<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Job;
use App\Models\Project;
use App\Models\Service;
use App\Models\Slider;

class FrontendController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'sliders' => Slider::where('is_active', true)->orderBy('sort_order')->latest()->take(5)->get(),
            'services' => Service::latest()->take(4)->get(),
            'projects' => Project::latest()->take(6)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services', [
            'services' => Service::latest()->get(),
        ]);
    }

    public function projects()
    {
        return view('pages.projects', [
            'projects' => Project::latest()->get(),
            'galleryImages' => GalleryImage::latest()->get(),
        ]);
    }

    public function project(Project $project)
    {
        return view('pages.project-details', [
            'project' => $project,
            'relatedProjects' => Project::where('id', '!=', $project->id)->latest()->take(3)->get(),
        ]);
    }

    public function careers()
    {
        return view('pages.careers', [
            'jobs' => Job::whereDate('deadline', '>=', now()->toDateString())->latest()->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
