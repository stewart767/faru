<x-layouts.admin title="Upload Gallery Image">
    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf
        <input name="title" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Title (optional)">
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Upload</button>
    </form>
</x-layouts.admin>

