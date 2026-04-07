<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
use App\Models\Slider;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard.index', [
            'servicesCount' => Service::count(),
            'projectsCount' => Project::count(),
            'jobsCount' => Job::count(),
            'applicationsCount' => JobApplication::count(),
            'messagesCount' => Message::count(),
            'imagesCount' => GalleryImage::count(),
            'slidersCount' => Slider::count(),
        ]);
    }
}
