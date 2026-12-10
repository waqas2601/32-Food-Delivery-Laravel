<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = $request->query('role');

        $users = User::withCount('orders')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when(in_array($role, [User::ROLE_CUSTOMER, User::ROLE_OWNER, User::ROLE_ADMIN], true), fn ($query) => $query->where('role', $role))
            ->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', "You can't change your own role.");
        }
        $data = $request->validate(['role' => ['required', Rule::in([User::ROLE_CUSTOMER, User::ROLE_OWNER, User::ROLE_ADMIN])]]);
        $user->role = $data['role'];
        $user->save();

        return back()->with('success', "{$user->name} is now a {$user->role}.");
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', "You can't deactivate your own account.");
        }
        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', "{$user->name} was ".($user->is_active ? 'reactivated.' : 'deactivated.'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', "You can't delete your own account here.");
        }
        $user->delete();

        return back()->with('success', "{$user->name} was deleted.");
    }
}
