<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));

        $orders = Order::with('restaurant:id,name', 'customer:id,name')->withCount('items')
            ->when(in_array($status, array_keys(Order::LABELS), true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('number', 'like', "%{$q}%")
                ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%"))
                ->orWhereHas('restaurant', fn ($r) => $r->where('name', 'like', "%{$q}%"))))
            ->latest('placed_at')->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'q'));
    }
}
