@extends('layouts.app')

@section('title', 'Корзина — Первые ракетки WTA')

@section('content')
<main class="container py-4">
    <h1 class="h2 fw-normal mb-4">Корзина: удалённые теннисистки</h1>

    <p class="text-muted">
        Восстанавливать и окончательно удалять записи может только администратор.
    </p>

    @if ($players->isEmpty())
        <div class="alert alert-info">Корзина пуста.</div>
    @else
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <span class="text-muted">Записей в корзине: {{ $players->count() }}</span>

            <div class="d-flex flex-wrap gap-2">
                <form action="{{ route('players.restore-all') }}" method="POST" class="m-0">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success">
                        Восстановить всё
                    </button>
                </form>

                <form
                    action="{{ route('players.force-destroy-all') }}"
                    method="POST"
                    class="m-0"
                    onsubmit="return confirm('Окончательно удалить ВСЕ записи из корзины? Это действие нельзя отменить.');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Удалить всё окончательно
                    </button>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Имя</th>
                        <th>Страна</th>
                        <th>Автор</th>
                        <th>Удалена</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($players as $player)
                        <tr>
                            <td>{{ $player->id }}</td>
                            <td>{{ $player->name }}</td>
                            <td>{{ $player->country }}</td>
                            <td>
                                @if ($player->user)
                                    <a href="{{ route('users.show', $player->user) }}">{{ $player->user->name }}</a>
                                @else
                                    <span class="text-muted">неизвестен</span>
                                @endif
                            </td>
                            <td>{{ $player->deleted_at?->format('d.m.Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end flex-wrap gap-2">
                                    <form action="{{ route('players.restore', $player) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-success">
                                            Восстановить
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('players.force-destroy', $player) }}"
                                        method="POST"
                                        onsubmit="return confirm('Удалить запись окончательно? Это действие нельзя отменить.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Удалить окончательно
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</main>
@endsection
