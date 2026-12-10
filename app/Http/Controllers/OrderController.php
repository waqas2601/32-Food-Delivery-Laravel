<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use App\Services\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Customer's own order history. */
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with('restaurant:id,name,slug,image,cuisine')
            ->withCount('items')
            ->latest('placed_at')
            ->paginate(8);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items', 'restaurant', 'review', 'customer:id,name,phone']);

        return view('orders.show', compact('order'));
    }

    /** Polled by the tracking page to keep the status steps "live". */
    public function status(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);
        $order->loadMissing('restaurant');

        return response()->json([
            'status' => $order->status,
            'label' => $order->statusLabel(),
            'final' => $order->isFinal(),
            'times' => collect($order->stepTimes())->map(fn ($t) => $t?->format('g:i A')),
            'eta' => $order->estimatedArrival()?->format('g:i A'),
            'cancelled_at' => $order->cancelled_at?->format('g:i A'),
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);
        $order->transitionTo(Order::CANCELLED);

        return back()->with('success', "Order {$order->number} was cancelled.");
    }

    public function reorder(Order $order, Cart $cart): RedirectResponse
    {
        Gate::authorize('reorder', $order);
        $order->load('items.menuItem', 'restaurant');

        if (! $order->restaurant->is_active) {
            return back()->with('error', 'This restaurant is not taking orders right now.');
        }

        $cart->clear();
        $skipped = [];
        foreach ($order->items as $line) {
            $item = $line->menuItem;
            if ($item && $item->is_available) {
                $cart->add($item, $line->quantity);
            } else {
                $skipped[] = $line->name;
            }
        }

        if ($cart->isEmpty()) {
            return back()->with('error', 'None of the items from this order are available anymore.');
        }

        $redirect = redirect()->route('cart.index')->with('success', 'Items from your previous order are back in your cart.');

        return $skipped ? $redirect->with('error', 'No longer available and skipped: '.implode(', ', $skipped).'.') : $redirect;
    }

    public function review(StoreReviewRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('review', $order);

        $review = new \App\Models\Review($request->validated());
        $review->order_id = $order->id;
        $review->user_id = $request->user()->id;
        $review->restaurant_id = $order->restaurant_id;
        $review->save();

        return back()->with('success', 'Thanks for your review!');
    }
}
