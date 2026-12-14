@extends('backend.layouts.app')
@section('title', $newsEvent->exists ? 'Edit News & Event' : 'New News & Event')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $newsEvent->exists ? 'Edit story' : 'Create a story' }}</h5>
                <a href="{{ route('admin.news-events.index') }}" class="btn btn-label-secondary btn-sm">← All stories</a>
            </div>
            <div class="card-body">
                <form
                    action="{{ $newsEvent->exists ? route('admin.news-events.update', $newsEvent) : route('admin.news-events.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($newsEvent->exists)
                        @method('PUT')
                    @endif

                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="form-label" for="title">Title</label>
                            <input id="title" name="title" type="text"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $newsEvent->title) }}" maxlength="180" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="type">Story type</label>
                            <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="news" @selected(old('type', $newsEvent->type ?: 'news') === 'news')>News</option>
                                <option value="event" @selected(old('type', $newsEvent->type) === 'event')>Event</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="summary">Short description</label>
                            <textarea id="summary" name="summary" rows="2"
                                class="form-control @error('summary') is-invalid @enderror" maxlength="500" required>{{ old('summary', $newsEvent->summary) }}</textarea>
                            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="body">Full story</label>
                            <textarea id="body" name="body" rows="9"
                                class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $newsEvent->body) }}</textarea>
                            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="event_date">Event date</label>
                            <input id="event_date" name="event_date" type="date"
                                class="form-control @error('event_date') is-invalid @enderror"
                                value="{{ old('event_date', $newsEvent->event_date?->format('Y-m-d')) }}">
                            @error('event_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">Required for events; leave blank for news.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="published_at">Publish date and time</label>
                            <input id="published_at" name="published_at" type="datetime-local"
                                class="form-control @error('published_at') is-invalid @enderror"
                                value="{{ old('published_at', $newsEvent->published_at?->format('Y-m-d\TH:i')) }}">
                            @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">Leave blank to publish immediately when enabled.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="image">Cover image (JPG, PNG or WEBP; max 10 MB)</label>
                            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                                class="form-control @error('image') is-invalid @enderror">
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if ($newsEvent->image)
                                <div class="mt-3 d-flex align-items-center gap-3">
                                    <img src="{{ imageShow($newsEvent->image) }}" alt=""
                                        style="width:110px;height:72px;object-fit:cover;border-radius:8px">
                                    <div class="form-check">
                                        <input id="remove_image" class="form-check-input" type="checkbox" name="remove_image"
                                            value="1">
                                        <label class="form-check-label" for="remove_image">Remove current image</label>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input id="is_published" class="form-check-input" type="checkbox" name="is_published"
                                    value="1" @checked(old('is_published', $newsEvent->is_published))>
                                <label class="form-check-label" for="is_published">Published (uncheck to save as draft)</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary">{{ $newsEvent->exists ? 'Save changes' : 'Create story' }}</button>
                        <a href="{{ route('admin.news-events.index') }}" class="btn btn-label-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
