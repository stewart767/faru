<x-layouts.admin title="Job Applications">
    <div class="space-y-4">
        @foreach($applications as $application)
            <div class="glass-panel p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-semibold">{{ $application->full_name }} <span class="text-sm text-white/60">({{ $application->email }})</span></h3>
                        <p class="text-sm text-white/60">Phone: {{ $application->phone }}</p>
                        <p class="text-sm text-brand-300">Position: {{ $application->job?->title ?? 'General Application' }}</p>
                        <p class="mt-2 text-white/75">{{ $application->cover_letter }}</p>
                        @if($application->cv_file)
                            <a href="{{ asset('storage/'.$application->cv_file) }}" class="mt-2 inline-block text-sm text-brand-300 underline" target="_blank">View CV</a>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.applications.destroy', $application) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-300">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $applications->links() }}</div>
</x-layouts.admin>

