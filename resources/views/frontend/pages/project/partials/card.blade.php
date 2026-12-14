<a class="p-card project-card-link" href="{{ route('projects.show', $project->slug) }}">
    <div class="p-img" role="img" aria-label="{{ $project->title }}"
        style="background-image:url('{{ $project->coverImage->url }}');background-size:contain;background-position:center;background-repeat:no-repeat;background-color:var(--primary-2)">
    </div>
    <div class="p-body project-card-body">
        <h3>{{ $project->title }}</h3>
        <p>{{ $project->short_description }}</p>
        @if ($project->products || $project->project_period)
            <div class="project-meta">
                @if ($project->products)
                    <span><b>Products:</b> {{ $project->products }}</span>
                @endif
                @if ($project->project_period)
                    <span><b>Duration:</b> {{ $project->project_period }}</span>
                @endif
            </div>
        @endif
        <span class="more">View project <span>→</span></span>
    </div>
</a>
