<x-layouts.admin title="Create Service">
    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf
        <input name="title" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Title" required>
        <input name="icon" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Icon class e.g. fa-industry">
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" placeholder="Description" required></textarea>
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save</button>
    </form>
</x-layouts.admin>

