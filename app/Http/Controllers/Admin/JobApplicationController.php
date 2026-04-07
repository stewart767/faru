<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    public function index()
    {
        return view('admin.applications.index', [
            'applications' => JobApplication::with('job')->latest()->paginate(15),
        ]);
    }

    public function destroy(JobApplication $application)
    {
        if ($application->cv_file) {
            Storage::disk('public')->delete($application->cv_file);
        }

        $application->delete();

        return back()->with('success', 'Application deleted successfully.');
    }
}
