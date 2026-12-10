<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Builds a believable "app that's been running for a month".
 *
 * Safe to re-run: every row it creates hangs off a user flagged `is_demo`, and the first
 * thing it does is delete those users (restaurants, menus, orders, reviews cascade).
 * Real (non-demo) accounts and data are never touched.
 */
class DemoSeeder extends Seeder
{
    private const PASSWORD = 'password';

    private const TOTAL_ORDERS = 150;

    private array $usedNumbers = [];

    public function run(): void
    {
        fake()->seed(20260101);
        mt_srand(20260101);

        DB::transaction(function () {
            User::where('is_demo', true)->delete();

            $hash = Hash::make(self::PASSWORD);
            $admin = $this->makeUser('Admin User', 'admin@fooddelivery.test', User::ROLE_ADMIN, $hash);
            $owners = collect(DemoCatalog::owners())->map(
                fn ($o) => $this->makeUser($o['name'], $o['email'], User::ROLE_OWNER, $hash, $o['phone'])
            );
            $customers = $this->makeCustomers($hash);
            $restaurants = $this->makeRestaurants($owners);

            $this->makeOrders($customers, $restaurants);
        });

        $this->command?->info('Demo data ready: '.User::where('is_demo', true)->count().' users, '
            .Restaurant::count().' restaurants, '.Order::count().' orders, '.Review::count().' reviews.');
    }

    private function makeUser(string $name, string $email, string $role, string $hash, ?string $phone = null, ?string $address = null): User
    {
        $user = new User(['name' => $name, 'email' => $email, 'password' => $hash, 'phone' => $phone, 'address' => $address]);
        $user->role = $role;
        $user->is_demo = true;
        $user->email_verified_at = now();
        $user->created_at = now()->subDays(rand(35, 60));
        $user->save();

        return $user;
    }

    private function makeCustomers(string $hash)
    {
        $names = [
            'Sarah Johnson', 'Liam Carter', 'Emma Wilson', 'Noah Bennett', 'Olivia Martinez', 'Ethan Brooks', 'Ava Thompson',
            'Lucas Murphy', 'Mia Anderson', 'Mason Clarke', 'Sophia Hughes', 'Oliver Reed', 'Isabella Cruz', 'James Patel', 'Amelia Foster',
        ];
        $streets = ['Maple Ave', 'Oak Street', 'Pine Road', 'Cedar Lane', 'Elm Court', 'Birch Boulevard', 'Willow Way', 'Lakeview Drive'];
        $areas = ['Downtown', 'Midtown', 'Uptown', 'Riverside', 'Old Town', 'East Market'];

        return collect($names)->map(function ($name, $i) use ($hash, $streets, $areas) {
            $email = $i === 0 ? 'customer@fooddelivery.test' : Str::slug($name, '.').'@example.com';
            $address = rand(10, 480).' '.$streets[array_rand($streets)].', Apt '.rand(1, 40).', '.$areas[array_rand($areas)];
            $phone = '+1 555 '.rand(2000, 9999);

            return $this->makeUser($name, $email, User::ROLE_CUSTOMER, $hash, $phone, $address);
        });
    }

    private function makeRestaurants($owners)
    {
        return collect(DemoCatalog::restaurants())->map(function ($def) use ($owners) {
            $restaurant = new Restaurant([
                'name' => $def['name'], 'cuisine' => $def['cuisine'], 'description' => $def['description'],
                'address' => $def['address'], 'phone' => $def['phone'],
                'delivery_fee' => $def['fee'], 'min_order' => $def['min'], 'delivery_time' => $def['time'],
                'opens_at' => $def['hours'][0], 'closes_at' => $def['hours'][1],
                'image' => 'images/restaurants/'.$def['slug'].'.svg',
            ]);
            $restaurant->slug = $def['slug'];
            $restaurant->user_id = $owners[$def['owner']]->id;
            $restaurant->is_active = true;
            $restaurant->created_at = now()->subDays(rand(30, 55));
            $restaurant->save();

            $categories = [];
            $soldOut = rand(2, count($def['menu']) - 1); // one item is sold out, like in real life
            foreach ($def['menu'] as $i => [$categoryName, $name, $description, $price]) {
                $categories[$categoryName] ??= $restaurant->categories()->create(['name' => $categoryName, 'sort_order' => count($categories)]);
                $item = new \App\Models\MenuItem([
                    'name' => $name, 'description' => $description, 'price' => $price,
                    'image' => 'images/menu/'.$def['slug'].'-'.Str::slug($name).'.svg',
                ]);
                $item->restaurant_id = $restaurant->id;
                $item->category_id = $categories[$categoryName]->id;
                $item->is_available = $i !== $soldOut;
                $item->save();
            }

            return $restaurant->load('menuItems');
        });
    }

