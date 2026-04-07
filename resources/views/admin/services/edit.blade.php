<x-layouts.admin title="Edit Service">
    <form method="POST" action="{{ route('admin.services.update',$service) }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf @method('PUT')
        <input name="title" value="{{ $service->title }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <input name="icon" value="{{ $service->icon }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" required>{{ $service->description }}</textarea>
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update</button>
    </form>
</x-layouts.admin>

