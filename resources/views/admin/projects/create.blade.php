<x-layouts.admin title="Create Project">
    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf
        <input name="title" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Title" required>
        <input name="location" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Location" required>
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" placeholder="Description" required></textarea>
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <div>
            <label class="mb-2 block text-sm text-white/75">Project Licence (max 3GB)</label>
            <input type="file" name="licence" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        </div>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save</button>
        @if($errors->any())
            <p class="text-sm text-red-300">{{ $errors->first() }}</p>
        @endif
    </form>
</x-layouts.admin>