    private function makeOrders($customers, $restaurants): void
    {
        $now = now();
        $startOfDay = $now->copy()->startOfDay();
        $minutesToday = max(2, (int) $startOfDay->diffInMinutes($now));
        $demoCustomer = $customers->first();

        for ($n = 0; $n < self::TOTAL_ORDERS; $n++) {
            // The first few orders are "live" ones so owner dashboards have something to act on.
            if ($n < 4) {
                // ages chosen so the timeline below lands on placed / placed / preparing / out_for_delivery
                $placedAt = $now->copy()->subMinutes(min([2, 1, 8, 21][$n], $minutesToday - 1));
            } elseif ($n < 16) {
                $placedAt = $now->copy()->subMinutes(rand(60, max(61, $minutesToday)));
                if ($placedAt->lt($startOfDay)) {
                    $placedAt = $startOfDay->copy()->addMinutes(rand(1, $minutesToday - 1));
                }
            } else {
                $placedAt = $this->randomPastMoment($now);
            }

            // Pick a restaurant that was actually open at that moment (popular ones more often).
            $restaurant = null;
            for ($try = 0; $try < 12 && ! $restaurant; $try++) {
                // live orders are spread over the three owners' restaurants
                $candidate = ($n < 4 && $try === 0)
                    ? $restaurants[[0, 3, 6, 1][$n]]
                    : $restaurants[$this->weightedIndex($restaurants->count())];
                if ($candidate->isOpenNow($placedAt)) {
                    $restaurant = $candidate;
                }
            }
            $restaurant ??= $restaurants->first();

            // The demo customer is a regular: a good share of the orders are theirs.
            $customer = ($n === 2 || $n === 5 || rand(1, 100) <= 9) ? $demoCustomer : $customers->random();

            $this->createOrder($customer, $restaurant, $placedAt, $now);
        }

        // Make sure the demo customer's very first order history isn't empty even if dice were unkind.
        if (Order::where('user_id', $demoCustomer->id)->count() < 6) {
            for ($i = 0; $i < 6; $i++) {
                $r = $restaurants[$i];
                $this->createOrder($demoCustomer, $r, $this->randomPastMoment($now, $r), $now);
            }
        }
    }

    private function randomPastMoment(Carbon $now, ?Restaurant $restaurant = null): Carbon
    {
        // Slightly busier as the app "grows": later days are more likely.
        $daysAgo = (int) floor(29 * (mt_rand() / mt_getrandmax()) ** 1.25) + 1;
        $hours = [11 => 2, 12 => 8, 13 => 9, 14 => 4, 15 => 1, 17 => 3, 18 => 8, 19 => 12, 20 => 12, 21 => 8, 22 => 3, 23 => 1];
        $hour = $this->weighted($hours);

        $at = $now->copy()->subDays($daysAgo)->setTime($hour, rand(0, 59), rand(0, 59));
        if ($restaurant && ! $restaurant->isOpenNow($at)) {
            $at->setTime(19, rand(0, 59));
        }

        return $at;
    }

