<x-layouts.admin title="Edit Job">
    <form method="POST" action="{{ route('admin.jobs.update',$job) }}" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf @method('PUT')
        <input name="title" value="{{ $job->title }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <input type="date" name="deadline" value="{{ $job->deadline?->format('Y-m-d') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" required>{{ $job->description }}</textarea>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update</button>
    </form>
</x-layouts.admin>

