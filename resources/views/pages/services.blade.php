<x-layouts.site title="Services | Faru Mining & Construction">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="glass-panel px-8 py-12 reveal">
            <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Our Services</p>
            <h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">Industrial Services Engineered for Performance</h1>
            <p class="mt-4 max-w-3xl leading-8 text-white/75">From mining support to heavy infrastructure execution, our teams deliver premium outcomes with modern equipment and strict safety standards.</p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $service)
                <article class="premium-card reveal">
                    <img class="mb-5 h-44 w-full rounded-2xl object-cover" src="{{ $service->image ? asset('storage/'.$service->image) : 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $service->title }}">
                    <h2 class="text-xl font-semibold text-white">{{ $service->title }}</h2>
                    <p class="mt-3 text-sm leading-7 text-white/75">{{ $service->description }}</p>
                </article>
            @empty
                <p class="text-white/60">Services will appear here.</p>
            @endforelse
        </div>
    </section>
</x-layouts.site>

