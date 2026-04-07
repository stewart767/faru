<x-layouts.admin title="Admin Profile">
    <div class="grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="glass-panel grid gap-4 p-6">@csrf @method('PUT')
            <h2 class="text-lg font-semibold text-white">Profile Information</h2>
            <input name="name" value="{{ old('name', $user->name) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Name" required>
            <input name="email" value="{{ old('email', $user->email) }}" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Email" required>
            <input type="file" name="profile_picture" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3">
            @if($user->profile_picture)
                <img src="{{ asset('storage/'.$user->profile_picture) }}" class="h-16 w-16 rounded-full object-cover" alt="Profile">
            @endif
            <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update Profile</button>
        </form>

        <form method="POST" action="{{ route('admin.profile.password.update') }}" class="glass-panel grid gap-4 p-6">@csrf @method('PUT')
            <h2 class="text-lg font-semibold text-white">Change Password</h2>
            <input type="password" name="current_password" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Current password" required>
            <input type="password" name="password" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="New password" required>
            <input type="password" name="password_confirmation" class="rounded-2xl border border-white/15 bg-black/80 px-4 py-3" placeholder="Confirm password" required>
            <button class="rounded-2xl bg-brand-500 px-4 py-3 text-sm font-semibold text-white">Update Password</button>
        </form>
    </div>
</x-layouts.admin>
