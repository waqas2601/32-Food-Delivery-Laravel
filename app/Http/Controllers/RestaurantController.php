<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'cuisine' => ['nullable', 'string', 'max:60'],
            'sort' => ['nullable', 'in:rating,fastest,fee'],
        ]);

        $restaurants = Restaurant::active()
            ->withAvg('reviews', 'rating')->withCount('reviews')
            ->when($filters['q'] ?? null, function ($query, $q) {
                $query->where(fn ($w) => $w
                    ->where('name', 'like', "%{$q}%")
                    ->orWhere('cuisine', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%"));
            })
            ->when($filters['cuisine'] ?? null, fn ($query, $c) => $query->where('cuisine', $c))
            ->when(
                $filters['sort'] ?? 'rating',
                fn ($query, $sort) => match ($sort) {
                    'fastest' => $query->orderBy('delivery_time'),
                    'fee' => $query->orderBy('delivery_fee'),
                    default => $query->orderByDesc('reviews_avg_rating'),
                }
            )
            ->orderBy('name')
            ->paginate(12)->withQueryString();

        $cuisines = Restaurant::active()->select('cuisine')->distinct()->orderBy('cuisine')->pluck('cuisine');

        return view('restaurants.index', compact('restaurants', 'cuisines', 'filters'));
    }

    public function show(Restaurant $restaurant, Cart $cart): View
    {
        abort_unless($restaurant->is_active, 404);

        $restaurant->loadAvg('reviews', 'rating')->loadCount('reviews');
        $categories = $restaurant->categories()->with('menuItems')->get()->filter(fn ($c) => $c->menuItems->isNotEmpty());
        $reviews = $restaurant->reviews()->with('author:id,name')->latest()->limit(6)->get();

        // Count of each star rating for the little distribution chart
        $distribution = $restaurant->reviews()->selectRaw('rating, count(*) as c')->groupBy('rating')->pluck('c', 'rating');

        return view('restaurants.show', [
            'restaurant' => $restaurant,
            'categories' => $categories,
            'reviews' => $reviews,
            'distribution' => $distribution,
            'cart' => $cart,
        ]);
    }
}
