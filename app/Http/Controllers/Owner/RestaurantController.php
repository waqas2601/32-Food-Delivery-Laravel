<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\RestaurantRequest;
use App\Models\Restaurant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $restaurants = $request->user()->restaurants()->withCount(['menuItems', 'orders'])->orderBy('name')->get();

        return view('owner.restaurants.index', compact('restaurants'));
    }

    public function create(): View
    {
        return view('owner.restaurants.form', ['restaurant' => new Restaurant(['delivery_time' => 30, 'opens_at' => '09:00', 'closes_at' => '22:00', 'delivery_fee' => 2.5, 'min_order' => 10])]);
    }

    public function store(RestaurantRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('restaurants', 'public');
        }

        $restaurant = $request->user()->restaurants()->create($data);

        return redirect()->route('owner.menu.index', $restaurant)->with('success', 'Restaurant created. Now add your menu!');
    }

    public function edit(Restaurant $restaurant): View
    {
        Gate::authorize('manage', $restaurant);

        return view('owner.restaurants.form', compact('restaurant'));
    }

    public function update(RestaurantRequest $request, Restaurant $restaurant): RedirectResponse
    {
        Gate::authorize('manage', $restaurant);

        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $this->deleteUploaded($restaurant->image);
            $data['image'] = $request->file('image')->store('restaurants', 'public');
        }
        $restaurant->update($data);

        return redirect()->route('owner.restaurants.index')->with('success', 'Restaurant updated.');
    }

    private function deleteUploaded(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
