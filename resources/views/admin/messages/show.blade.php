@extends('admin.layout')
@section('header', 'Read Message')
@section('content')
<div class="card p-4" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">{{ $message->subject ?? 'No Subject' }}</h5>
            <div class="text-muted small">
                From: <strong>{{ $message->name }}</strong> ({{ $message->email }})<br>
                Date: {{ $message->created_at->format('M d, Y - h:i A') }}
            </div>
        </div>
        <div>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Inbox</a>
        </div>
    </div>
    
    <div class="p-4 bg-light rounded mb-4" style="min-height: 200px; white-space: pre-wrap;">{{ $message->content }}</div>
    
    <div class="text-end">
        <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject ?? 'Your Inquiry') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-reply me-2"></i> Reply directly via Email</a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="d-inline float-start" onsubmit="return confirm('Delete this message?');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger fw-bold"><i class="fa-solid fa-trash me-2"></i> Delete Message</button>
        </form>
    </div>
</div>
@endsection
