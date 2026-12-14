<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\NewsEvent;
use Illuminate\View\View;

class NewsEventController extends Controller
{
    public function index(): View
    {
        $newsEvents = NewsEvent::published()->latest('published_at')->paginate(9);

        return view('frontend.pages.news-events.index', compact('newsEvents'));
    }

    public function show(NewsEvent $newsEvent): View
    {
        abort_unless(
            NewsEvent::published()->whereKey($newsEvent->getKey())->exists(),
            404
        );

        return view('frontend.pages.news-events.show', compact('newsEvent'));
    }
}
