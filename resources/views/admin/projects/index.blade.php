@extends('admin.layout')
@section('header', 'Manage Projects')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">All Projects</h5>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-2"></i>New Project</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Completed</th>
                    <th>Licence</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-light text-muted d-flex align-items-center justify-content-center border rounded" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-bold">{{ $project->title }}</td>
                    <td class="text-secondary">{{ $project->location ?? 'N/A' }}</td>
                    <td class="text-secondary">{{ $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('M d, Y') : 'Ongoing' }}</td>
                    <td>
                        @if($project->licence)
                            <a href="{{ asset('storage/' . $project->licence) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Licence"><i class="fa-solid fa-file-invoice"></i></a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No projects found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
