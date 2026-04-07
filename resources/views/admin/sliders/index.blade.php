<x-layouts.admin title="Sliders">
    <a href="{{ route('admin.sliders.create') }}" class="mb-5 inline-flex rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-400">Add Slider</a>
    <div class="grid gap-4 md:grid-cols-2">
        @foreach($sliders as $slider)
            <article class="glass-panel p-4">
                <img src="{{ $slider->image ? asset('storage/'.$slider->image) : 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $slider->title }}" class="h-44 w-full rounded-xl object-cover">
                <h3 class="mt-3 text-lg font-semibold text-white">{{ $slider->title }}</h3>
                <p class="text-sm text-white/75">{{ $slider->subtitle }}</p>
                <p class="mt-1 text-xs {{ $slider->is_active ? 'text-emerald-300' : 'text-red-300' }}">{{ $slider->is_active ? 'Active' : 'Inactive' }}</p>
                <div class="mt-3 space-x-3 text-sm">
                    <a href="{{ route('admin.sliders.edit', $slider) }}" class="text-brand-300">Edit</a>
                    <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" class="inline">@csrf @method('DELETE')<button class="text-red-300">Delete</button></form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-4">{{ $sliders->links() }}</div>
</x-layouts.admin>
