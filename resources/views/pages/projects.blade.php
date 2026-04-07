<x-layouts.site title="Projects | Faru Mining & Construction">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="glass-panel px-8 py-12 reveal">
            <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Portfolio</p>
            <h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">Signature Projects & Industrial Delivery</h1>
            <p class="mt-4 max-w-3xl leading-8 text-white/75">Explore completed works across mining, civil infrastructure, and heavy engineering environments.</p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($projects as $project)
                <article class="group relative overflow-hidden rounded-2xl border border-white/10 shadow-xl shadow-black/30 reveal">
                    <img class="h-64 w-full object-cover transition-transform duration-500 group-hover:scale-110" src="{{ $project->image ? asset('storage/'.$project->image) : 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $project->title }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-black/10 opacity-80 transition duration-300 group-hover:opacity-95"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5">
                        <h2 class="text-xl font-semibold text-white">{{ $project->title }}</h2>
                        <p class="text-sm text-brand-200">{{ $project->location }}</p>
                        <p class="mt-2 text-sm text-white/90">{{ \Illuminate\Support\Str::limit($project->description, 90) }}</p>
                        <a href="{{ route('projects.show', $project) }}" class="mt-3 inline-flex rounded-lg bg-brand-500/80 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-500">View details</a>
                    </div>
                </article>
            @empty
                <p class="text-white/60">Projects will appear here.</p>
            @endforelse
        </div>

        @if($galleryImages->count())
            <div class="mt-16">
                <h2 class="text-3xl font-bold text-white reveal">Project Gallery</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($galleryImages as $img)
                        <article class="group relative overflow-hidden rounded-2xl border border-white/10 reveal">
                            <img src="{{ asset('storage/'.$img->image) }}" alt="{{ $img->title }}" class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/80 via-black/20 to-transparent p-4 opacity-0 transition-all duration-300 group-hover:opacity-100">
                                <div>
                                    <p class="text-sm font-semibold text-white">{{ $img->title }}</p>
                                    <span class="mt-2 inline-flex rounded-lg bg-brand-500/80 px-3 py-1 text-xs font-medium text-white">View Project</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layouts.site>

