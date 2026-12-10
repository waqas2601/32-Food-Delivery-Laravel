<?php

namespace App\Policies;

use App\Models\MenuItem;
use App\Models\User;

class MenuItemPolicy
{
    public function manage(User $user, MenuItem $item): bool
    {
        return $user->isOwner() && $item->restaurant->user_id === $user->id;
    }
}
