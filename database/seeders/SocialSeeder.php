<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Player;
use App\Models\User;
use Illuminate\Database\Seeder;

class SocialSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->first();
        $user = User::query()->where('email', 'user@example.com')->first();

        if (! $admin || ! $user) {
            return;
        }

        // Дружба создаётся сразу в обе стороны.
        $admin->befriend($user);

        $serena = Player::query()->where('name', 'Серена Уильямс')->first();
        $maria = Player::query()->where('name', 'Мария Шарапова')->first();

        if ($serena) {
            Comment::query()->firstOrCreate(
                [
                    'player_id' => $serena->id,
                    'user_id' => $user->id,
                    'body' => 'Величайшая теннисистка своего поколения. Её подача — легенда!',
                ]
            );
        }

        if ($maria) {
            Comment::query()->firstOrCreate(
                [
                    'player_id' => $maria->id,
                    'user_id' => $user->id,
                    'body' => 'Помню её победу на Уимблдоне в 17 лет. Незабываемо.',
                ]
            );
        }
    }
}
