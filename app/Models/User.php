<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (blank($user->username)) {
                $user->username = static::makeUniqueUsername(
                    Str::before((string) $user->email, '@') ?: $user->name
                );
            }
        });
    }

    public static function makeUniqueUsername(string $source): string
    {
        $base = Str::slug($source, '_') ?: 'user';
        $username = $base;
        $suffix = 1;

        while (static::query()->where('username', $username)->exists()) {
            $username = $base.'_'.$suffix++;
        }

        return $username;
    }

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Теннисистки, созданные пользователем.
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * Комментарии, написанные пользователем.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Друзья пользователя (симметричная связь M-N).
     */
    public function friends(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
            ->withTimestamps();
    }

    public function isFriendWith(User $user): bool
    {
        return ! $this->is($user)
            && $this->friends()->whereKey($user->getKey())->exists();
    }

    /**
     * Добавляет друга и автоматически создаёт обратную (взаимную) связь.
     */
    public function befriend(User $user): void
    {
        if ($this->is($user)) {
            return;
        }

        DB::transaction(function () use ($user) {
            $this->friends()->syncWithoutDetaching([$user->getKey()]);
            $user->friends()->syncWithoutDetaching([$this->getKey()]);
        });
    }

    /**
     * Удаляет друга вместе с обратной связью.
     */
    public function unfriend(User $user): void
    {
        DB::transaction(function () use ($user) {
            $this->friends()->detach($user->getKey());
            $user->friends()->detach($this->getKey());
        });
    }
}
