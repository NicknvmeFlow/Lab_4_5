<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedController extends Controller
{
    /**
     * Лента комментариев друзей в обратном хронологическом порядке.
     */
    public function index(Request $request): View
    {
        $friends = $request->user()->friends()->orderBy('name')->get();
        $friendIds = $friends->pluck('id');

        $comments = Comment::query()
            ->whereIn('user_id', $friendIds)
            ->with(['user', 'player'])
            ->latest()
            ->get();

        return view('feed.index', compact('comments', 'friends'));
    }
}
