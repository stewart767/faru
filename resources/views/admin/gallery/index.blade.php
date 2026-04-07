<x-layouts.admin title="Gallery Images">
    <a href="{{ route('admin.gallery.create') }}" class="mb-5 inline-flex rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-400">Upload Image</a>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($images as $image)
            <div class="glass-panel p-3">
                <img src="{{ asset('storage/'.$image->image) }}" class="h-36 w-full rounded-xl object-cover" alt="{{ $image->title }}">
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-xs text-white/90">{{ $image->title }}</span>
                    <form method="POST" action="{{ route('admin.gallery.destroy',$image) }}">@csrf @method('DELETE')<button class="text-xs text-red-300">Delete</button></form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $images->links() }}</div>
</x-layouts.admin>

