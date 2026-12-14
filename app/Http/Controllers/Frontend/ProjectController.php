<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::has('images')->with('coverImage')->ordered()->get();

        return view('frontend.pages.project.index', compact('projects'));
    }

    public function show(Project $project): View
    {
        $project->load('images');

        abort_if($project->images->isEmpty(), 404);

        return view('frontend.pages.project.show', compact('project'));
    }
}
