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
        $anna = User::query()->where('email', 'anna@example.com')->first();
        $olga = User::query()->where('email', 'olga@example.com')->first();

        if (! $admin || ! $user) {
            return;
        }

        // Дружба создаётся сразу в обе стороны.
        $admin->befriend($user);

        if ($anna) {
            $admin->befriend($anna);
            $user->befriend($anna);
        }

        if ($olga) {
            $admin->befriend($olga);

            if ($anna) {
                $anna->befriend($olga);
            }
        }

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

        if ($serena && $anna) {
            Comment::query()->firstOrCreate(
                [
                    'player_id' => $serena->id,
                    'user_id' => $anna->id,
                    'body' => 'Серена — пример для целого поколения. Её воля к победе впечатляет.',
                ]
            );
        }

        $sobolenko = Player::query()->where('name', 'Арина Соболенко')->first();

        if ($sobolenko && $olga) {
            Comment::query()->firstOrCreate(
                [
                    'player_id' => $sobolenko->id,
                    'user_id' => $olga->id,
                    'body' => 'Отличная подача и характер! С интересом слежу за её матчами.',
                ]
            );
        }

        $swiatek = Player::query()->where('name', 'Ига Свёнтек')->first();

        if ($swiatek && $olga) {
            Comment::query()->firstOrCreate(
                [
                    'player_id' => $swiatek->id,
                    'user_id' => $olga->id,
                    'body' => 'Ига здорово двигается по корту. Достойная первая ракетка мира.',
                ]
            );
        }
    }
}
