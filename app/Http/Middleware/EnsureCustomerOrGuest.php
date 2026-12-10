<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** The cart is for shoppers only: guests and customers. Owners/admins are redirected home. */
class EnsureCustomerOrGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isCustomer()) {
            return redirect()->route('dashboard')->with('error', 'Ordering is only available for customer accounts.');
        }

        return $next($request);
    }
}
