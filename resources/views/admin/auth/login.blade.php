<x-layouts.site title="Admin Login">
    <section class="mx-auto max-w-md px-6 py-20">
        <form method="POST" action="{{ route('admin.login.submit') }}" class="glass-panel p-8">
            @csrf
            <h1 class="text-3xl font-bold text-white">Admin Login</h1>
            <p class="mt-2 text-sm text-white/75">Access the Faru management panel.</p>
            <input name="email" type="email" class="mt-6 w-full rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Email" required>
            <input name="password" type="password" class="mt-3 w-full rounded-2xl border border-white/15 bg-black/80 px-4 py-3 text-white" placeholder="Password" required>
            <label class="mt-4 flex items-center gap-2 text-sm text-white/75"><input type="checkbox" name="remember"> Remember me</label>
            <button class="mt-5 w-full rounded-2xl bg-brand-500 px-4 py-3 font-semibold text-white transition hover:bg-brand-400">Login</button>
            @if($errors->any())<p class="mt-3 text-sm text-red-300">{{ $errors->first() }}</p>@endif
        </form>
    </section>
</x-layouts.site>

