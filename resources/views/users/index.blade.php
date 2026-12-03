@extends('layouts.app')

@section('title', 'Пользователи — Первые ракетки WTA')

@section('content')
<main class="container py-4">
    <h1 class="h2 fw-normal mb-4">Пользователи и их теннисистки</h1>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($users as $user)
            <div class="col">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">
                            {{ $user->name }}
                            @if ($user->isAdmin())
                                <span class="badge text-bg-danger">админ</span>
                            @endif
                            @if ($user->is(auth()->user()))
                                <span class="badge text-bg-primary">вы</span>
                            @elseif (in_array($user->id, $friendIds, true))
                                <span class="badge text-bg-warning">друг</span>
                            @endif
                        </h2>
                        <p class="text-muted mb-2">&#64;{{ $user->username }}</p>

                        <p class="mb-2">
                            Записей: <strong>{{ $user->players_count }}</strong><br>
                            Друзей: <strong>{{ $user->friends_count }}</strong>
                        </p>

                        <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
                            <a href="{{ route('users.show', $user) }}" class="btn btn-primary">
                                Открыть список
                            </a>

                            @if (! $user->is(auth()->user()))
                                @if (in_array($user->id, $friendIds, true))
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

                                        <button type="submit" class="btn btn-outline-success">
                                            Добавить в друзья
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Пользователей пока нет.</div>
            </div>
        @endforelse
    </div>
</main>
@endsection
