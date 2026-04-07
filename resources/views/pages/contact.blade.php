<x-layouts.site title="Contact | Faru Mining & Construction">
    <section class="mx-auto max-w-7xl px-6 py-16">
        <div class="glass-panel px-8 py-12 reveal">
            <p class="text-sm uppercase tracking-[0.2em] text-brand-300">Contact</p>
            <h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">Let's Discuss Your Next Project</h1>
            <p class="mt-4 max-w-3xl leading-8 text-white/75">Speak with our team about mining support, construction delivery, or long-term industrial partnerships.</p>
        </div>

        @if(session('success'))
            <div class="mt-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 p-4 text-sm text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <form method="POST" action="{{ route('contact.store') }}" class="premium-card reveal">
                @csrf
                <h2 class="text-2xl font-bold text-white">Send a Message</h2>
                <div class="mt-5 grid gap-4">
                    <input name="name" value="{{ old('name') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Your Name" required>
                    <input name="email" type="email" value="{{ old('email') }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Email Address" required>
                    <textarea name="message" rows="5" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Message" required>{{ old('message') }}</textarea>
                    <button class="rounded-2xl bg-brand-500 px-6 py-3 text-sm font-semibold text-white transition-all duration-300 hover:-translate-y-1 hover:bg-brand-400">Send Message</button>
                    @if($errors->any())
                        <p class="text-sm text-red-300">{{ $errors->first() }}</p>
                    @endif
                </div>
            </form>

            <div class="space-y-6 reveal">
                <div class="premium-card">
                    <h3 class="text-xl font-semibold text-white">Contact Details</h3>
                    <div class="mt-4 space-y-2 text-white/75">
                        <p>Email: {{ $siteSettings->contact_email ?? 'info@faru.co.tz' }}</p>
                        <p>Phone: {{ $siteSettings->contact_phone ?? '+255 700 000 000' }}</p>
                        <p>{{ $siteSettings->contact_address ?? 'Dar es Salaam, Tanzania' }}</p>
                    </div>
                </div>
                <iframe class="h-72 w-full rounded-2xl border border-white/10 shadow-xl shadow-black/30" src="{{ $siteSettings->google_map_iframe ?? 'https://maps.google.com/maps?q=Dar%20es%20Salaam&t=&z=13&ie=UTF8&iwloc=&output=embed' }}" loading="lazy"></iframe>
            </div>
        </div>
    </section>
</x-layouts.site>

