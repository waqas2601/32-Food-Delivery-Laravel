<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Restaurant::active()
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->orderByDesc('reviews_avg_rating')->limit(6)->get();

        $cuisines = Restaurant::active()->select('cuisine')->distinct()->orderBy('cuisine')->pluck('cuisine');

        return view('home', compact('featured', 'cuisines'));
    }
}
