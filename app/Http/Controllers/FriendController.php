<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Нельзя добавить в друзья самого себя.');
        }

        $request->user()->befriend($user);

        return back()->with('success', "Вы теперь друзья с {$user->name}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->user()->unfriend($user);

        return back()->with('success', "Пользователь {$user->name} удалён из друзей.");
    }
}
