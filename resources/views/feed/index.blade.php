@extends('layouts.app')

@section('title', 'Лента друзей — Первые ракетки WTA')

@section('content')
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-normal mb-1">Лента друзей</h1>
            <p class="text-muted mb-0">
                Комментарии ваших друзей в обратном хронологическом порядке.
            </p>
        </div>

        <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
            Найти друзей
        </a>
    </div>

    @if ($friends->isEmpty())
        <div class="alert alert-info">
            У вас пока нет друзей. Откройте раздел «Пользователи» и добавьте кого-нибудь в друзья.
        </div>
    @else
        <p class="text-muted">
            Друзей: <strong>{{ $friends->count() }}</strong>.
            Комментариев в ленте: <strong>{{ $comments->count() }}</strong>.
        </p>

        @forelse ($comments as $comment)
            <article class="card mb-3 border-warning">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div>
                            <a href="{{ route('users.show', $comment->user) }}" class="fw-semibold">
                                {{ $comment->user->name }}
                            </a>
                            <span class="text-muted">оставил(а) комментарий к</span>
                            <a href="{{ route('players.show', $comment->player) }}">
                                {{ $comment->player->name }}
                            </a>
                        </div>

                        <span class="text-muted small">
                            {{ $comment->created_at->format('d.m.Y H:i') }}
                        </span>
                    </div>

                    <p class="mb-0">{!! nl2br(e($comment->body)) !!}</p>
                </div>
            </article>
        @empty
            <div class="alert alert-info">
                Ваши друзья пока не оставляли комментариев.
            </div>
        @endforelse
    @endif
</main>
@endsection
