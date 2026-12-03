@extends('layouts.app')

@section('title', 'Первые ракетки мира — WTA')

@section('content')
<main class="container pb-4">
    <h1 class="h2 fw-normal mb-4">Мои теннисистки</h1>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('players.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Добавить теннисистку
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
            Списки других пользователей
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 justify-content-center g-4">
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
                    У вас пока нет ни одной теннисистки. Нажмите «Добавить теннисистку», чтобы создать первую запись.
                </div>
            </div>
        @endforelse
    </div>
</main>
@endsection
