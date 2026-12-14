<?php

use App\Models\Achievement;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('shows ordered achievement images in a marquee after homepage projects', function () {
    $project = Project::factory()->create(['slug' => 'achievement-home-project']);
    $project->images()->create(['image' => 'uploads/project-cover.jpg', 'sort_order' => 1]);
    $firstImagePath = imageUploadManager(
        UploadedFile::fake()->image('achievement-first.jpg', 24, 24),
        'achievement-first',
        'achievements'
    );
    $secondImagePath = imageUploadManager(
        UploadedFile::fake()->image('achievement-second.jpg', 24, 24),
        'achievement-second',
        'achievements'
    );

    try {
        Achievement::create(['image' => $secondImagePath, 'sort_order' => 2]);
        Achievement::create(['image' => $firstImagePath, 'sort_order' => 1]);

        $response = $this->get(route('home'))->assertOk();
        $content = $response->getContent();
        $projectPosition = strpos($content, 'class="home-projects"');
        $achievementPosition = strpos($content, 'id="achievements"');
        $firstImagePosition = strpos($content, basename($firstImagePath));
        $secondImagePosition = strpos($content, basename($secondImagePath));

        expect($projectPosition)->not->toBeFalse();
        expect($achievementPosition)->not->toBeFalse();
        expect($projectPosition)->toBeLessThan($achievementPosition);
        expect($firstImagePosition)->toBeLessThan($secondImagePosition);
        expect($content)->toContain('class="marquee achievements-marquee"');
        expect($content)->toContain(
            asset('frontend/css/style.css').'?v='.filemtime(public_path('frontend/css/style.css'))
        );
        expect($content)->toContain(
            asset('frontend/js/main.js').'?v='.filemtime(public_path('frontend/js/main.js'))
        );
    } finally {
        imageDeleteManager($firstImagePath);
        imageDeleteManager($secondImagePath);
    }
});

it('requires authentication to manage achievement images', function () {
    $this->get(route('admin.achievements.index'))->assertRedirect('/login');
    $this->post(route('admin.achievements.store'))->assertRedirect('/login');
});

it('provides project-style drag and drop controls in the achievement manager', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.achievements.index'))
        ->assertOk()
        ->assertSee('Drag &amp; drop achievement pictures here', false)
        ->assertSee('Choose a folder')
        ->assertSee('achievementFolderInput')
        ->assertSee('achievement-image-progress');
});

it('uploads achievement images through the drag and drop manager and stores their display order', function () {
    $user = User::factory()->create();
    $paths = [];

    try {
        $firstResponse = $this->actingAs($user)->postJson(route('admin.achievements.store'), [
            'image' => UploadedFile::fake()->image('award-one.jpg', 32, 24),
        ]);
        $secondResponse = $this->actingAs($user)->postJson(route('admin.achievements.store'), [
            'image' => UploadedFile::fake()->image('award-two.png', 32, 24),
        ]);
        $achievements = Achievement::ordered()->get();
        $paths = $achievements->pluck('image')->all();

        $firstResponse->assertOk()->assertJsonPath('id', $achievements[0]->id);
        $secondResponse->assertOk()->assertJsonPath('id', $achievements[1]->id);
        expect($achievements)->toHaveCount(2);
        expect($achievements[0]->sort_order)->toBe(1);
        expect($achievements[1]->sort_order)->toBe(2);
        expect(file_exists(public_path($achievements[0]->image)))->toBeTrue();
        expect(file_exists(public_path($achievements[1]->image)))->toBeTrue();
    } finally {
        foreach ($paths as $path) {
            imageDeleteManager($path);
        }
    }
});

it('rejects invalid achievement uploads without creating records', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('admin.achievements.store'), [
            'image' => UploadedFile::fake()->create('not-an-image.txt', 1, 'text/plain'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['image']);

    $this->assertDatabaseCount('achievements', 0);
});

it('saves the reordered achievement images', function () {
    $user = User::factory()->create();
    $firstImage = Achievement::create(['image' => 'uploads/achievement-one.jpg', 'sort_order' => 1]);
    $secondImage = Achievement::create(['image' => 'uploads/achievement-two.jpg', 'sort_order' => 2]);

    $this->actingAs($user)
        ->postJson(route('admin.achievements.reorder'), ['ids' => [$secondImage->id, $firstImage->id]])
        ->assertOk()
        ->assertJson(['ok' => true]);

    $this->assertDatabaseHas('achievements', ['id' => $secondImage->id, 'sort_order' => 1]);
    $this->assertDatabaseHas('achievements', ['id' => $firstImage->id, 'sort_order' => 2]);
});

it('rejects incomplete achievement image order requests', function () {
    $user = User::factory()->create();
    $image = Achievement::create(['image' => 'uploads/achievement-one.jpg', 'sort_order' => 1]);
    Achievement::create(['image' => 'uploads/achievement-two.jpg', 'sort_order' => 2]);

    $this->actingAs($user)
        ->postJson(route('admin.achievements.reorder'), ['ids' => [$image->id]])
        ->assertUnprocessable();
});

it('removes an achievement image from storage when it is deleted', function () {
    $user = User::factory()->create();
    $path = imageUploadManager(
        UploadedFile::fake()->image('achievement-delete.jpg', 24, 24),
        'achievement',
        'achievements'
    );
    $achievement = Achievement::create(['image' => $path, 'sort_order' => 1]);

    $response = $this->actingAs($user)->deleteJson(route('admin.achievements.destroy', $achievement));

    $response->assertOk()->assertJson(['ok' => true]);
    $this->assertDatabaseMissing('achievements', ['id' => $achievement->id]);
    expect(file_exists(public_path($path)))->toBeFalse();
});
