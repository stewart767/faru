<x-layouts.admin title="Edit Slider">
    <form method="POST" action="{{ route('admin.sliders.update', $slider) }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf @method('PUT')
        <input name="title" value="{{ $slider->title }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <input name="subtitle" value="{{ $slider->subtitle }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <select name="is_active" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
            <option value="1" @selected($slider->is_active)>Active</option>
            <option value="0" @selected(!$slider->is_active)>Inactive</option>
        </select>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update</button>
        @if($errors->any())<p class="text-sm text-red-300">{{ $errors->first() }}</p>@endif
    </form>
</x-layouts.admin>
