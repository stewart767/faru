<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class CareerApplicationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'job_id' => ['nullable', 'exists:jobs,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'cover_letter' => ['required', 'string', 'min:20'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:3072'],
        ]);

        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('applications', 'public');
        }

        JobApplication::create($data);

        return back()->with('success', 'Application submitted successfully. Our HR team will contact you.');
    }
}
