<?php

use App\Models\Career;
use App\Models\NewsEvent;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('shows published news and events while hiding drafts and scheduled stories', function () {
    $published = NewsEvent::factory()->create([
        'title' => 'Published engineering update',
        'slug' => 'published-engineering-update',
        'type' => 'news',
        'body' => '<script>alert("unsafe")</script>',
        'published_at' => now()->subMinute(),
        'is_published' => true,
    ]);
    $draft = NewsEvent::factory()->create([
        'title' => 'Unpublished company update',
        'slug' => 'unpublished-company-update',
        'is_published' => false,
    ]);
    NewsEvent::factory()->create([
        'title' => 'Future scheduled update',
        'slug' => 'future-scheduled-update',
        'published_at' => now()->addDay(),
        'is_published' => true,
    ]);

    $this->get(route('news-events.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title)
        ->assertDontSee('Future scheduled update');

    $this->get(route('news-events.show', $published->slug))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(&quot;unsafe&quot;)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert("unsafe")</script>', false);
    $this->get(route('news-events.show', $draft->slug))->assertNotFound();
});

it('shows only open career opportunities and escapes role details', function () {
    $openCareer = Career::factory()->create([
        'title' => 'Lift Service Engineer',
        'slug' => 'lift-service-engineer',
        'requirements' => '<script>alert("unsafe")</script>',
    ]);
    Career::factory()->create([
        'title' => 'Expired Technician Role',
        'slug' => 'expired-technician-role',
        'deadline' => today()->subDay(),
    ]);
    Career::factory()->create([
        'title' => 'Draft Operations Role',
        'slug' => 'draft-operations-role',
        'is_active' => false,
    ]);

    $this->get(route('careers.index'))
        ->assertOk()
        ->assertSee($openCareer->title)
        ->assertDontSee('Expired Technician Role')
        ->assertDontSee('Draft Operations Role');

    $this->get(route('careers.show', $openCareer->slug))
        ->assertOk()
        ->assertSee('&lt;script&gt;alert(&quot;unsafe&quot;)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert("unsafe")</script>', false)
        ->assertSee('mailto:unicorngroup.com@gmail.com?subject=Lift%20Service%20Engineer', false)
        ->assertSee('The role title will be pre-filled in your email subject.');

    $this->get(route('careers.show', 'expired-technician-role'))->assertNotFound();
});

it('requires authentication to manage news events and career opportunities', function () {
    $this->get(route('admin.news-events.index'))->assertRedirect('/login');
    $this->get(route('admin.careers.index'))->assertRedirect('/login');
});

it('places news and career links between projects and gallery in the main menu', function () {
    $response = $this->get(route('home'))->assertOk();
    $content = $response->getContent();
    $projectPosition = strpos($content, 'href="'.route('projects.index').'"');
    $newsPosition = strpos($content, 'href="'.route('news-events.index').'"');
    $careerPosition = strpos($content, 'href="'.route('careers.index').'"');
    $galleryPosition = strpos($content, 'href="'.route('gallery').'"');

    expect($projectPosition)->not->toBeFalse();
    expect($newsPosition)->not->toBeFalse();
    expect($careerPosition)->not->toBeFalse();
    expect($galleryPosition)->not->toBeFalse();
    expect($projectPosition)->toBeLessThan($newsPosition);
    expect($newsPosition)->toBeLessThan($careerPosition);
    expect($careerPosition)->toBeLessThan($galleryPosition);
});

it('creates and updates a news event with a cover image', function () {
    $user = User::factory()->create();
    $image = UploadedFile::fake()->image('company-event.jpg', 32, 24);
    $storedImagePath = null;

    try {
        $response = $this->actingAs($user)->post(route('admin.news-events.store'), [
            'title' => 'Engineering Showcase',
            'type' => 'event',
            'summary' => 'Meet our engineering team.',
            'body' => "A day of learning.\nAnd collaboration.",
            'event_date' => today()->addWeek()->toDateString(),
            'is_published' => '1',
            'image' => $image,
        ]);

        $newsEvent = NewsEvent::where('title', 'Engineering Showcase')->firstOrFail();
        $storedImagePath = $newsEvent->image;

        $response->assertRedirect(route('admin.news-events.edit', $newsEvent));
        $this->assertModelExists($newsEvent);
        expect($newsEvent->slug)->toBe('engineering-showcase');
        expect($newsEvent->is_published)->toBeTrue();
        expect(file_exists(public_path($storedImagePath)))->toBeTrue();

        $this->actingAs($user)->put(route('admin.news-events.update', $newsEvent), [
            'title' => 'Engineering Showcase Updated',
            'type' => 'event',
            'summary' => 'Updated event summary.',
            'body' => 'Updated event details.',
            'event_date' => today()->addWeek()->toDateString(),
            'is_published' => '1',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.news-events.edit', $newsEvent));

        $newsEvent->refresh();
        expect($newsEvent->title)->toBe('Engineering Showcase Updated');
        expect($newsEvent->image)->toBeNull();
        expect(file_exists(public_path($storedImagePath)))->toBeFalse();
    } finally {
        if ($storedImagePath) {
            imageDeleteManager($storedImagePath);
        }
    }
});

it('requires an event date before an event can be created', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('admin.news-events.create'))
        ->post(route('admin.news-events.store'), [
            'title' => 'Upcoming event',
            'type' => 'event',
            'summary' => 'An event without a date.',
            'body' => 'Event details.',
        ])
        ->assertRedirect(route('admin.news-events.create'))
        ->assertSessionHasErrors(['event_date']);

    $this->assertDatabaseCount('news_events', 0);
});

it('rejects invalid cover files before saving a news story', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('admin.news-events.create'))
        ->post(route('admin.news-events.store'), [
            'title' => 'Invalid cover story',
            'type' => 'news',
            'summary' => 'The uploaded file is not an image.',
            'body' => 'Story details.',
            'image' => UploadedFile::fake()->create('not-an-image.txt', 1, 'text/plain'),
        ])
        ->assertRedirect(route('admin.news-events.create'))
        ->assertSessionHasErrors(['image']);

    $this->assertDatabaseCount('news_events', 0);
});

it('requires a title and summary before a career opportunity can be created', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.careers.store'), [])
        ->assertSessionHasErrors(['title', 'summary']);

    $this->assertDatabaseCount('careers', 0);
});

it('creates a career opportunity and hides it after closing applications', function () {
    $user = User::factory()->create();
    $payload = [
        'title' => 'Senior Lift Engineer',
        'employment_type' => 'Full-time',
        'location' => 'Dhaka',
        'deadline' => today()->addMonth()->toDateString(),
        'summary' => 'Support installation and maintenance.',
        'responsibilities' => "Inspect equipment.\nSupport site teams.",
        'requirements' => 'Relevant engineering experience.',
        'is_active' => '1',
    ];

    $response = $this->actingAs($user)->post(route('admin.careers.store'), $payload);
    $career = Career::where('title', 'Senior Lift Engineer')->firstOrFail();

    $response->assertRedirect(route('admin.careers.edit', $career));
    $this->assertModelExists($career);
    expect($career->slug)->toBe('senior-lift-engineer');
    $this->get(route('careers.show', $career->slug))->assertOk();

    $this->actingAs($user)->put(route('admin.careers.update', $career), [
        ...$payload,
        'is_active' => '0',
    ])->assertRedirect(route('admin.careers.edit', $career));

    $career->refresh();
    expect($career->is_active)->toBeFalse();
    $this->get(route('careers.show', $career->slug))->assertNotFound();
});
