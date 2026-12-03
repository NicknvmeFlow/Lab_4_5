<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Player $player): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Введите текст комментария.',
            'body.max' => 'Комментарий не должен превышать 2000 символов.',
        ]);

        $player->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('players.show', $player)
            ->with('success', 'Комментарий добавлен.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless(
            $comment->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        $player = $comment->player;
        $comment->delete();

        return redirect()
            ->route('players.show', $player)
            ->with('success', 'Комментарий удалён.');
    }
}
