<x-layouts.admin title="Appearance Settings">
    <form method="POST" action="{{ route('admin.appearance.update') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-2xl">@csrf @method('PUT')
        <input name="site_name" value="{{ old('site_name', $settings->site_name) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Site name" required>
        <div class="grid gap-4 md:grid-cols-2">
            <input name="primary_color" value="{{ old('primary_color', $settings->primary_color) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="#d4a017">
            <input name="secondary_color" value="{{ old('secondary_color', $settings->secondary_color) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="#ffffff">
        </div>
        <input name="font_family" value="{{ old('font_family', $settings->font_family) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Inter, Poppins...">
        <div>
            <label class="mb-2 block text-sm text-white/75">Logo (recommended horizontal, PNG/SVG, max 2MB)</label>
            <input type="file" name="logo" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        </div>
        @if($settings->logo)
            <div class="flex h-16 w-48 items-center justify-center rounded-xl border border-white/15 bg-black/60 p-2">
                <img src="{{ asset('storage/'.$settings->logo) }}" class="max-h-12 w-auto max-w-full object-contain" alt="Logo">
            </div>
        @endif
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save Appearance</button>
        @if($errors->any())<p class="text-sm text-red-300">{{ $errors->first() }}</p>@endif
    </form>
</x-layouts.admin>
