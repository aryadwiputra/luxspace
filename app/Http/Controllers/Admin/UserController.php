<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('pages.dashboard.user.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('pages.dashboard.user.edit', ['item' => $user]);
    }

    public function update(UserRequest $request, User $user)
    {
        $user->update($request->validated());

        return redirect()->route('dashboard.user.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('dashboard.user.index')->with('success', 'User deleted.');
    }
}
