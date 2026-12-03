<?php

namespace App\Providers;

use App\Models\Player;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Автор может редактировать свои записи, администратор — любые.
        Gate::define('update-player', function (User $user, Player $player): bool {
            return $user->isAdmin() || $player->user_id === $user->id;
        });

        // Автор может удалять свои записи, администратор — любые.
        Gate::define('delete-player', function (User $user, Player $player): bool {
            return $user->isAdmin() || $player->user_id === $user->id;
        });

        // Работа с корзиной доступна только администратору.
        Gate::define('restore-player', fn (User $user) => $user->isAdmin());
        Gate::define('force-delete-player', fn (User $user) => $user->isAdmin());
        Gate::define('view-trashed-players', fn (User $user) => $user->isAdmin());
    }
}
