@extends('layouts.app')

@section('title', 'Теннисистки пользователя ' . $user->name)

@section('content')
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-normal mb-1">Теннисистки пользователя {{ $user->name }}</h1>
            <p class="text-muted mb-0">
                &#64;{{ $user->username }}
                @if ($user->isAdmin())
                    <span class="badge text-bg-danger">админ</span>
                @endif
                @if ($isFriend)
                    <span class="badge text-bg-warning">друг</span>
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (! $user->is(auth()->user()))
                @if ($isFriend)
                    <form action="{{ route('friends.destroy', $user) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger">
                            Удалить из друзей
                        </button>
                    </form>
                @else
                    <form action="{{ route('friends.store', $user) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-success">
                            Добавить в друзья
                        </button>
                    </form>
                @endif
            @endif

            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                Все пользователи
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($players as $player)
            <div class="col">
                <div class="card h-100">
                    <div class="card-img-holder">
                        <span class="player-badge">Теннисистка</span>
                        <img
                            src="{{ asset('storage/players/' . basename($player->image)) }}"
                            class="img-fluid"
                            alt="{{ $player->name }}"
                            title="{{ $player->name }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="card-body">
                        <h2 class="h5 card-title">{{ $player->name }}</h2>

                        <div class="card-text-muted">
                            <p class="mb-1"><strong>Страна:</strong> {{ $player->country }}</p>
                            <p class="mb-1"><strong>Дата рождения:</strong> {{ $player->birth_date->format('d.m.Y') }}</p>
                            <p class="mb-1"><strong>Начало титула:</strong> {{ $player->title_start->format('d.m.Y') }}</p>
                            <p class="mb-0">
                                <strong>Окончание титула:</strong>
                                {{ $player->title_end?->format('d.m.Y') ?? 'Не указано' }}
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="{{ route('players.show', $player) }}" class="btn btn-primary">
                                Подробнее
                            </a>

                            @can('update-player', $player)
                                <a href="{{ route('players.edit', $player) }}" class="btn btn-outline-primary">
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
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    У этого пользователя пока нет добавленных теннисисток.
                </div>
            </div>
        @endforelse
    </div>

    @if ($comments->isNotEmpty())
        <section class="mt-5">
            <h2 class="h4 mb-3">Последние комментарии пользователя</h2>

            @foreach ($comments as $comment)
                <article class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                            <a href="{{ route('players.show', $comment->player) }}" class="fw-semibold">
                                {{ $comment->player->name }}
                            </a>
                            <span class="text-muted small">
                                {{ $comment->created_at->format('d.m.Y H:i') }}
                            </span>
                        </div>

                        <p class="mb-0">{!! nl2br(e($comment->body)) !!}</p>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</main>
@endsection
