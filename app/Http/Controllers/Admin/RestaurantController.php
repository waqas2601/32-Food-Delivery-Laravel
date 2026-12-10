<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $restaurants = Restaurant::with('owner:id,name,email')
            ->withCount(['orders', 'menuItems'])->withAvg('reviews', 'rating')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('cuisine', 'like', "%{$q}%")))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.restaurants.index', compact('restaurants', 'q'));
    }

    public function toggle(Restaurant $restaurant): RedirectResponse
    {
        $restaurant->is_active = ! $restaurant->is_active;
        $restaurant->save();

        return back()->with('success', "{$restaurant->name} is now ".($restaurant->is_active ? 'active' : 'hidden from customers').'.');
    }

    public function destroy(Restaurant $restaurant): RedirectResponse
    {
        $restaurant->delete();

        return back()->with('success', "{$restaurant->name} and its menu and orders were deleted.");
    }
}
