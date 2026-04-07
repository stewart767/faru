<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-black text-white">
    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside class="border-b border-white/10 bg-black/80 p-5 backdrop-blur lg:border-b-0 lg:border-r">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-300 to-brand-500 text-black">FM</span>
                <span class="text-sm font-semibold tracking-wide text-white">Faru Admin</span>
            </a>
            <nav class="mt-8 space-y-2 text-sm text-white/90">
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.services.index') }}">Services</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.projects.index') }}">Projects</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.jobs.index') }}">Jobs</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.applications.index') }}">Applications</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.gallery.index') }}">Gallery</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.messages.index') }}">Messages</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.sliders.index') }}">Sliders</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.about.edit') }}">About</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.contact.edit') }}">Contact</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.footer.edit') }}">Footer</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.appearance.edit') }}">Appearance</a>
                <a class="block rounded-xl px-3 py-2 transition hover:bg-white/10" href="{{ route('admin.profile.edit') }}">Profile</a>
            </nav>
        </aside>
        <div>
            <header class="sticky top-0 z-30 border-b border-white/10 bg-black/85 px-5 py-4 backdrop-blur md:px-8">
                <div class="flex items-center justify-between">
                    <h1 class="text-xl font-semibold text-white">{{ $title ?? 'Dashboard' }}</h1>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="rounded-xl border border-brand-300/50 bg-brand-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-brand-200 transition hover:bg-brand-500/20">Logout</button>
                    </form>
                </div>
            </header>
            <main class="px-5 py-6 md:px-8">
                @if(session('success'))
                    <div class="mb-5 rounded-2xl border border-brand-300/40 bg-brand-500/10 p-3 text-sm text-brand-200">{{ session('success') }}</div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

