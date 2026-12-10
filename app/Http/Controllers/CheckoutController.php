<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceOrderRequest;
use App\Services\Cart;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Add something tasty first!');
        }

        return view('checkout.create', [
            'lines' => $cart->lines(),
            'restaurant' => $cart->restaurant(),
            'subtotal' => $cart->subtotal(),
        ]);
    }

    public function store(PlaceOrderRequest $request, Cart $cart, OrderService $orders): RedirectResponse
    {
        try {
            $order = $orders->place($request->user(), $cart, $request->validated());
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')->with('error', collect($e->errors())->flatten()->first())->withInput();
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order placed! The restaurant has been notified.');
    }
}
