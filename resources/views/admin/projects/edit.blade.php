<x-layouts.admin title="Edit Project">
    <form method="POST" action="{{ route('admin.projects.update',$project) }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf @method('PUT')
        <input name="title" value="{{ $project->title }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <input name="location" value="{{ $project->location }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" required>{{ $project->description }}</textarea>
        <input type="file" name="image" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
        <div>
            <label class="mb-2 block text-sm text-white/75">Project Licence (max 3GB)</label>
            <input type="file" name="licence" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
            @if($project->licence)
                <a href="{{ asset('storage/'.$project->licence) }}" target="_blank" class="mt-2 inline-block text-sm text-brand-300 underline">View current licence</a>
            @endif
        </div>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update</button>
        @if($errors->any())
            <p class="text-sm text-red-300">{{ $errors->first() }}</p>
        @endif
    </form>
</x-layouts.admin>

