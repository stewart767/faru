<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    private function settings(): SiteSetting
    {
        return SiteSetting::firstOrCreate([], [
            'site_name' => 'Faru Mining & Construction',
        ]);
    }

    public function appearance()
    {
        return view('admin.settings.appearance', ['settings' => $this->settings()]);
    }

    public function updateAppearance(Request $request)
    {
        $settings = $this->settings();
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'font_family' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048', 'dimensions:min_width=120,min_height=40,max_width=1200,max_height=400'],
        ]);

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $settings->update($data);

        return back()->with('success', 'Appearance settings updated.');
    }

    public function about()
    {
        return view('admin.settings.about', ['settings' => $this->settings()]);
    }

    public function updateAbout(Request $request)
    {
        $settings = $this->settings();
        $data = $request->validate([
            'about_title' => ['required', 'string', 'max:255'],
            'about_description' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'about_image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('about_image')) {
            if ($settings->about_image) {
                Storage::disk('public')->delete($settings->about_image);
            }
            $data['about_image'] = $request->file('about_image')->store('settings', 'public');
        }

        $settings->update($data);

        return back()->with('success', 'About content updated.');
    }

    public function footer()
    {
        return view('admin.settings.footer', ['settings' => $this->settings()]);
    }

    public function updateFooter(Request $request)
    {
        $data = $request->validate([
            'footer_description' => ['required', 'string'],
            'footer_email' => ['required', 'email', 'max:255'],
            'footer_phone' => ['required', 'string', 'max:255'],
            'footer_address' => ['required', 'string', 'max:255'],
            'copyright_text' => ['required', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
        ]);

        $this->settings()->update($data);

        return back()->with('success', 'Footer settings updated.');
    }

    public function contact()
    {
        return view('admin.settings.contact', ['settings' => $this->settings()]);
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:255'],
            'contact_address' => ['required', 'string', 'max:255'],
            'google_map_iframe' => ['nullable', 'string'],
        ]);

        $this->settings()->update($data);

        return back()->with('success', 'Contact settings updated.');
    }
}
