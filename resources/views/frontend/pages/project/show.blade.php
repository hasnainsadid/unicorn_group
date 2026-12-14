@extends('frontend.layouts.app')
@section('title', $project->title)
@section('meta_description', $project->short_description)
@section('og_image', $project->images->first()?->url)

@section('crumbs')
    <span class="sep">/</span><a href="{{ route('projects.index') }}">Projects</a>
@endsection

@section('content')
    @include('frontend.layouts.partials.breadcrumb')
    <section>
        <div class="container">
            <div class="section-head center reveal">
                <span class="eyebrow">Project</span>
                <h2 class="section-title">{{ $project->title }}</h2>
                <p class="section-sub">{{ $project->short_description }}</p>
            </div>

            @if ($project->images->isNotEmpty())
                <div class="project-gallery reveal">
                    <div class="project-gallery-track" id="projectGallery" tabindex="0" aria-label="Project photos">
                        @foreach ($project->images as $image)
                            <figure class="project-slide"
                                style="--project-slide-image: url('{{ $image->url }}')">
                                <img src="{{ $image->url }}" alt="{{ $project->title }} photo {{ $loop->iteration }}"
                                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                            </figure>
                        @endforeach
                    </div>
                    @if ($project->images->count() > 1)
                        <button class="project-gallery-arrow previous" type="button" id="projectPrevious"
                            aria-label="Previous photo">←</button>
                        <button class="project-gallery-arrow next" type="button" id="projectNext"
                            aria-label="Next photo">→</button>
                        <div class="project-gallery-count" id="projectGalleryCount" aria-live="polite">
                            1 / {{ $project->images->count() }}
                        </div>
                    @endif
                </div>
            @endif

            <div class="project-details reveal">
                <div class="project-details-heading">
                    <span class="eyebrow">Project details</span>
                    <h2>{{ $project->title }}</h2>
                    <p>{{ $project->short_description }}</p>
                </div>
                @if ($project->products || $project->project_period)
                    <dl class="project-facts">
                        @if ($project->products)
                            <div>
                                <dt>Products supplied</dt>
                                <dd>{{ $project->products }}</dd>
                            </div>
                        @endif
                        @if ($project->project_period)
                            <div>
                                <dt>Project duration</dt>
                                <dd>{{ $project->project_period }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif
                @if ($project->details)
                    <div class="project-description">{!! nl2br(e($project->details)) !!}</div>
                @endif
                <a href="{{ route('projects.index') }}" class="btn btn-ghost">← All projects</a>
            </div>
        </div>
    </section>

    @if ($project->images->count() > 1)
        <script>
            (() => {
                const gallery = document.getElementById('projectGallery');
                const count = document.getElementById('projectGalleryCount');
                const slides = [...gallery.children];
                let activeIndex = 0;

                const updateCount = () => {
                    activeIndex = Math.round(gallery.scrollLeft / gallery.clientWidth);
                    count.textContent = `${activeIndex + 1} / ${slides.length}`;
                };

                document.getElementById('projectPrevious').addEventListener('click', () => {
                    const target = (activeIndex - 1 + slides.length) % slides.length;
                    gallery.scrollTo({ left: target * gallery.clientWidth, behavior: 'smooth' });
                });
                document.getElementById('projectNext').addEventListener('click', () => {
                    const target = (activeIndex + 1) % slides.length;
                    gallery.scrollTo({ left: target * gallery.clientWidth, behavior: 'smooth' });
                });
                gallery.addEventListener('scroll', updateCount, { passive: true });
                gallery.addEventListener('keydown', event => {
                    if (event.key === 'ArrowLeft') {
                        document.getElementById('projectPrevious').click();
                    } else if (event.key === 'ArrowRight') {
                        document.getElementById('projectNext').click();
                    }
                });
            })();
        </script>
    @endif
@endsection
