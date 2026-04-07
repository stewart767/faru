<x-layouts.site title="Careers | Faru Mining & Construction">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="glass-panel px-8 py-12 reveal">
            <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Careers</p>
            <h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">Build Your Career with an Industry Leader</h1>
            <p class="mt-4 max-w-3xl leading-8 text-white/75">Join professionals shaping high-impact mining and infrastructure projects with safety, innovation, and growth opportunities.</p>
        </div>

        @if(session('success'))
            <div class="mt-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 p-4 text-sm text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="mt-10 grid gap-4">
            @forelse($jobs as $job)
                <article class="premium-card reveal">
                    <h2 class="text-xl font-semibold text-white">{{ $job->title }}</h2>
                    <p class="mt-1 text-sm text-brand-300">Deadline: {{ $job->deadline?->format('d M Y') }}</p>
                    <p class="mt-3 text-sm leading-7 text-white/75">{{ $job->description }}</p>
                </article>
            @empty
                <p class="text-white/60">No open positions right now.</p>
            @endforelse
        </div>

        <div class="mt-12 premium-card reveal">
            <h2 class="text-2xl font-bold text-white">Application Form</h2>
            <form method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2">
                @csrf
                <select name="job_id" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white md:col-span-2">
                    <option value="">General Application</option>
                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}" @selected(old('job_id') == $job->id)>{{ $job->title }}</option>
                    @endforeach
                </select>
                <input name="full_name" value="{{ old('full_name') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Full Name" required>
                <input name="email" type="email" value="{{ old('email') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Email" required>
                <input name="phone" value="{{ old('phone') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white md:col-span-2" placeholder="Phone Number" required>
                <textarea name="cover_letter" rows="5" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white md:col-span-2" placeholder="Cover Letter" required>{{ old('cover_letter') }}</textarea>
                <input type="file" name="cv_file" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white md:col-span-2" accept=".pdf,.doc,.docx">
                <button class="rounded-2xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-1 hover:bg-brand-400 md:col-span-2 md:justify-self-start">Submit Application</button>
                @if($errors->any())
                    <p class="text-sm text-red-300 md:col-span-2">{{ $errors->first() }}</p>
                @endif
            </form>
        </div>
    </section>
</x-layouts.site>

