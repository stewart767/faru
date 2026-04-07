<x-layouts.admin title="Projects">
    <a href="{{ route('admin.projects.create') }}" class="mb-5 inline-flex rounded-xl bg-brand-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-400">Add Project</a>
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-black/70">
        <table class="w-full text-sm">
            <tr class="text-left text-white/75"><th class="px-4 py-3">Title</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Licence</th><th class="px-4 py-3">Action</th></tr>
            @foreach($projects as $project)
                <tr class="border-t border-white/10">
                    <td class="px-4 py-3">{{ $project->title }}</td>
                    <td class="px-4 py-3">{{ $project->location }}</td>
                    <td class="px-4 py-3">
                        @if($project->licence)
                            <a href="{{ asset('storage/'.$project->licence) }}" target="_blank" class="text-brand-300 underline">View</a>
                        @else
                            <span class="text-white/60">-</span>
                        @endif
                    </td>
                    <td class="space-x-3 px-4 py-3"><a href="{{ route('admin.projects.edit',$project) }}" class="text-brand-300">Edit</a><form class="inline" method="POST" action="{{ route('admin.projects.destroy',$project) }}">@csrf @method('DELETE')<button class="text-red-300">Delete</button></form></td>
                </tr>
            @endforeach
        </table>
    </div>
    <div class="mt-4">{{ $projects->links() }}</div>
</x-layouts.admin>

