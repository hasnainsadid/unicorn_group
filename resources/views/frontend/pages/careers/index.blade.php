@extends('frontend.layouts.app')
@section('title', 'Career')
@section('meta_description', 'Explore career opportunities and grow with Unicorn Group.')
@section('content')
    @include('frontend.layouts.partials.breadcrumb')

    <section class="career-hero">
        <div class="container career-hero-inner">
            <div class="career-hero-copy">
                <span class="eyebrow">Build what moves us</span>
                <h2 class="section-title">Make your next move <span>matter.</span></h2>
                <p class="section-sub">Join a team bringing dependable engineering solutions to life. Explore our current opportunities and grow your career with purpose.</p>
                <a href="#open-roles" class="btn btn-primary">Explore open roles <span aria-hidden="true">↓</span></a>
            </div>
            <div class="career-hero-art" aria-hidden="true">
                <div class="career-art-orbit career-art-orbit-one"></div>
                <div class="career-art-orbit career-art-orbit-two"></div>
                <div class="career-art-tile career-art-tile-one">GROW<br><span>TOGETHER</span></div>
                <div class="career-art-tile career-art-tile-two">ENGINEERING<br><span>A BETTER TOMORROW</span></div>
                <span class="career-art-spark career-art-spark-one">✦</span>
                <span class="career-art-spark career-art-spark-two">✦</span>
            </div>
        </div>
    </section>

    <section class="career-roles" id="open-roles">
        <div class="container">
            <div class="career-section-heading">
                <div>
                    <span class="eyebrow">Find your place</span>
                    <h2 class="section-title">Open <span>Opportunities</span></h2>
                </div>
                <span class="career-role-count">{{ $careers->count() }} open role{{ $careers->count() === 1 ? '' : 's' }}</span>
            </div>

            @if ($careers->isNotEmpty())
                <div class="career-list">
                    @foreach ($careers as $career)
                        <article class="career-card">
                            <div class="career-card-icon" aria-hidden="true">↗</div>
                            <div class="career-card-copy">
                                <div class="career-card-meta">
                                    @if ($career->employment_type)
                                        <span>{{ $career->employment_type }}</span>
                                    @endif
                                    @if ($career->location)
                                        <span>{{ $career->location }}</span>
                                    @endif
                                    @if ($career->deadline)
                                        <span>Apply by {{ $career->deadline->format('M j, Y') }}</span>
                                    @endif
                                </div>
                                <h3>{{ $career->title }}</h3>
                                <p>{{ $career->summary }}</p>
                            </div>
                            <a href="{{ route('careers.show', $career->slug) }}" class="career-card-link">
                                View role <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="career-empty">
                    <span class="career-empty-icon" aria-hidden="true">✦</span>
                    <h3>No open roles right now</h3>
                    <p>We don't have any current openings, but we're always growing. Please check back soon.</p>
                    <a href="{{ route('contact') }}" class="btn btn-ghost">Get in touch</a>
                </div>
            @endif
        </div>
    </section>

    <section class="career-values">
        <div class="container career-values-inner">
            <span class="career-values-mark" aria-hidden="true">UG</span>
            <div>
                <span class="eyebrow">More than a job</span>
                <h2 class="section-title">Grow with a team that <span>builds to last.</span></h2>
                <p>Bring your ideas, develop your craft and work alongside people who care about quality, trust and meaningful service.</p>
            </div>
        </div>
    </section>
@endsection
