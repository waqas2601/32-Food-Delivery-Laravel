<?php

namespace App\Policies;

use App\Models\Restaurant;
use App\Models\User;

class RestaurantPolicy
{
    /** Owners manage only their own restaurants. */
    public function manage(User $user, Restaurant $restaurant): bool
    {
        return $user->isOwner() && $restaurant->user_id === $user->id;
    }
}
