<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::withCount('images')->with('coverImage')->ordered()->get();

        return view('backend.pages.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('backend.pages.projects.form', ['project' => new Project]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['sort_order'] = (Project::max('sort_order') ?? 0) + 1;

        $project = Project::create($data);

        notify()->success('Project created. Add project pictures to publish it.');

        return redirect()->route('admin.projects.edit', $project);
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('backend.pages.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request));

        notify()->success('Project updated successfully.');

        return redirect()->route('admin.projects.edit', $project);
    }

    public function destroy(Project $project): RedirectResponse
    {
        foreach ($project->images as $image) {
            imageDeleteManager($image->image);
        }

        $project->delete();

        notify()->success('Project deleted successfully.');

        return redirect()->route('admin.projects.index');
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'distinct'],
        ])['ids'];

        $ids = array_map('intval', $ids);
        if (count($ids) !== Project::whereIn('id', $ids)->count() || count($ids) !== Project::count()) {
            return response()->json(['message' => 'The project order is incomplete or invalid.'], 422);
        }

        DB::transaction(function () use ($ids): void {
            foreach ($ids as $index => $id) {
                Project::whereKey($id)->update(['sort_order' => $index + 1]);
            }
        });

        return response()->json(['ok' => true]);
    }

    /**
     * @return array{title: string, short_description: string, products: ?string, project_period: ?string, details: ?string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'short_description' => ['required', 'string', 'max:500'],
            'products' => ['nullable', 'string', 'max:255'],
            'project_period' => ['nullable', 'string', 'max:120'],
            'details' => ['nullable', 'string'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'project';
        $slug = $base;
        $suffix = 2;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
