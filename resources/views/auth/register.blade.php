@extends('layouts.app')

@section('title', 'Регистрация — Первые ракетки WTA')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Регистрация</h1>

                    <form id="registerForm" method="POST" action="{{ route('register') }}" novalidate data-password-min="8">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                required
                                autofocus
                                autocomplete="name"
                            >
                            <div class="invalid-feedback" data-error-for="name">@error('name'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Имя пользователя (латиницей)</label>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                class="form-control @error('username') is-invalid @enderror"
                                required
                                autocomplete="username"
                                pattern="[A-Za-z0-9_-]+"
                                title="Только латинские буквы, цифры, дефис и подчёркивание"
                            >
                            <div class="form-text">
                                Используется в адресе списка: /users/ваш-логин
                            </div>
                            <div class="invalid-feedback" data-error-for="username">@error('username'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                                autocomplete="username"
                            >
                            <div class="invalid-feedback" data-error-for="email">@error('email'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="new-password"
                            >
                            <div class="invalid-feedback" data-error-for="password">@error('password'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                            <div class="invalid-feedback" data-error-for="password_confirmation"></div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <a href="{{ route('login') }}" class="small">Уже зарегистрированы?</a>
                            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
