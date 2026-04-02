<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Message;
use App\Models\Slider;
use App\Models\Page;
use App\Models\About;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('order', 'asc')->get();
        $services = Service::where('status', true)->take(6)->get();
        $projects = Project::orderBy('date_completed', 'desc')->take(6)->get();
        $about = About::query()->first();

        return view('frontend.home', compact('sliders', 'services', 'projects', 'about'));
    }

    public function services()
    {
        $services = Service::where('status', true)->get();
        return view('frontend.services', compact('services'));
    }

    public function projects()
    {
        $projects = Project::orderBy('date_completed', 'desc')->get();
        return view('frontend.projects', compact('projects'));
    }

    public function showProject(Project $project)
    {
        return view('frontend.project_show', compact('project'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        Message::create($request->all());

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('frontend.page', compact('page'));
    }
}
