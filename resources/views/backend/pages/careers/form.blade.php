@extends('backend.layouts.app')
@section('title', $career->exists ? 'Edit Opportunity' : 'New Opportunity')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $career->exists ? 'Edit opportunity' : 'Create an opportunity' }}</h5>
                <a href="{{ route('admin.careers.index') }}" class="btn btn-label-secondary btn-sm">← All opportunities</a>
            </div>
            <div class="card-body">
                <form action="{{ $career->exists ? route('admin.careers.update', $career) : route('admin.careers.store') }}"
                    method="POST">
                    @csrf
                    @if ($career->exists)
                        @method('PUT')
                    @endif

                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="form-label" for="title">Job title</label>
                            <input id="title" name="title" type="text"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $career->title) }}" maxlength="180" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="employment_type">Employment type</label>
                            <input id="employment_type" name="employment_type" type="text"
                                class="form-control @error('employment_type') is-invalid @enderror"
                                value="{{ old('employment_type', $career->employment_type) }}"
                                placeholder="Full-time, Contract...">
                            @error('employment_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="location">Location</label>
                            <input id="location" name="location" type="text"
                                class="form-control @error('location') is-invalid @enderror"
                                value="{{ old('location', $career->location) }}" placeholder="Dhaka, Bangladesh">
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="deadline">Application deadline</label>
                            <input id="deadline" name="deadline" type="date"
                                class="form-control @error('deadline') is-invalid @enderror"
                                value="{{ old('deadline', $career->deadline?->format('Y-m-d')) }}">
                            @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">Expired roles are hidden automatically.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="summary">Short description</label>
                            <textarea id="summary" name="summary" rows="2"
                                class="form-control @error('summary') is-invalid @enderror" maxlength="500" required>{{ old('summary', $career->summary) }}</textarea>
                            @error('summary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="responsibilities">Responsibilities</label>
                            <textarea id="responsibilities" name="responsibilities" rows="6"
                                class="form-control @error('responsibilities') is-invalid @enderror"
                                placeholder="Add each responsibility on a new line">{{ old('responsibilities', $career->responsibilities) }}</textarea>
                            @error('responsibilities') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="requirements">Requirements</label>
                            <textarea id="requirements" name="requirements" rows="6"
                                class="form-control @error('requirements') is-invalid @enderror"
                                placeholder="Add each requirement on a new line">{{ old('requirements', $career->requirements) }}</textarea>
                            @error('requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input id="is_active" class="form-check-input" type="checkbox" name="is_active" value="1"
                                    @checked(old('is_active', $career->is_active))>
                                <label class="form-check-label" for="is_active">Open for applications</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary">{{ $career->exists ? 'Save changes' : 'Create opportunity' }}</button>
                        <a href="{{ route('admin.careers.index') }}" class="btn btn-label-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
