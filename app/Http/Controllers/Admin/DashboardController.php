<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $revenue = Order::where('status', '!=', Order::CANCELLED);

        $stats = [
            'orders' => Order::count(),
            'income' => (clone $revenue)->sum('total'),
            'users' => User::count(),
            'restaurants' => Restaurant::count(),
            'orders_today' => Order::where('placed_at', '>=', now()->startOfDay())->count(),
            'income_today' => (clone $revenue)->where('placed_at', '>=', now()->startOfDay())->sum('total'),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'active_orders' => Order::whereNotIn('status', [Order::DELIVERED, Order::CANCELLED])->count(),
        ];

        $daily = (clone $revenue)->where('placed_at', '>=', now()->subDays(13)->startOfDay())
            ->select(DB::raw('DATE(placed_at) as d'), DB::raw('SUM(total) as revenue'), DB::raw('COUNT(*) as orders'))
            ->groupBy('d')->get()->keyBy('d');
        $chart = collect(range(13, 0))->map(function ($i) use ($daily) {
            $day = now()->subDays($i);
            $row = $daily->get($day->toDateString());

            return ['label' => $day->format('j M'), 'value' => (float) ($row->revenue ?? 0), 'orders' => (int) ($row->orders ?? 0)];
        });

        $statusCounts = Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');

        $topRestaurants = Restaurant::query()
            ->select('restaurants.*')
            ->selectSub(
                Order::selectRaw('COALESCE(SUM(total),0)')->whereColumn('restaurant_id', 'restaurants.id')->where('status', '!=', Order::CANCELLED),
                'revenue'
            )
            ->withCount('orders')
            ->orderByDesc('revenue')->limit(5)->get();

        $recent = Order::with('restaurant:id,name', 'customer:id,name')->latest('placed_at')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'chart', 'statusCounts', 'topRestaurants', 'recent'));
    }
}
