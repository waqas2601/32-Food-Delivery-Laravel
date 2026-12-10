<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $ids = $request->user()->restaurants()->pluck('id');

        $orders = Order::whereIn('restaurant_id', $ids)
            ->when($status === 'active', fn ($q) => $q->whereNotIn('status', [Order::DELIVERED, Order::CANCELLED]))
            ->when(in_array($status, array_keys(Order::LABELS), true), fn ($q) => $q->where('status', $status))
            ->with('restaurant:id,name', 'customer:id,name')->withCount('items')
            ->latest('placed_at')->paginate(15)->withQueryString();

        return view('owner.orders.index', compact('orders', 'status'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('updateStatus', $order);

        $new = $request->validated('status');

        if ($new === Order::CANCELLED) {
            Gate::authorize('cancel', $order);
        } elseif ($new !== $order->nextStatus()) {
            return back()->with('error', "Order {$order->number} can't move from {$order->statusLabel()} to ".(Order::LABELS[$new]).'.');
        }

        $order->transitionTo($new);

        return back()->with('success', "Order {$order->number} is now: {$order->statusLabel()}.");
    }
}
