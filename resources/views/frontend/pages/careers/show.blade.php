@extends('frontend.layouts.app')
@section('title', $career->title)
@section('meta_description', $career->summary)
@section('crumbs')
    <span class="sep">/</span><a href="{{ route('careers.index') }}">Career</a>
@endsection
@section('content')
    @include('frontend.layouts.partials.breadcrumb')

    <section class="career-detail">
        <div class="container career-detail-layout">
            <article class="career-detail-main">
                <a href="{{ route('careers.index') }}" class="news-back">← All opportunities</a>
                <span class="eyebrow">Career opportunity</span>
                <h1>{{ $career->title }}</h1>
                <p class="career-detail-summary">{{ $career->summary }}</p>

                <div class="career-detail-block">
                    <h2>About the role</h2>
                    <p>Join Unicorn Group and contribute your skills to dependable engineering solutions and excellent service.</p>
                </div>
                @if ($career->responsibilities)
                    <div class="career-detail-block">
                        <h2>Responsibilities</h2>
                        <div class="career-detail-text">{{ $career->responsibilities }}</div>
                    </div>
                @endif
                @if ($career->requirements)
                    <div class="career-detail-block">
                        <h2>What we're looking for</h2>
                        <div class="career-detail-text">{{ $career->requirements }}</div>
                    </div>
                @endif
            </article>

            <aside class="career-detail-aside">
                <span class="eyebrow">The opportunity</span>
                <h2>{{ $career->title }}</h2>
                <dl>
                    @if ($career->employment_type)
                        <div><dt>Employment</dt><dd>{{ $career->employment_type }}</dd></div>
                    @endif
                    @if ($career->location)
                        <div><dt>Location</dt><dd>{{ $career->location }}</dd></div>
                    @endif
                    @if ($career->deadline)
                        <div><dt>Apply by</dt><dd>{{ $career->deadline->format('F j, Y') }}</dd></div>
                    @endif
                </dl>
                <a href="mailto:unicorngroup.com@gmail.com?subject={{ rawurlencode($career->title) }}"
                    class="btn btn-primary">Apply for this role <span aria-hidden="true">→</span></a>
                <p>To apply, email your CV to <a href="mailto:unicorngroup.com@gmail.com">unicorngroup.com@gmail.com</a>.
                    The role title will be pre-filled in your email subject.</p>
            </aside>
        </div>
    </section>
@endsection
