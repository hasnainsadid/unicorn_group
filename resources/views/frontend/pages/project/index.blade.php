@extends('frontend.layouts.app')
@section('title', 'Projects')
@section('meta_description', 'Explore completed lift, escalator and engineering projects by Unicorn Group.')
@section('content')
    @include('frontend.layouts.partials.breadcrumb')
    <section>
        <div class="container">
            <div class="section-head center reveal">
                <span class="eyebrow">Our Projects</span>
                <h2 class="section-title">Work We're <span>Proud</span> Of</h2>
                <p class="section-sub">Explore the projects and solutions delivered by Unicorn Group.</p>
            </div>

            @if ($projects->isNotEmpty())
                <div class="grid-3 project-card-grid">
                    @foreach ($projects as $project)
                        @include('frontend.pages.project.partials.card', ['project' => $project])
                    @endforeach
                </div>
            @else
                <p class="section-sub project-empty">Projects are coming soon.</p>
            @endif
        </div>
    </section>
@endsection
