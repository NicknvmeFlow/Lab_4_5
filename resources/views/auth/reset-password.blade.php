@extends('layouts.app')

@section('title', 'Смена пароля')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4">Смена пароля</h1>

                    <form id="resetPasswordForm" method="POST" action="{{ route('password.store') }}" novalidate data-password-min="8">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', $request->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                required
                                autofocus
                                autocomplete="username"
                            >
                            <div class="invalid-feedback" data-error-for="email">@error('email'){{ $message }}@enderror</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Новый пароль</label>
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

                        <button type="submit" class="btn btn-primary">Сохранить пароль</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
