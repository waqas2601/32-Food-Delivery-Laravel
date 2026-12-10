<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\MenuItem;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Cart $cart): View
    {
        $restaurant = $cart->restaurant();

        return view('cart.index', [
            'cart' => $cart,
            'lines' => $cart->lines(),
            'restaurant' => $restaurant,
            'subtotal' => $cart->subtotal(),
        ]);
    }

    public function store(AddToCartRequest $request, Cart $cart): RedirectResponse
    {
        $item = MenuItem::with('restaurant')->findOrFail($request->integer('menu_item_id'));
        $back = url()->previous().'#item-'.$item->id;

        if (! $item->restaurant->is_active || ! $item->is_available) {
            return redirect($back)->with('error', "Sorry, {$item->name} is currently unavailable.");
        }

        if ($cart->conflictsWith($item)) {
            if (! $request->boolean('replace')) {
                // Ask the customer before throwing away their current cart.
                return redirect($back)->with('cart_conflict', [
                    'menu_item_id' => $item->id,
                    'quantity' => $request->integer('quantity', 1),
                    'name' => $item->name,
                    'current' => $cart->restaurant()?->name,
                    'new' => $item->restaurant->name,
                ]);
            }
            $cart->clear();
        }

        $cart->add($item, $request->integer('quantity', 1));

        return redirect($back)->with('success', "{$item->name} added to your cart.");
    }

    public function update(UpdateCartItemRequest $request, MenuItem $menuItem, Cart $cart): RedirectResponse
    {
        $cart->setQuantity($menuItem, $request->integer('quantity'));

        return redirect()->route('cart.index');
    }

    public function destroy(MenuItem $menuItem, Cart $cart): RedirectResponse
    {
        $cart->remove($menuItem);

        return redirect()->route('cart.index')->with('success', "{$menuItem->name} removed from your cart.");
    }

    public function clear(Cart $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('success', 'Your cart has been cleared.');
    }
}
