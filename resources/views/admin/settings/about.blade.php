<x-layouts.admin title="About Management">
    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-3xl">@csrf @method('PUT')
        <input name="about_title" value="{{ old('about_title', $settings->about_title) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="About title" required>
        <textarea name="about_description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="4" placeholder="Description" required>{{ old('about_description', $settings->about_description) }}</textarea>
        <textarea name="mission" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="3" placeholder="Mission" required>{{ old('mission', $settings->mission) }}</textarea>
        <textarea name="vision" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="3" placeholder="Vision" required>{{ old('vision', $settings->vision) }}</textarea>
        <input type="file" name="about_image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        @if($settings->about_image)
            <img src="{{ asset('storage/'.$settings->about_image) }}" class="h-28 w-full rounded object-cover" alt="About image">
        @endif
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save About</button>
    </form>
</x-layouts.admin>
