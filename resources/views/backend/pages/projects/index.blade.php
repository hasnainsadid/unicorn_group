@extends('backend.layouts.app')
@section('title', 'Projects')

@section('content')
    <style>
        .project-admin-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:18px}
        .project-admin-card{border:1px solid rgba(120,130,150,.25);border-radius:12px;overflow:hidden;background:var(--bs-card-bg,#fff)}
        .project-admin-cover{aspect-ratio:4/3;position:relative;cursor:grab;background:#8884 center/cover no-repeat}
        .project-admin-cover:active{cursor:grabbing}
        .project-admin-cover img{width:100%;height:100%;object-fit:contain;background:#f6f7f9}
        .project-admin-count{position:absolute;right:8px;bottom:8px;background:rgba(0,0,0,.7);color:#fff;border-radius:20px;padding:2px 10px;font-size:.75rem}
        .project-admin-body{padding:12px 14px}
        .project-admin-body h6{margin:0 0 8px}
        .project-admin-card.ghost{opacity:.35}
    </style>
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Projects</h5>
                    <small class="text-muted">Drag projects to change their order on the website.</small>
                </div>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ New Project</a>
            </div>
            <div class="card-body">
                @if ($projects->isNotEmpty())
                    <div class="project-admin-grid" id="projectGrid">
                        @foreach ($projects as $project)
                            <article class="project-admin-card" data-id="{{ $project->id }}">
                                <div class="project-admin-cover">
                                    <img src="{{ $project->coverImage?->url ?? imageShow(null) }}" alt="{{ $project->title }}">
                                    <span class="project-admin-count">{{ $project->images_count }} photos</span>
                                </div>
                                <div class="project-admin-body">
                                    <h6>{{ $project->title }}</h6>
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                        class="btn btn-sm btn-label-primary">Manage</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this project and all its pictures permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-label-danger">Delete</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-muted py-4 mb-0">No projects yet. Click "+ New Project" to add one.</p>
                @endif
            </div>
        </div>
    </div>

    @if ($projects->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
        <script>
            (() => {
                const grid = document.getElementById('projectGrid');
                if (!grid || typeof Sortable === 'undefined') return;

                Sortable.create(grid, {
                    animation: 180,
                    ghostClass: 'ghost',
                    handle: '.project-admin-cover',
                    onEnd: () => {
                        const ids = [...grid.querySelectorAll('.project-admin-card')].map(card => card.dataset.id);
                        fetch(@json(route('admin.projects.reorder')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            },
                            body: JSON.stringify({ ids })
                        }).then(response => {
                            if (!response.ok) alert('Could not save the project order.');
                        });
                    }
                });
            })();
        </script>
    @endif
@endsection