    private function createOrder(User $customer, Restaurant $restaurant, Carbon $placedAt, Carbon $now): Order
    {
        // Pick 1–4 distinct items, mostly 1–2 of each
        $menu = $restaurant->menuItems->shuffle()->take(rand(1, 4));
        $lines = [];
        $subtotal = 0;
        foreach ($menu as $item) {
            $qty = $this->weighted([1 => 70, 2 => 22, 3 => 8]);
            $lineTotal = round((float) $item->price * $qty, 2);
            $subtotal += $lineTotal;
            $lines[] = ['menu_item_id' => $item->id, 'name' => $item->name, 'price' => $item->price, 'quantity' => $qty, 'line_total' => $lineTotal];
        }
        if ($subtotal < (float) $restaurant->min_order) {
            // top up to satisfy the minimum like a real customer would
            $extra = $restaurant->menuItems->first();
            $lines[] = ['menu_item_id' => $extra->id, 'name' => $extra->name, 'price' => $extra->price, 'quantity' => 1, 'line_total' => (float) $extra->price];
            $subtotal += (float) $extra->price;
        }

        // Status timeline
        $preparing = $placedAt->copy()->addMinutes(rand(3, 5));
        $out = $preparing->copy()->addMinutes(rand(10, 14));
        $delivered = $out->copy()->addMinutes(rand(12, 18));
        $ageIsHistoric = $placedAt->lt($now->copy()->subHours(2));
        $cancelled = rand(1, 100) <= ($ageIsHistoric ? 6 : 0);

        $status = Order::PLACED;
        $stamps = ['preparing_at' => null, 'out_for_delivery_at' => null, 'delivered_at' => null, 'cancelled_at' => null];
        if ($cancelled) {
            $status = Order::CANCELLED;
            $stamps['cancelled_at'] = $placedAt->copy()->addMinutes(rand(2, 9));
        } else {
            if ($preparing->lte($now)) { $status = Order::PREPARING; $stamps['preparing_at'] = $preparing; }
            if ($out->lte($now)) { $status = Order::OUT_FOR_DELIVERY; $stamps['out_for_delivery_at'] = $out; }
            if ($delivered->lte($now)) { $status = Order::DELIVERED; $stamps['delivered_at'] = $delivered; }
        }

        $order = new Order([
            'number' => $this->uniqueNumber(),
            'status' => $status,
            'subtotal' => round($subtotal, 2),
            'delivery_fee' => $restaurant->delivery_fee,
            'total' => round($subtotal + (float) $restaurant->delivery_fee, 2),
            'payment_method' => 'cod',
            'delivery_address' => $customer->address,
            'phone' => $customer->phone,
            'notes' => rand(1, 100) <= 22 ? fake()->randomElement([
                'Please ring the bell twice.', 'No onions please!', 'Extra napkins and sauce, thanks.', 'Leave at the door.',
                'Allergic to peanuts — please be careful.', 'Call when you arrive, the buzzer is broken.', 'Make it spicy 🌶️',
            ]) : null,
            'placed_at' => $placedAt,
            ...$stamps,
        ]);
        $order->user_id = $customer->id;
        $order->restaurant_id = $restaurant->id;
        $order->created_at = $placedAt;
        $order->updated_at = collect([$placedAt, $stamps['preparing_at'], $stamps['out_for_delivery_at'], $stamps['delivered_at'], $stamps['cancelled_at']])->filter()->max();
        $order->save();
        $order->items()->createMany($lines);

        if ($status === Order::DELIVERED && rand(1, 100) <= 62) {
            $this->createReview($order, $customer, $restaurant, $delivered, $now);
        }

        return $order;
    }

    private function createReview(Order $order, User $customer, Restaurant $restaurant, Carbon $deliveredAt, Carbon $now): void
    {
        $rating = $this->weighted([1 => 3, 2 => 5, 3 => 12, 4 => 35, 5 => 45]);
        $pool = [
            5 => ['Absolutely delicious, arrived hot and fast!', 'Best in town. Will order again.', 'Perfect portions and super fresh.', 'Rider was lovely, food was even better.', 'Five stars, no notes!', null],
            4 => ['Really good food, delivery was a bit slow.', 'Tasty! Would love slightly bigger portions.', 'Great flavour, will order again.', 'Solid choice for a weeknight dinner.', null],
            3 => ['Decent, but nothing special.', 'Food was okay, arrived lukewarm.', 'Average — fine for the price.', null],
            2 => ['Order was missing an item.', 'Took over an hour and the food was cold.', null],
            1 => ['Disappointing. Wrong order delivered.', 'Would not recommend.'],
        ];
        $review = new Review(['rating' => $rating, 'comment' => fake()->randomElement($pool[$rating])]);
        $review->order_id = $order->id;
        $review->user_id = $customer->id;
        $review->restaurant_id = $restaurant->id;
        $at = $deliveredAt->copy()->addMinutes(rand(25, 60 * 36));
        $review->created_at = $at->gt($now) ? $now->copy()->subMinute() : $at;
        $review->updated_at = $review->created_at;
        $review->save();
    }

    private function uniqueNumber(): string
    {
        do {
            $number = 'FD-'.rand(100000, 999999);
        } while (isset($this->usedNumbers[$number]));
        $this->usedNumbers[$number] = true;

        return $number;
    }

    /** Index in [0, $count) with a bias towards the first entries. */
    private function weightedIndex(int $count): int
    {
        return (int) floor($count * (mt_rand() / mt_getrandmax()) ** 1.4);
    }

    private function weighted(array $weights): int
    {
        $roll = mt_rand(1, array_sum($weights));
        foreach ($weights as $value => $weight) {
            if (($roll -= $weight) <= 0) {
                return $value;
            }
        }

        return array_key_first($weights);
    }
}
