<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** Customers see only their own orders; owners see orders of their restaurants; admins see all. */
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin()
            || $order->user_id === $user->id
            || $order->restaurant->user_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($order->user_id === $user->id) {
            return $order->isCancellableByCustomer();
        }

        return $this->manage($user, $order) && $order->isCancellableByOwner();
    }

    /** Update status = restaurant owner of that order's restaurant. */
    public function updateStatus(User $user, Order $order): bool
    {
        return $this->manage($user, $order) && ! $order->isFinal();
    }

    public function review(User $user, Order $order): bool
    {
        return $order->user_id === $user->id
            && $order->status === Order::DELIVERED
            && ! $order->review()->exists();
    }

    public function reorder(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }

    private function manage(User $user, Order $order): bool
    {
        return $user->isOwner() && $order->restaurant->user_id === $user->id;
    }
}
