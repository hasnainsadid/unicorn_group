<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        $careers = Career::open()->get();

        return view('frontend.pages.careers.index', compact('careers'));
    }

    public function show(Career $career): View
    {
        abort_unless(
            Career::open()->whereKey($career->getKey())->exists(),
            404
        );

        return view('frontend.pages.careers.show', compact('career'));
    }
}
