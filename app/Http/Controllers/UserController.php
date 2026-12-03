<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Список зарегистрированных пользователей.
     */
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount(['players', 'friends'])
            ->orderBy('name')
            ->get();

        $friendIds = $request->user()
            ->friends()
            ->pluck('users.id')
            ->all();

        return view('users.index', compact('users', 'friendIds'));
    }

    /**
     * Список теннисисток выбранного пользователя.
     */
    public function show(Request $request, User $user): View
    {
        $players = $user->players()
            ->latest('id')
            ->get();

        $comments = $user->comments()
            ->with('player')
            ->latest()
            ->limit(10)
            ->get();

        $isFriend = $request->user()->isFriendWith($user);

        return view('users.show', compact('user', 'players', 'comments', 'isFriend'));
    }
}
