<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount('orders')->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['addresses', 'orders' => function ($query) {
            $query->latest();
        }]);

        return view('admin.users.show', compact('user'));
    }
}
