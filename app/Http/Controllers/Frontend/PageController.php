<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Client;
use App\Models\Management;
use App\Models\Project;
use App\Models\Slider;

class PageController extends Controller
{
    public function home()
    {
        $sliders = Slider::active()->get();
        $clients = Client::ordered()->get();
        $projects = Project::has('images')->with('coverImage')->ordered()->limit(8)->get();
        $achievements = Achievement::ordered()->get();

        return view('frontend.pages.home.index', compact('sliders', 'clients', 'projects', 'achievements'));
    }

    public function about()
    {
        return view('frontend.pages.about.index');
    }

    public function management()
    {
        $managements = Management::ordered()->get();

        return view('frontend.pages.management.index', compact('managements'));
    }

    public function contact()
    {
        return view('frontend.pages.contact.index');
    }
}
