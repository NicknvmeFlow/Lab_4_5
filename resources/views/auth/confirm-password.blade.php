@extends('layouts.app')

@section('title', 'Подтверждение пароля')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Подтверждение пароля</h1>

                    <p class="text-muted">
                        Это защищённый раздел. Подтвердите пароль, чтобы продолжить.
                    </p>

                    <form id="confirmPasswordForm" method="POST" action="{{ route('password.confirm') }}" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="password" class="form-label">Пароль</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                autocomplete="current-password"
                            >
                            <div class="invalid-feedback" data-error-for="password">@error('password'){{ $message }}@enderror</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Подтвердить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
