@extends('backend.layouts.app')
@section('title', 'Career')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Career opportunities</h5>
                    <small class="text-muted">Manage the vacancies shown on the public Career page.</small>
                </div>
                <a href="{{ route('admin.careers.create') }}" class="btn btn-primary">+ Add opportunity</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th>Location</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($careers as $career)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $career->title }}</div>
                                    <small class="text-muted">{{ $career->employment_type ?: 'Position' }}</small>
                                </td>
                                <td>{{ $career->location ?: 'Not specified' }}</td>
                                <td>{{ $career->deadline?->format('M j, Y') ?? 'Open until filled' }}</td>
                                <td>
                                    @if ($career->is_active && (! $career->deadline || $career->deadline->isToday() || $career->deadline->isFuture()))
                                        <span class="badge bg-label-success">Open</span>
                                    @else
                                        <span class="badge bg-label-secondary">Closed / Draft</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.careers.edit', $career) }}"
                                        class="btn btn-sm btn-label-primary">Edit</a>
                                    <form action="{{ route('admin.careers.destroy', $career) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this opportunity permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-label-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No opportunities yet. Add a role when your team is hiring.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
