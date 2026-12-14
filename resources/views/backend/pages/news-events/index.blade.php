@extends('backend.layouts.app')
@section('title', 'News & Events')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">News &amp; Events</h5>
                    <small class="text-muted">Publish company updates and upcoming events on the website.</small>
                </div>
                <a href="{{ route('admin.news-events.create') }}" class="btn btn-primary">+ Add Story</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Story</th>
                            <th>Type</th>
                            <th>Publish date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($newsEvents as $newsEvent)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($newsEvent->image)
                                            <img src="{{ imageShow($newsEvent->image) }}" alt=""
                                                style="width:64px;height:48px;object-fit:cover;border-radius:8px">
                                        @endif
                                        <span class="fw-semibold">{{ $newsEvent->title }}</span>
                                    </div>
                                </td>
                                <td>{{ ucfirst($newsEvent->type) }}</td>
                                <td>{{ $newsEvent->published_at?->format('M j, Y g:i A') ?? 'Not scheduled' }}</td>
                                <td>
                                    @if ($newsEvent->is_published && $newsEvent->published_at?->isPast())
                                        <span class="badge bg-label-success">Published</span>
                                    @else
                                        <span class="badge bg-label-secondary">Draft / Scheduled</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.news-events.edit', $newsEvent) }}"
                                        class="btn btn-sm btn-label-primary">Edit</a>
                                    <form action="{{ route('admin.news-events.destroy', $newsEvent) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this story permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-label-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No news or events yet. Add the first story to publish it.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
