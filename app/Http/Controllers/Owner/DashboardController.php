<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $owner = $request->user();
        $restaurants = $owner->restaurants()->withAvg('reviews', 'rating')->withCount('reviews')->get();
        $ids = $restaurants->pluck('id');

        $todayStart = now()->startOfDay();
        $base = Order::whereIn('restaurant_id', $ids);

        $todayOrders = (clone $base)->where('placed_at', '>=', $todayStart)
            ->with('restaurant:id,name', 'customer:id,name')->withCount('items')
            ->latest('placed_at')->get();

        $stats = [
            'orders_today' => $todayOrders->count(),
            'income_today' => $todayOrders->where('status', '!=', Order::CANCELLED)->sum('total'),
            'active' => (clone $base)->whereNotIn('status', [Order::DELIVERED, Order::CANCELLED])->count(),
            'income_month' => (clone $base)->where('status', '!=', Order::CANCELLED)->where('placed_at', '>=', now()->subDays(30))->sum('total'),
        ];

        // Last 7 days of revenue for the bar chart
        $daily = (clone $base)->where('status', '!=', Order::CANCELLED)
            ->where('placed_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(placed_at) as d'), DB::raw('SUM(total) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('d')->pluck('revenue', 'd');
        $chart = collect(range(6, 0))->map(fn ($i) => [
            'label' => now()->subDays($i)->format('D'),
            'value' => (float) ($daily[now()->subDays($i)->toDateString()] ?? 0),
        ]);

        return view('owner.dashboard', compact('restaurants', 'todayOrders', 'stats', 'chart'));
    }
}
