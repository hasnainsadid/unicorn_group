<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        $careers = Career::orderBy('sort_order')->orderByDesc('id')->get();

        return view('backend.pages.careers.index', compact('careers'));
    }

    public function create(): View
    {
        return view('backend.pages.careers.form', ['career' => new Career]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['sort_order'] = (Career::max('sort_order') ?? 0) + 1;

        $career = Career::create($data);

        notify()->success('Career opportunity created successfully.');

        return redirect()->route('admin.careers.edit', $career);
    }

    public function edit(Career $career): View
    {
        return view('backend.pages.careers.form', compact('career'));
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $career->update($this->validated($request));

        notify()->success('Career opportunity updated successfully.');

        return redirect()->route('admin.careers.edit', $career);
    }

    public function destroy(Career $career): RedirectResponse
    {
        $career->delete();

        notify()->success('Career opportunity deleted successfully.');

        return redirect()->route('admin.careers.index');
    }

    /**
     * @return array{title: string, employment_type?: ?string, location?: ?string, deadline?: ?string, summary: string, responsibilities?: ?string, requirements?: ?string, is_active: bool}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'employment_type' => ['nullable', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:120'],
            'deadline' => ['nullable', 'date'],
            'summary' => ['required', 'string', 'max:500'],
            'responsibilities' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'career';
        $slug = $base;
        $suffix = 2;

        while (Career::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
