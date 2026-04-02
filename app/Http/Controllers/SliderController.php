<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::orderBy('order', 'asc')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|string|max:255',
        ]);

        $sliderData = $validated;
        $sliderData['is_active'] = $request->has('is_active');
        $sliderData['order'] = Slider::max('order') + 1;

        if ($request->hasFile('image')) {
            $sliderData['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            unset($sliderData['image']);
        }

        Slider::create($sliderData);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'link_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|string|max:255',
        ]);

        $sliderData = $validated;
        $sliderData['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image
            if (Storage::disk('public')->exists($slider->image)) {
                Storage::disk('public')->delete($slider->image);
            }
            $sliderData['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            unset($sliderData['image']);
        }

        $slider->update($sliderData);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        if (Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }
        $slider->delete();
        
        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }
}
