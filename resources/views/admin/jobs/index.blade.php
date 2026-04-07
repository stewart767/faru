<x-layouts.admin title="Jobs">
    <a href="{{ route('admin.jobs.create') }}" class="mb-5 inline-flex rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-400">Add Job</a>
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-black/70">
        <table class="w-full text-sm">
            <tr class="text-left text-white/75"><th class="px-4 py-3">Title</th><th class="px-4 py-3">Deadline</th><th class="px-4 py-3">Action</th></tr>
            @foreach($jobs as $job)
                <tr class="border-t border-white/10">
                    <td class="px-4 py-3">{{ $job->title }}</td>
                    <td class="px-4 py-3">{{ $job->deadline?->format('d M Y') }}</td>
                    <td class="space-x-3 px-4 py-3"><a href="{{ route('admin.jobs.edit',$job) }}" class="text-brand-300">Edit</a><form class="inline" method="POST" action="{{ route('admin.jobs.destroy',$job) }}">@csrf @method('DELETE')<button class="text-red-300">Delete</button></form></td>
                </tr>
            @endforeach
        </table>
    </div>
    <div class="mt-4">{{ $jobs->links() }}</div>
</x-layouts.admin>

