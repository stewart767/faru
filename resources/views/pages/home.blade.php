<x-layouts.site title="Faru Mining & Construction | Home">
    @php($heroSlider = $sliders->first())
    <section class="relative overflow-hidden {{ $heroSlider?->image ? '' : 'hero-overlay' }}" @if($heroSlider?->image) style="background-image:linear-gradient(to right, rgba(0,0,0,0.92), rgba(0,0,0,0.52)), url('{{ asset('storage/'.$heroSlider->image) }}'); background-size:cover; background-position:center;" @endif>
        <div class="mx-auto max-w-7xl px-6 py-24 md:py-32">
            <div class="max-w-3xl reveal">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-brand-300">Premium Mining Excellence</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight text-white md:text-6xl">{{ $heroSlider->title ?? 'Modern Industrial Solutions for Mining, Infrastructure, and Growth.' }}</h1>
                <p class="mt-6 text-lg leading-8 text-white/90">{{ $heroSlider->subtitle ?? 'Faru Mining & Construction delivers high-value projects with advanced equipment, specialist teams, and disciplined execution across Tanzania.' }}</p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}" class="rounded-2xl bg-brand-500 px-7 py-3 text-sm font-semibold text-white shadow-xl shadow-brand-900/40 transition-all duration-300 hover:-translate-y-1 hover:bg-brand-400">Explore Projects</a>
                    <a href="{{ route('contact') }}" class="rounded-2xl border border-white/30 bg-white/10 px-7 py-3 text-sm font-semibold text-white backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:bg-white/20">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto -mt-10 max-w-7xl px-6 reveal">
        <div class="grid gap-5 md:grid-cols-3">
            <article class="premium-card">
                <div class="mb-4 inline-flex rounded-xl bg-brand-500/20 p-3 text-brand-200">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 20V10L12 4L20 10V20H4Z"/><path d="M9 20V14H15V20"/></svg>
                </div>
                <h3 class="text-xl font-semibold text-white">Services</h3>
                <p class="mt-2 text-sm text-white/75">Integrated engineering, excavation, and construction support tailored to complex operations.</p>
            </article>
            <article class="premium-card">
                <div class="mb-4 inline-flex rounded-xl bg-brand-500/20 p-3 text-brand-200">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 18L8 12L12 16L16 10L21 14"/><path d="M21 6V14H13"/></svg>
                </div>
                <h3 class="text-xl font-semibold text-white">Mining Solutions</h3>
                <p class="mt-2 text-sm text-white/75">Production support and site optimization for safe, efficient, and reliable mining workflows.</p>
            </article>
            <article class="premium-card">
                <div class="mb-4 inline-flex rounded-xl bg-brand-500/20 p-3 text-brand-200">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 8H20V20H4V8Z"/><path d="M8 8V4H16V8"/></svg>
                </div>
                <h3 class="text-xl font-semibold text-white">Projects</h3>
                <p class="mt-2 text-sm text-white/75">Proven track record delivering industrial projects with precision, quality, and accountability.</p>
            </article>
        </div>
    </section>

    <section class="mx-auto mt-20 max-w-7xl px-6">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div class="reveal">
                <img src="{{ !empty($siteSettings?->about_image) ? asset('storage/'.$siteSettings->about_image) : 'https://images.unsplash.com/photo-1581094478176-7c4f4f579f66?auto=format&fit=crop&w=1200&q=80' }}" alt="About Faru" class="w-full rounded-2xl object-cover shadow-2xl shadow-black/40">
            </div>
            <div class="premium-card reveal">
                <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Who We Are</p>
                <h2 class="mt-3 text-3xl font-bold text-white">{{ $siteSettings->about_title ?? "Driving Tanzania's Future Through Industrial Excellence" }}</h2>
                <p class="mt-4 leading-7 text-white/75">{{ $siteSettings->about_description ?? 'Founded in Tanzania, Faru Mining & Construction has grown through discipline, safety leadership, and high-performance project delivery for mining and infrastructure clients.' }}</p>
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
                <a href="{{ route('about') }}" class="mt-7 inline-flex rounded-xl border border-white/20 px-5 py-2.5 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/10">Learn More</a>
            </div>
        </div>
    </section>

    <section class="mx-auto mt-20 max-w-7xl px-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Our Services</p>
                <h2 class="mt-2 text-3xl font-bold text-white">Specialized Industrial Capabilities</h2>
            </div>
            <a href="{{ route('services') }}" class="text-sm font-semibold text-brand-300 transition hover:text-brand-200">View all services</a>
        </div>
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($services as $service)
                <article class="premium-card reveal">
                    <div class="mb-4 inline-flex rounded-xl bg-brand-500/20 p-3 text-brand-200">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12H19"/><path d="M12 5V19"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm text-white/75">{{ \Illuminate\Support\Str::limit($service->description, 110) }}</p>
                </article>
            @empty
                <p class="text-white/60">Services will appear here.</p>
            @endforelse
        </div>
    </section>

    <section class="mx-auto mt-20 max-w-7xl px-6 reveal">
        <div class="glass-panel grid gap-8 px-8 py-10 text-center md:grid-cols-3">
            <div>
                <p class="text-4xl font-extrabold text-white" data-counter-target="120">0</p>
                <p class="mt-2 text-sm uppercase tracking-[0.18em] text-white/75">Projects Delivered</p>
            </div>
            <div>
                <p class="text-4xl font-extrabold text-white" data-counter-target="65">0</p>
                <p class="mt-2 text-sm uppercase tracking-[0.18em] text-white/75">Satisfied Clients</p>
            </div>
            <div>
                <p class="text-4xl font-extrabold text-white" data-counter-target="15">0</p>
                <p class="mt-2 text-sm uppercase tracking-[0.18em] text-white/75">Years Experience</p>
            </div>
        </div>
    </section>

    <section class="mx-auto mt-20 max-w-7xl px-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Projects</p>
                <h2 class="mt-2 text-3xl font-bold text-white">Recent Work & Delivery</h2>
            </div>
            <a href="{{ route('projects') }}" class="text-sm font-semibold text-brand-300 transition hover:text-brand-200">Explore gallery</a>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($projects as $project)
                <article class="group relative overflow-hidden rounded-2xl border border-white/10 shadow-xl shadow-black/30 reveal">
                    <img class="h-64 w-full object-cover transition-transform duration-500 group-hover:scale-110" src="{{ $project->image ? asset('storage/'.$project->image) : 'https://images.unsplash.com/photo-1590496794008-383c8070b257?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $project->title }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5">
                        <h3 class="text-lg font-semibold text-white">{{ $project->title }}</h3>
                        <p class="text-sm text-brand-200">{{ $project->location }}</p>
                        <a href="{{ route('projects.show', $project) }}" class="mt-3 inline-flex rounded-lg bg-brand-500/80 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-500">View details</a>
                    </div>
                </article>
            @empty
                <p class="text-white/60">Projects will appear here.</p>
            @endforelse
        </div>
    </section>

    <section class="mx-auto my-20 max-w-7xl px-6 reveal">
        <div class="rounded-3xl bg-gradient-to-r from-black via-brand-700 to-brand-500 px-8 py-12 text-center shadow-2xl shadow-black/50 md:px-16">
            <h2 class="text-3xl font-bold text-white md:text-4xl">Ready to Build Something Exceptional?</h2>
            <p class="mx-auto mt-4 max-w-2xl text-white">Partner with Faru for premium execution, dependable delivery, and measurable industrial impact.</p>
            <a href="{{ route('contact') }}" class="mt-8 inline-flex rounded-2xl bg-white px-7 py-3 text-sm font-semibold text-black transition-all duration-300 hover:-translate-y-1">Start a Conversation</a>
        </div>
    </section>
</x-layouts.site>

