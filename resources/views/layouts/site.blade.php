<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Faru Mining and Construction Company Ltd' }}</title>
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
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-300 to-brand-500 text-black shadow-lg shadow-brand-500/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 18L10 10L13.5 13.5L20 6" />
                            <path d="M20 10V6H16" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold tracking-wide text-white transition group-hover:text-brand-300 md:text-base">Faru Mining</span>
                </a>
                <nav class="hidden items-center gap-7 text-sm font-medium text-white/90 md:flex">
                    <a href="{{ route('home') }}" class="transition-all duration-300 hover:text-brand-300">Home</a>
                    <a href="{{ route('about') }}" class="transition-all duration-300 hover:text-brand-300">About</a>
                    <a href="{{ route('services') }}" class="transition-all duration-300 hover:text-brand-300">Services</a>
                    <a href="{{ route('projects') }}" class="transition-all duration-300 hover:text-brand-300">Projects</a>
                    <a href="{{ route('careers') }}" class="transition-all duration-300 hover:text-brand-300">Careers</a>
                    <a href="{{ route('contact') }}" class="transition-all duration-300 hover:text-brand-300">Contact</a>
                </nav>
            </div>
        </div>
    </header>
    <main>{{ $slot }}</main>
</body>
</html>

