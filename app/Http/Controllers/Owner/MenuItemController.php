<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\MenuItemRequest;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Restaurant $restaurant): View
    {
        Gate::authorize('manage', $restaurant);

        $categories = $restaurant->categories()->with('menuItems')->get();

        return view('owner.menu.index', compact('restaurant', 'categories'));
    }

    public function create(Restaurant $restaurant): View
    {
        Gate::authorize('manage', $restaurant);

        return view('owner.menu.form', [
            'restaurant' => $restaurant,
            'item' => new MenuItem(['is_available' => true]),
            'categoryNames' => $restaurant->categories()->pluck('name'),
        ]);
    }

    public function store(MenuItemRequest $request, Restaurant $restaurant): RedirectResponse
    {
        Gate::authorize('manage', $restaurant);

        $data = $request->safe()->except(['image', 'category', 'is_available']);
        $category = $restaurant->categories()->firstOrCreate(['name' => trim($request->input('category'))]);

        $item = new MenuItem($data);
        $item->restaurant_id = $restaurant->id;
        $item->category_id = $category->id;
        $item->is_available = $request->boolean('is_available');
        if ($request->hasFile('image')) {
            $item->image = $request->file('image')->store('menu', 'public');
        }
        $item->save();

        return redirect()->route('owner.menu.index', $restaurant)->with('success', "{$item->name} added to the menu.");
    }

    public function edit(MenuItem $menuItem): View
    {
        Gate::authorize('manage', $menuItem);
        $restaurant = $menuItem->restaurant;

        return view('owner.menu.form', [
            'restaurant' => $restaurant,
            'item' => $menuItem->load('category'),
            'categoryNames' => $restaurant->categories()->pluck('name'),
        ]);
    }

    public function update(MenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        Gate::authorize('manage', $menuItem);
        $restaurant = $menuItem->restaurant;

        $data = $request->safe()->except(['image', 'category', 'is_available']);
        $category = $restaurant->categories()->firstOrCreate(['name' => trim($request->input('category'))]);

        $menuItem->fill($data);
        $menuItem->category_id = $category->id;
        $menuItem->is_available = $request->boolean('is_available');
        if ($request->hasFile('image')) {
            $this->deleteUploaded($menuItem->image);
            $menuItem->image = $request->file('image')->store('menu', 'public');
        }
        $menuItem->save();

        return redirect()->route('owner.menu.index', $restaurant)->with('success', "{$menuItem->name} updated.");
    }

    public function toggle(MenuItem $menuItem): RedirectResponse
    {
        Gate::authorize('manage', $menuItem);
        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        return redirect()->to(url()->previous().'#item-'.$menuItem->id)
            ->with('success', $menuItem->name.' is now '.($menuItem->is_available ? 'available' : 'sold out').'.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        Gate::authorize('manage', $menuItem);
        $restaurant = $menuItem->restaurant;
        $this->deleteUploaded($menuItem->image);
        $menuItem->delete();

        return redirect()->route('owner.menu.index', $restaurant)->with('success', "{$menuItem->name} deleted.");
    }

    private function deleteUploaded(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
