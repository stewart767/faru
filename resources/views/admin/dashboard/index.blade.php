<x-layouts.admin title="Admin Dashboard">
    <div class="grid gap-4 md:grid-cols-3 lg:grid-cols-7">
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Services</p><p class="mt-2 text-2xl font-bold">{{ $servicesCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Projects</p><p class="mt-2 text-2xl font-bold">{{ $projectsCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Jobs</p><p class="mt-2 text-2xl font-bold">{{ $jobsCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Applications</p><p class="mt-2 text-2xl font-bold">{{ $applicationsCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Messages</p><p class="mt-2 text-2xl font-bold">{{ $messagesCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Gallery</p><p class="mt-2 text-2xl font-bold">{{ $imagesCount }}</p></div>
        <div class="glass-panel p-4"><p class="text-xs uppercase tracking-wide text-white/60">Sliders</p><p class="mt-2 text-2xl font-bold">{{ $slidersCount }}</p></div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <a href="{{ route('admin.projects.create') }}" class="premium-card p-5">
            <p class="text-sm text-white/60">Quick Action</p>
            <p class="mt-1 font-semibold text-brand-300">Create New Project</p>
        </a>
        <a href="{{ route('admin.jobs.create') }}" class="premium-card p-5">
            <p class="text-sm text-white/60">Quick Action</p>
            <p class="mt-1 font-semibold text-brand-300">Post New Job</p>
        </a>
    </div>
</x-layouts.admin>

