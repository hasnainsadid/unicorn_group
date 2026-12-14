<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\NewsEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsEventController extends Controller
{
    public function index(): View
    {
        $newsEvents = NewsEvent::latest('published_at')->latest('id')->get();

        return view('backend.pages.news-events.index', compact('newsEvents'));
    }

    public function create(): View
    {
        return view('backend.pages.news-events.form', ['newsEvent' => new NewsEvent]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['published_at'] = ($data['published_at'] ?? null) ?: ($data['is_published'] ? now() : null);

        if ($request->hasFile('image')) {
            $data['image'] = imageUploadManager($request->file('image'), $data['slug'], 'news-events');
        } else {
            unset($data['image']);
        }

        $newsEvent = NewsEvent::create($data);

        notify()->success('News or event created successfully.');

        return redirect()->route('admin.news-events.edit', $newsEvent);
    }

    public function edit(NewsEvent $newsEvent): View
    {
        return view('backend.pages.news-events.form', compact('newsEvent'));
    }

    public function update(Request $request, NewsEvent $newsEvent): RedirectResponse
    {
        $data = $this->validated($request);
        $data['published_at'] = ($data['published_at'] ?? null) ?: ($data['is_published'] ? now() : null);
        $oldImage = $newsEvent->image;
        $removeImage = $request->boolean('remove_image');

        if ($request->hasFile('image')) {
            $data['image'] = imageUploadManager($request->file('image'), $newsEvent->slug, 'news-events');
        } elseif ($removeImage) {
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $newsEvent->update($data);

        if ($oldImage && ($request->hasFile('image') || $removeImage)) {
            imageDeleteManager($oldImage);
        }

        notify()->success('News or event updated successfully.');

        return redirect()->route('admin.news-events.edit', $newsEvent);
    }

    public function destroy(NewsEvent $newsEvent): RedirectResponse
    {
        imageDeleteManager($newsEvent->image);
        $newsEvent->delete();

        notify()->success('News or event deleted successfully.');

        return redirect()->route('admin.news-events.index');
    }

    /**
     * @return array{title: string, type: string, summary: string, body: string, event_date?: ?string, published_at?: ?string, is_published: bool, image?: UploadedFile}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:news,event'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'event_date' => ['nullable', 'date', 'required_if:type,event'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:10240'],
            'remove_image' => ['sometimes', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        unset($data['remove_image']);

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'news-event';
        $slug = $base;
        $suffix = 2;

        while (NewsEvent::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
