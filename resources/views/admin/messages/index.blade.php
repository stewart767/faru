<x-layouts.admin title="Contact Messages">
    <div class="space-y-4">
        @foreach($messages as $message)
            <article class="glass-panel p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-white">{{ $message->name }} <span class="text-sm text-white/60">({{ $message->email }})</span></h3>
                        <p class="mt-2 text-white/75">{{ $message->message }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.messages.destroy',$message) }}">@csrf @method('DELETE')<button class="text-sm text-red-300">Delete</button></form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-4">{{ $messages->links() }}</div>
</x-layouts.admin>

