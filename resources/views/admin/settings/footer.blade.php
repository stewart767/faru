<x-layouts.admin title="Footer Management">
    <form method="POST" action="{{ route('admin.footer.update') }}" class="glass-panel grid gap-4 p-6 md:max-w-3xl">@csrf @method('PUT')
        <textarea name="footer_description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="3" required>{{ old('footer_description', $settings->footer_description) }}</textarea>
        <div class="grid gap-4 md:grid-cols-2">
            <input name="footer_email" value="{{ old('footer_email', $settings->footer_email) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Footer email" required>
            <input name="footer_phone" value="{{ old('footer_phone', $settings->footer_phone) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Footer phone" required>
            <input name="footer_address" value="{{ old('footer_address', $settings->footer_address) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Footer address" required>
            <input name="copyright_text" value="{{ old('copyright_text', $settings->copyright_text) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Copyright text" required>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            <input name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Facebook URL">
            <input name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Instagram URL">
            <input name="linkedin_url" value="{{ old('linkedin_url', $settings->linkedin_url) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="LinkedIn URL">
            <input name="twitter_url" value="{{ old('twitter_url', $settings->twitter_url) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Twitter URL">
        </div>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save Footer</button>
    </form>
</x-layouts.admin>
