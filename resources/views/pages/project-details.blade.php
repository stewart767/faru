<x-layouts.site :title="$project->title . ' | Projects | Faru Mining & Construction'">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="grid gap-10 lg:grid-cols-5">
            <div class="lg:col-span-3 reveal">
                <img
                    src="{{ $project->image ? asset('storage/'.$project->image) : 'https://images.unsplash.com/photo-1590496794008-383c8070b257?auto=format&fit=crop&w=1200&q=80' }}"
                    alt="{{ $project->title }}"
                    class="h-[380px] w-full rounded-2xl object-cover shadow-2xl shadow-black/40 md:h-[460px]"
                >
            </div>
            <div class="glass-panel lg:col-span-2 reveal p-8">
                <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Project Details</p>
                <h1 class="mt-3 text-3xl font-extrabold text-white md:text-4xl">{{ $project->title }}</h1>
                <p class="mt-3 text-sm font-medium text-brand-200">{{ $project->location ?: 'Tanzania' }}</p>
                <p class="mt-6 leading-8 text-white/75">{{ $project->description }}</p>
                @if($project->licence)
                    <a href="{{ asset('storage/'.$project->licence) }}" target="_blank" class="mt-4 inline-flex rounded-lg bg-brand-500/20 px-4 py-2 text-sm font-semibold text-brand-200 transition hover:bg-brand-500/30">View Project Licence</a>
                @endif
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="rounded-2xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-1 hover:bg-brand-400">Request Similar Project</a>
                    <a href="{{ route('projects') }}" class="rounded-2xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-1 hover:bg-white/10">Back to Projects</a>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProjects->count())
        <section class="mx-auto max-w-7xl px-6 pb-20">
            <div class="flex items-end justify-between gap-4">
                <h2 class="text-3xl font-bold text-white">Related Projects</h2>
                <a href="{{ route('projects') }}" class="text-sm font-semibold text-brand-300 transition hover:text-brand-200">View all projects</a>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach($relatedProjects as $item)
                    <article class="group relative overflow-hidden rounded-2xl border border-white/10 shadow-xl shadow-black/30 reveal">
                        <img class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-110" src="{{ $item->image ? asset('storage/'.$item->image) : 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $item->title }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5">
                            <h3 class="text-lg font-semibold text-white">{{ $item->title }}</h3>
                            <a href="{{ route('projects.show', $item) }}" class="mt-2 inline-flex rounded-lg bg-brand-500/80 px-3 py-1 text-xs font-medium text-white transition hover:bg-brand-500">View details</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.site>

