@extends('admin.layout')
@section('header', 'Messages Inbox')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">Contact Messages</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Status</th>
                    <th>Sender</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr class="{{ $msg->read ? '' : 'table-light fw-bold' }}">
                    <td>
                        @if(!$msg->read)
                        <span class="badge bg-primary rounded-pill">New</span>
                        @else
                        <span class="text-muted"><i class="fa-solid fa-check-double"></i> Read</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-block">{{ $msg->name }}</div>
                        <small class="text-muted">{{ $msg->email }}</small>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($msg->subject ?? 'No Subject', 50) }}</td>
                    <td class="text-secondary">{{ $msg->created_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fa-solid fa-eye"></i> View</a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No messages found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
