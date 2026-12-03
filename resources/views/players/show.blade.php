@extends('layouts.app')

@section('title', $player->name . ' — Первые ракетки WTA')

@section('content')
<main class="container py-4">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('players.index') }}" class="btn btn-outline-primary">
            Мои теннисистки
        </a>

        @if ($player->user)
            <a href="{{ route('users.show', $player->user) }}" class="btn btn-outline-secondary">
                Список пользователя {{ $player->user->name }}
            </a>
        @endif
    </div>

    <div class="card">
        <div class="row g-0">
            <div class="col-md-5">
                <img
                    src="{{ asset('storage/players/' . basename($player->image)) }}"
                    class="img-fluid rounded-start w-100 h-100 object-fit-cover"
                    alt="{{ $player->name }}"
                >
            </div>

            <div class="col-md-7">
                <div class="card-body">
                    <h1 class="card-title h3 mb-2">{{ $player->name }}</h1>

                    <p class="text-muted mb-4">
                        Автор записи:
                        @if ($player->user)
                            <a href="{{ route('users.show', $player->user) }}">{{ $player->user->name }}</a>
                        @else
                            <span>неизвестен</span>
                        @endif
                    </p>

                    <p><strong>Страна:</strong> {{ $player->country }}</p>
                    <p><strong>Дата рождения:</strong> {{ $player->birth_date->format('d.m.Y') }}</p>
                    <p><strong>Начало титула:</strong> {{ $player->title_start->format('d.m.Y') }}</p>
                    <p>
                        <strong>Окончание титула:</strong>
                        {{ $player->title_end?->format('d.m.Y') ?? 'Не указано' }}
                    </p>

                    <hr>

                    <h2 class="h5">Биография</h2>
                    <p>{!! nl2br(e($player->biography)) !!}</p>

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @can('update-player', $player)
                            <a href="{{ route('players.edit', $player) }}" class="btn btn-primary">
                                Редактировать
                            </a>
                        @endcan

                        @can('delete-player', $player)
                            <form
                                action="{{ route('players.destroy', $player) }}"
                                method="POST"
                                class="js-delete-form"
                                data-player-name="{{ $player->name }}"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger">
                                    Удалить
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="mt-5">
        <h2 class="h3 mb-3">
            Комментарии
            <span class="badge text-bg-secondary">{{ $player->comments->count() }}</span>
        </h2>

        @forelse ($player->comments as $comment)
            @php
                $isFriendComment = in_array($comment->user_id, $friendIds, true)
                    && $comment->user_id !== auth()->id();
            @endphp

            <article class="card mb-3 {{ $isFriendComment ? 'border-warning bg-warning-subtle' : '' }}">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div>
                            <a href="{{ route('users.show', $comment->user) }}" class="fw-semibold">
                                {{ $comment->user->name }}
                            </a>

                            @if ($isFriendComment)
                                <span class="badge text-bg-warning">ваш друг</span>
                            @endif
                        </div>

                        <div class="text-muted small">
                            {{ $comment->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>

                    <p class="mb-0">{!! nl2br(e($comment->body)) !!}</p>

                    @if ($comment->user_id === auth()->id() || auth()->user()->isAdmin())
                        <form
                            action="{{ route('comments.destroy', $comment) }}"
                            method="POST"
                            class="mt-3"
                            onsubmit="return confirm('Удалить комментарий?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                Удалить комментарий
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="alert alert-info">
                Комментариев пока нет. Оставьте первый!
            </div>
        @endforelse

        <div class="card mt-4">
            <div class="card-body">
                <h3 class="h5 mb-3">Добавить комментарий</h3>

                <form action="{{ route('comments.store', $player) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="body" class="form-label">Комментарий</label>
                        <textarea
                            id="body"
                            name="body"
                            rows="3"
                            maxlength="2000"
                            class="form-control @error('body') is-invalid @enderror"
                            required
                        >{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Отправить
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection
