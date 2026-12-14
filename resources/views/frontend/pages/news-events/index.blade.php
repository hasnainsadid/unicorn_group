@extends('frontend.layouts.app')
@section('title', 'News & Events')
@section('meta_description', 'The latest news, company updates and events from Unicorn Group.')
@section('content')
    @include('frontend.layouts.partials.breadcrumb')

    <section class="news-page">
        <div class="container">
            <div class="news-heading">
                <div>
                    <span class="eyebrow">Inside Unicorn Group</span>
                    <h2 class="section-title">News <span>&amp;</span> Events</h2>
                    <p class="section-sub">Company milestones, industry updates and moments worth sharing.</p>
                </div>
                <span class="news-heading-mark" aria-hidden="true">U<span>G</span></span>
            </div>

            @if ($newsEvents->isNotEmpty())
                <div class="news-grid">
                    @foreach ($newsEvents as $newsEvent)
                        <article class="news-card">
                            <a class="news-card-image" href="{{ route('news-events.show', $newsEvent->slug) }}"
                                @if ($newsEvent->image) style="background-image:url('{{ imageShow($newsEvent->image) }}')" @endif>
                                @if (! $newsEvent->image)
                                    <span class="news-image-monogram" aria-hidden="true">UG</span>
                                @endif
                                <span class="news-type">{{ $newsEvent->type === 'event' ? 'Event' : 'News' }}</span>
                            </a>
                            <div class="news-card-body">
                                <div class="news-date">
                                    @if ($newsEvent->type === 'event' && $newsEvent->event_date)
                                        <span>Event · {{ $newsEvent->event_date->format('M j, Y') }}</span>
                                    @else
                                        <span>{{ $newsEvent->published_at->format('M j, Y') }}</span>
                                    @endif
                                </div>
                                <h3><a href="{{ route('news-events.show', $newsEvent->slug) }}">{{ $newsEvent->title }}</a></h3>
                                <p>{{ $newsEvent->summary }}</p>
                                <a class="news-read-more" href="{{ route('news-events.show', $newsEvent->slug) }}">
                                    Read story <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="news-pagination">{{ $newsEvents->links() }}</div>
            @else
                <div class="news-empty">
                    <span class="news-empty-icon" aria-hidden="true">✦</span>
                    <h3>Good things are happening.</h3>
                    <p>Our latest stories and events will appear here soon. Check back for updates from Unicorn Group.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
