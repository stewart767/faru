<x-layouts.admin title="Create Slider">
    <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf
        <input name="title" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Title" required>
        <input name="subtitle" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Subtitle">
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <select name="is_active" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save</button>
        @if($errors->any())<p class="text-sm text-red-300">{{ $errors->first() }}</p>@endif
    </form>
</x-layouts.admin>
