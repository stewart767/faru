<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($siteSettings->site_name ?? 'Faru Mining and Construction Company Ltd') }}</title>
    <meta name="description" content="Faru Mining and Construction Company Ltd delivers reliable mining, construction, equipment supply, and infrastructure solutions in Tanzania.">
    <meta name="keywords" content="Faru, Tanzania, mining, construction, civil engineering, infrastructure">
    <meta property="og:title" content="{{ $title ?? 'Faru Mining and Construction Company Ltd' }}">
    <meta property="og:description" content="Industrial excellence in mining and construction across Tanzania.">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <header class="sticky top-0 z-50 px-3 py-3 md:px-6">
        <div class="glass-panel mx-auto max-w-7xl px-4 py-3 md:px-6">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="group flex items-center gap-3">
                    @if(!empty($siteSettings?->logo))
                        <span class="flex h-10 max-w-[140px] items-center justify-center rounded-xl border border-white/15 bg-black/60 px-2 md:max-w-[180px]">
                            <img src="{{ asset('storage/'.$siteSettings->logo) }}" class="max-h-6 w-auto max-w-full object-contain md:max-h-7" alt="Logo">
                        </span>
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-300 to-brand-500 text-black shadow-lg shadow-brand-500/30">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 18L10 10L13.5 13.5L20 6" />
                                <path d="M20 10V6H16" />
                            </svg>
                        </span>
                    @endif
                    <span class="text-sm font-semibold tracking-wide text-white transition group-hover:text-brand-300 md:text-base">{{ $siteSettings->site_name ?? 'Faru Mining' }}</span>
                </a>

                <button type="button" class="rounded-lg border border-white/20 p-2 text-white md:hidden" data-mobile-menu-btn aria-expanded="false">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 6H20M4 12H20M4 18H20" />
                    </svg>
                </button>

                <nav class="hidden items-center gap-7 text-sm font-medium text-white/90 md:flex">
                    <a href="{{ route('home') }}" class="transition-all duration-300 hover:text-brand-300">Home</a>
                    <a href="{{ route('about') }}" class="transition-all duration-300 hover:text-brand-300">About</a>
                    <a href="{{ route('services') }}" class="transition-all duration-300 hover:text-brand-300">Services</a>
                    <a href="{{ route('projects') }}" class="transition-all duration-300 hover:text-brand-300">Projects</a>
                    <a href="{{ route('careers') }}" class="transition-all duration-300 hover:text-brand-300">Careers</a>
                    <a href="{{ route('contact') }}" class="transition-all duration-300 hover:text-brand-300">Contact</a>
                </nav>

                <a href="{{ route('admin.login') }}" class="hidden rounded-xl border border-brand-300/50 bg-brand-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-brand-200 transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-500/20 md:block">Admin</a>
            </div>

            <nav class="mt-4 hidden flex-col gap-3 rounded-xl border border-white/10 bg-black/90 p-4 text-sm text-white/90 md:hidden" data-mobile-menu>
                <a href="{{ route('home') }}" class="transition hover:text-brand-300">Home</a>
                <a href="{{ route('about') }}" class="transition hover:text-brand-300">About</a>
                <a href="{{ route('services') }}" class="transition hover:text-brand-300">Services</a>
                <a href="{{ route('projects') }}" class="transition hover:text-brand-300">Projects</a>
                <a href="{{ route('careers') }}" class="transition hover:text-brand-300">Careers</a>
                <a href="{{ route('contact') }}" class="transition hover:text-brand-300">Contact</a>
                <a href="{{ route('admin.login') }}" class="mt-1 rounded-xl border border-brand-300/50 bg-brand-500/10 px-4 py-2 text-center text-xs font-semibold uppercase tracking-wide text-brand-200">Admin</a>
            </nav>
        </div>
    </header>

    <main>{{ $slot }}</main>

    <footer class="mt-20 border-t border-white/10 bg-black/90">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 md:grid-cols-4">
            <div class="md:col-span-2">
                <h3 class="text-xl font-semibold text-white">{{ $siteSettings->site_name ?? 'Faru Mining & Construction' }}</h3>
                <p class="mt-3 max-w-lg text-sm leading-6 text-white/75">{{ $siteSettings->footer_description ?? 'A premium industrial partner delivering reliable mining, infrastructure, and engineering solutions.' }}</p>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wide text-white/90">Quick Links</h4>
                <div class="mt-4 flex flex-col gap-2 text-sm text-white/60">
                    <a href="{{ route('services') }}" class="transition hover:text-brand-300">Services</a>
                    <a href="{{ route('projects') }}" class="transition hover:text-brand-300">Projects</a>
                    <a href="{{ route('careers') }}" class="transition hover:text-brand-300">Careers</a>
                    <a href="{{ route('contact') }}" class="transition hover:text-brand-300">Contact</a>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wide text-white/90">Contact</h4>
                <div class="mt-4 space-y-2 text-sm text-white/60">
                    <p>{{ $siteSettings->footer_email ?? 'info@faru.co.tz' }}</p>
                    <p>{{ $siteSettings->footer_phone ?? '+255 700 000 000' }}</p>
                    <p>{{ $siteSettings->footer_address ?? 'Dar es Salaam, Tanzania' }}</p>
                    <div class="flex items-center gap-3 pt-2">
                        @if(!empty($siteSettings?->linkedin_url))<a href="{{ $siteSettings->linkedin_url }}" class="rounded-lg border border-white/15 p-2" target="_blank" rel="noopener">in</a>@endif
                        @if(!empty($siteSettings?->facebook_url))<a href="{{ $siteSettings->facebook_url }}" class="rounded-lg border border-white/15 p-2" target="_blank" rel="noopener">fb</a>@endif
                        @if(!empty($siteSettings?->instagram_url))<a href="{{ $siteSettings->instagram_url }}" class="rounded-lg border border-white/15 p-2" target="_blank" rel="noopener">ig</a>@endif
                        @if(!empty($siteSettings?->twitter_url))<a href="{{ $siteSettings->twitter_url }}" class="rounded-lg border border-white/15 p-2" target="_blank" rel="noopener">x</a>@endif
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-white/60">{{ $siteSettings->copyright_text ?? ('Copyright ' . date('Y') . ' ' . ($siteSettings->site_name ?? 'Faru')) }}</div>
    </footer>
</body>
</html>

