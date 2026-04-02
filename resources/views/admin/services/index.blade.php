@extends('admin.layout')
@section('header', 'Manage Services')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold text-dark">All Services</h5>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-2"></i>New Service</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Icon</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td class="text-warning fs-4">{!! $service->icon !!}</td>
                    <td class="fw-bold">{{ $service->title }}</td>
                    <td class="text-secondary">{{ \Illuminate\Support\Str::limit($service->description, 60) }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">No services found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
