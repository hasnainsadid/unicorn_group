<?php

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('lists projects with a thumbnail in their configured order', function () {
    $laterProject = Project::factory()->create([
        'title' => 'Later Project',
        'sort_order' => 2,
    ]);
    $firstProject = Project::factory()->create([
        'title' => 'First Project',
        'sort_order' => 1,
    ]);
    $laterProject->images()->create(['image' => 'uploads/later.jpg', 'sort_order' => 1]);
    $firstProject->images()->create(['image' => 'uploads/first.jpg', 'sort_order' => 1]);

    $response = $this->get(route('projects.index'));

    $response->assertOk()->assertSee('First Project')->assertSee('Later Project');
    expect(strpos($response->getContent(), 'First Project'))
        ->toBeLessThan(strpos($response->getContent(), 'Later Project'));
});

it('shows only eight featured projects on the homepage with an explore link', function () {
    foreach (range(1, 9) as $position) {
        $project = Project::factory()->create([
            'title' => 'Homepage Project '.$position,
            'slug' => 'homepage-project-'.$position,
            'sort_order' => $position,
        ]);
        $project->images()->create(['image' => 'uploads/home-'.$position.'.jpg', 'sort_order' => 1]);
    }

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Homepage Project 1')
        ->assertSee('Homepage Project 8')
        ->assertDontSee('Homepage Project 9')
        ->assertSee('Explore More Projects');
});

it('shows the ordered gallery and escaped project details', function () {
    $project = Project::factory()->create([
        'title' => 'Project Detail',
        'products' => 'Passenger lift',
        'project_period' => 'January - March 2025',
        'details' => '<script>alert("unsafe")</script>',
    ]);
    $project->images()->create(['image' => 'uploads/first-photo.jpg', 'sort_order' => 1]);
    $project->images()->create(['image' => 'uploads/second-photo.jpg', 'sort_order' => 2]);

    $response = $this->get(route('projects.show', $project->slug));

    $response->assertOk()
        ->assertSee('Project Detail')
        ->assertSee('Passenger lift')
        ->assertSee('January - March 2025')
        ->assertSee('Project Detail photo 1')
        ->assertSee('Project Detail photo 2')
        ->assertSee('&lt;script&gt;alert(&quot;unsafe&quot;)&lt;/script&gt;', false)
        ->assertDontSee('<script>alert("unsafe")</script>', false);

    expect(strpos($response->getContent(), 'Project Detail photo 1'))
        ->toBeLessThan(strpos($response->getContent(), 'Project Detail photo 2'));
});

it('does not publish a project until it has a picture', function () {
    $project = Project::factory()->create(['slug' => 'without-picture']);

    $this->get(route('projects.index'))->assertOk()->assertDontSee($project->title);
    $this->get(route('projects.show', $project->slug))->assertNotFound();
});

it('requires a verified user to manage projects', function () {
    $this->get(route('admin.projects.index'))->assertRedirect('/login');
});

it('creates a project and redirects to its image manager', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.projects.create'))
        ->assertOk()
        ->assertSee('Project Title');

    $response = $this->actingAs($user)->post(route('admin.projects.store'), [
        'title' => 'New Project',
        'short_description' => 'A newly completed installation.',
        'products' => 'Passenger lifts',
        'project_period' => '2025',
        'details' => 'Project details.',
    ]);

    $project = Project::where('title', 'New Project')->firstOrFail();

    $response->assertRedirect(route('admin.projects.edit', $project));
    $this->assertModelExists($project);

    $this->actingAs($user)
        ->get(route('admin.projects.edit', $project))
        ->assertOk()
        ->assertSee('Project Pictures')
        ->assertSee('Drag &amp; drop pictures here', false);
});

it('rejects project creation without its required title and short description', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('admin.projects.store'), [])
        ->assertSessionHasErrors(['title', 'short_description']);

    $this->assertDatabaseCount('projects', 0);
});

it('uploads a project picture and uses it as the first thumbnail', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['slug' => 'upload-project']);

    $response = $this->actingAs($user)->postJson(
        route('admin.projects.images.store', $project),
        ['image' => UploadedFile::fake()->image('project.jpg', 24, 24)]
    );

    $response->assertOk()->assertJsonPath('id', ProjectImage::first()->id);
    $image = ProjectImage::firstOrFail();

    try {
        $this->assertModelExists($image);
        expect($image->sort_order)->toBe(1);
        expect(file_exists(public_path($image->image)))->toBeTrue();
    } finally {
        imageDeleteManager($image->image);
    }
});

it('rejects project picture uploads that are not valid images', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();

    $this->actingAs($user)->postJson(
        route('admin.projects.images.store', $project),
        ['image' => UploadedFile::fake()->create('not-an-image.txt', 1, 'text/plain')]
    )->assertUnprocessable();

    $this->assertDatabaseCount('project_images', 0);
});

it('rejects image reorder requests containing another project image', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $otherProject = Project::factory()->create();
    $image = $project->images()->create(['image' => 'uploads/one.jpg', 'sort_order' => 1]);
    $otherImage = $otherProject->images()->create(['image' => 'uploads/other.jpg', 'sort_order' => 1]);

    $this->actingAs($user)
        ->postJson(route('admin.projects.images.reorder', $project), ['ids' => [$image->id, $otherImage->id]])
        ->assertUnprocessable();

    $this->assertDatabaseHas('project_images', ['id' => $image->id, 'sort_order' => 1]);
    $this->assertDatabaseHas('project_images', ['id' => $otherImage->id, 'sort_order' => 1]);
});

it('saves the reordered project pictures', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $firstImage = $project->images()->create(['image' => 'uploads/one.jpg', 'sort_order' => 1]);
    $secondImage = $project->images()->create(['image' => 'uploads/two.jpg', 'sort_order' => 2]);

    $this->actingAs($user)
        ->postJson(route('admin.projects.images.reorder', $project), ['ids' => [$secondImage->id, $firstImage->id]])
        ->assertOk()
        ->assertJson(['ok' => true]);

    $this->assertDatabaseHas('project_images', ['id' => $secondImage->id, 'sort_order' => 1]);
    $this->assertDatabaseHas('project_images', ['id' => $firstImage->id, 'sort_order' => 2]);
});
