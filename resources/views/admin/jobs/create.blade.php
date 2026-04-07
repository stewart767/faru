<x-layouts.admin title="Create Job">
    <form method="POST" action="{{ route('admin.jobs.store') }}" class="glass-panel grid gap-4 p-6 md:max-w-xl">@csrf
        <input name="title" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Job Title" required>
        <input type="date" name="deadline" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" required>
        <textarea name="description" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" rows="5" required></textarea>
        <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Save</button>
    </form>
</x-layouts.admin>

