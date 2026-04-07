<x-layouts.site title="About Us | Faru Mining & Construction">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="glass-panel px-8 py-12 reveal">
            <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Who We Are</p>
            <h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">{{ $siteSettings->about_title ?? "Driving Tanzania's Future Through Industrial Excellence" }}</h1>
            <p class="mt-5 max-w-3xl leading-8 text-white/75">{{ $siteSettings->about_description ?? 'Founded in Tanzania, Faru Mining & Construction has grown through discipline, safety leadership, and high-performance project delivery for mining and infrastructure clients.' }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 pb-16">
        <div class="grid items-center gap-8 lg:grid-cols-2">
            <div class="reveal">
                <img src="{{ !empty($siteSettings?->about_image) ? asset('storage/'.$siteSettings->about_image) : 'https://images.unsplash.com/photo-1581094478176-7c4f4f579f66?auto=format&fit=crop&w=1200&q=80' }}" alt="Faru team" class="w-full rounded-2xl object-cover shadow-2xl shadow-black/30">
            </div>
            <div class="premium-card reveal">
                <h2 class="text-2xl font-bold text-white">A Premium Corporate Mining Brand</h2>
                <p class="mt-4 leading-7 text-white/75">We focus on dependable execution, modern systems, and transparent communication to keep projects on schedule and within strategic goals.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <h3 class="font-semibold text-brand-300">Mission</h3>
                        <p class="mt-2 text-sm text-white/75">{{ $siteSettings->mission ?? 'Deliver world-class industrial and construction solutions that create long-term value.' }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <h3 class="font-semibold text-brand-300">Vision</h3>
                        <p class="mt-2 text-sm text-white/75">{{ $siteSettings->vision ?? "Be East Africa's most trusted partner for mining and infrastructure development." }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 pb-20">
        <h2 class="text-3xl font-bold text-white reveal">Core Values</h2>
        <div class="mt-7 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach(['Safety First', 'Integrity', 'Operational Excellence', 'Community Impact'] as $value)
                <article class="premium-card reveal">
                    <div class="mb-3 inline-flex rounded-xl bg-brand-500/20 p-3 text-brand-200">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 13L9 17L19 7"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white">{{ $value }}</h3>
                    <p class="mt-2 text-sm text-white/75">Embedded in every stage of planning, execution, and client partnership.</p>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.site>

