@extends('layouts.app')

@section('title', 'Подтверждение e-mail')

@section('content')
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Подтверждение e-mail</h1>

                    <p class="text-muted">
                        Спасибо за регистрацию! Перейдите по ссылке в письме, чтобы подтвердить
                        адрес электронной почты. Если письмо не пришло, запросите его повторно.
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success">
                            Новая ссылка для подтверждения отправлена на указанный e-mail.
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                Отправить письмо повторно
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">Выйти</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
