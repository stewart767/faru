<x-layouts.admin title="Contact Management">
    <form method="POST" action="{{ route('admin.contact.update') }}" class="glass-panel grid gap-4 p-6 md:max-w-3xl">@csrf @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <input name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Contact email" required>
            <input name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Contact phone" required>
        </div>
        <input name="contact_address" value="{{ old('contact_address', $settings->contact_address) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Contact address" required>
        <textarea name="google_map_iframe" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" placeholder="Google maps iframe src or full iframe">{{ old('google_map_iframe', $settings->google_map_iframe) }}</textarea>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save Contact</button>
    </form>
</x-layouts.admin>
