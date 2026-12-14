@if ($projects->isNotEmpty())
    <section class="home-projects">
        <div class="container">
            <div class="section-head center reveal">
                <span class="eyebrow">Our Work</span>
                <h2 class="section-title">Featured <span>Projects</span></h2>
                <p class="section-sub">A closer look at projects delivered by our team.</p>
            </div>
            <div class="grid-3 project-card-grid">
                @foreach ($projects as $project)
                    @include('frontend.pages.project.partials.card', ['project' => $project])
                @endforeach
            </div>
            <div class="project-explore">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Explore More Projects</a>
            </div>
        </div>
    </section>
@endif
