<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    private function defaults(): array
    {
        return [
            'hero_title' => 'FARU MINING & CONSTRUCTION LTD',
            'hero_subtitle' => 'Building the Future with Strength and Precision',
            'legacy_title' => 'Company Overview',
            'legacy_content' => '<p>We are FARU MINING & CONSTRUCTION LTD, a company built on capability, discipline, and a relentless commitment to safe execution. We deliver world-class mining operations and end-to-end construction solutions—from project planning and earthworks to structured delivery—while maintaining strict quality assurance and safety compliance at every stage.</p>',

            'mission_vision_heading' => 'Mission & Vision',
            'mission_title' => 'Mission',
            'mission_content' => 'Deliver high-quality mining and construction solutions',
            'vision_title' => 'Vision',
            'vision_content' => 'Become a leading company in Africa in mining & infrastructure',

            'company_overview_heading' => 'Company Overview',
            'core_values_heading' => 'Core Values',
            'services_heading' => 'Services Highlight',
            'why_choose_us_heading' => 'Why Choose Us',

            'core_values' => [
                ['title' => 'Integrity', 'icon' => 'fa-solid fa-handshake'],
                ['title' => 'Safety', 'icon' => 'fa-solid fa-shield-halved'],
                ['title' => 'Innovation', 'icon' => 'fa-solid fa-microchip'],
                ['title' => 'Excellence', 'icon' => 'fa-solid fa-trophy'],
            ],

            'services' => [
                ['title' => 'Mining Services'],
                ['title' => 'Construction Services'],
                ['title' => 'Equipment Supply'],
                ['title' => 'Project Management'],
            ],

            'why_choose_us' => [
                'Experienced team',
                'Modern equipment',
                'Reliable delivery',
                'Safety compliance',
            ],

            'cta_heading' => 'Work With Us',
            'cta_button_text' => 'Contact Us',

            // Default all sections to visible.
            'show_hero' => true,
            'show_company_overview' => true,
            'show_mission_vision' => true,
            'show_core_values' => true,
            'show_services' => true,
            'show_why_choose_us' => true,
            'show_cta' => true,
        ];
    }

    private function getOrCreateAbout(): About
    {
        $about = About::query()->first();

        if (!$about) {
            $about = new About($this->defaults());
            $about->save();
        }

        // Ensure newly added columns exist in older rows.
        $defaults = $this->defaults();
        $needsSave = false;
        foreach ($defaults as $key => $value) {
            if ($about->$key === null) {
                $about->$key = $value;
                $needsSave = true;
            } elseif (in_array($key, ['core_values', 'services', 'why_choose_us'], true)) {
                // Older rows can have empty JSON arrays; normalize to defaults.
                if (is_array($about->$key) && count($about->$key) === 0) {
                    $about->$key = $value;
                    $needsSave = true;
                }
            }
        }

        // Enforce required counts for design consistency.
        if (is_array($about->core_values) && count($about->core_values) !== 4) {
            $about->core_values = $defaults['core_values'];
            $needsSave = true;
        }

        if (is_array($about->services) && count($about->services) !== 4) {
            $about->services = $defaults['services'];
            $needsSave = true;
        }

        if (is_array($about->why_choose_us) && count($about->why_choose_us) !== 4) {
            $about->why_choose_us = $defaults['why_choose_us'];
            $needsSave = true;
        }

        if ($needsSave) {
            $about->save();
        }

        return $about;
    }

    public function index()
    {
        $about = $this->getOrCreateAbout();

        return view('kazi.about', compact('about'));
    }

    public function admin()
    {
        $about = $this->getOrCreateAbout();

        $coreValues = $about->core_values ?? [];
        $services = $about->services ?? [];

        // Keep exactly 4 items for the admin UI & design requirements.
        $coreValues = array_slice(array_values($coreValues), 0, 4);
        while (count($coreValues) < 4) {
            $coreValues[] = ['title' => '', 'icon' => ''];
        }

        $services = array_slice(array_values($services), 0, 4);
        while (count($services) < 4) {
            $services[] = ['title' => ''];
        }

        return view('admin.about.index', compact('about', 'coreValues', 'services'));
    }

    public function update(Request $request)
    {
        $about = $this->getOrCreateAbout();

        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],

            'legacy_content' => ['required', 'string'],

            'mission_title' => ['required', 'string', 'max:120'],
            'mission_content' => ['required', 'string'],
            'vision_title' => ['required', 'string', 'max:120'],
            'vision_content' => ['required', 'string'],

            'core_values' => ['required', 'array', 'size:4'],
            'core_values.*.title' => ['required', 'string', 'max:80'],
            'core_values.*.icon' => ['required', 'string', 'max:120'],

            'services' => ['required', 'array', 'size:4'],
            'services.*.title' => ['required', 'string', 'max:80'],

            'show_hero' => ['nullable', 'boolean'],
            'show_company_overview' => ['nullable', 'boolean'],
            'show_mission_vision' => ['nullable', 'boolean'],
            'show_core_values' => ['nullable', 'boolean'],
            'show_services' => ['nullable', 'boolean'],
            'show_why_choose_us' => ['nullable', 'boolean'],
            'show_cta' => ['nullable', 'boolean'],
        ]);

        $about->hero_title = $validated['hero_title'];
        $about->hero_subtitle = $validated['hero_subtitle'];

        // Company Overview (WYSIWYG HTML)
        $about->legacy_content = $validated['legacy_content'];

        // Mission & Vision
        $about->mission_title = $validated['mission_title'];
        $about->mission_content = $validated['mission_content'];
        $about->vision_title = $validated['vision_title'];
        $about->vision_content = $validated['vision_content'];

        // Dynamic lists
        $about->core_values = $validated['core_values'];
        $about->services = $validated['services'];

        // Section toggles
        $about->show_hero = $request->has('show_hero');
        $about->show_company_overview = $request->has('show_company_overview');
        $about->show_mission_vision = $request->has('show_mission_vision');
        $about->show_core_values = $request->has('show_core_values');
        $about->show_services = $request->has('show_services');
        $about->show_why_choose_us = $request->has('show_why_choose_us');
        $about->show_cta = $request->has('show_cta');

        // Hero background upload
        if ($request->hasFile('hero_image')) {
            if ($about->hero_image && Storage::disk('public')->exists($about->hero_image)) {
                Storage::disk('public')->delete($about->hero_image);
            }

            $about->hero_image = $request->file('hero_image')->store('abouts', 'public');
        }

        $about->save();

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'About page updated successfully.');
    }
}

