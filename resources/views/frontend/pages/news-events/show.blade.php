@extends('frontend.layouts.app')
@section('title', $newsEvent->title)
@section('meta_description', $newsEvent->summary)
@section('og_image', $newsEvent->image ? imageShow($newsEvent->image) : '')
@section('crumbs')
    <span class="sep">/</span><a href="{{ route('news-events.index') }}">News &amp; Events</a>
@endsection
@section('content')
    @include('frontend.layouts.partials.breadcrumb')

    <section class="news-story">
        <div class="container news-story-container">
            <a href="{{ route('news-events.index') }}" class="news-back">← Back to News &amp; Events</a>
            <article>
                <header class="news-story-header">
                    <span class="news-type news-type-inline">{{ $newsEvent->type === 'event' ? 'Event' : 'News' }}</span>
                    <div class="news-story-date">
                        @if ($newsEvent->type === 'event' && $newsEvent->event_date)
                            Event date · {{ $newsEvent->event_date->format('F j, Y') }}
                            <span aria-hidden="true">·</span>
                        @endif
                        {{ $newsEvent->published_at->format('F j, Y') }}
                    </div>
                    <h1>{{ $newsEvent->title }}</h1>
                    <p class="news-story-summary">{{ $newsEvent->summary }}</p>
                </header>

                @if ($newsEvent->image)
                    <figure class="news-story-image">
                        <img src="{{ imageShow($newsEvent->image) }}" alt="{{ $newsEvent->title }}">
                    </figure>
                @endif

                <div class="news-story-body">{{ $newsEvent->body }}</div>
                <a href="{{ route('news-events.index') }}" class="btn btn-ghost">Explore more stories</a>
            </article>
        </div>
    </section>
@endsection
