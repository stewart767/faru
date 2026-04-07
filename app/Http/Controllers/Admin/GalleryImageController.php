<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryImageController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', ['images' => GalleryImage::latest()->paginate(12)]);
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:2048'],
        ]);

        $data['image'] = $request->file('image')->store('gallery', 'public');

        GalleryImage::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Image added to gallery.');
    }

    public function destroy(GalleryImage $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Gallery image removed successfully.');
    }
}
