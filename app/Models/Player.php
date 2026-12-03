<?php

namespace App\Models;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class Player extends Model
{
    use SoftDeletes;

    /**
     * Страны, доступные для выбора в форме.
     */
    public const COUNTRIES = [
        'Австралия',
        'Беларусь',
        'Германия',
        'Испания',
        'Италия',
        'Казахстан',
        'Польша',
        'Россия',
        'США',
        'Франция',
        'Чехия',
        'Швейцария',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'country',
        'birth_date',
        'title_start',
        'title_end',
        'biography',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'title_start' => 'date',
            'title_end' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Автор (владелец) объекта. Администратор может изменять любой объект.
        static::updating(function (Player $player) {
            if (auth()->check() && Gate::forUser(auth()->user())->denies('update-player', $player)) {
                throw new AuthorizationException('Вы не можете редактировать чужую запись.');
            }
        });

        static::deleting(function (Player $player) {
            if (auth()->check() && Gate::forUser(auth()->user())->denies('delete-player', $player)) {
                throw new AuthorizationException('Вы не можете удалять чужую запись.');
            }
        });

        // Восстановление и окончательное удаление — только для администратора.
        static::restoring(function (Player $player) {
            if (auth()->check() && Gate::forUser(auth()->user())->denies('restore-player', $player)) {
                throw new AuthorizationException('Восстанавливать записи может только администратор.');
            }
        });

        static::forceDeleting(function (Player $player) {
            if (auth()->check() && Gate::forUser(auth()->user())->denies('force-delete-player', $player)) {
                throw new AuthorizationException('Удалять записи окончательно может только администратор.');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    protected function birthDate(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value
                ? Carbon::parse($value)->toDateString()
                : null
        );
    }

    protected function titleStart(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value
                ? Carbon::parse($value)->toDateString()
                : null
        );
    }

    protected function titleEnd(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value
                ? Carbon::parse($value)->toDateString()
                : null
        );
    }
}
