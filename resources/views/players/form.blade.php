@extends('layouts.app')

@section('title', isset($player) ? 'Редактирование — ' . $player->name : 'Добавление теннисистки')

@section('content')
<main class="container py-4">
    <h1 class="h2 fw-normal mb-4">
        {{ isset($player) ? 'Редактирование теннисистки' : 'Добавление теннисистки' }}
    </h1>

    <script type="application/json" id="existingPlayerNames">@json($existingNames ?? [])</script>

    <form
        id="playerForm"
        action="{{ isset($player) ? route('players.update', $player) : route('players.store') }}"
        method="POST"
        enctype="multipart/form-data"
        novalidate
    >
        @csrf

        @if (isset($player))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Имя и фамилия</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="name"
                name="name"
                value="{{ old('name', $player->name ?? '') }}"
                required
                minlength="2"
                maxlength="255"
            >
            <div class="form-text">Имя и фамилия - минимум по 2 символа; первые буквы автоматически становятся заглавными.</div>
            <div class="invalid-feedback" data-error-for="name">@error('name'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="country" class="form-label">Страна</label>
            <select
                class="form-select @error('country') is-invalid @enderror"
                id="country"
                name="country"
                required
            >
                @php($selectedCountry = old('country', $player->country ?? ''))
                <option value="" disabled @selected($selectedCountry === '')>Выберите страну</option>
                @foreach ($countries as $country)
                    <option value="{{ $country }}" @selected($selectedCountry === $country)>{{ $country }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="country">@error('country'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label">Дата рождения</label>
            <input
                type="date"
                class="form-control @error('birth_date') is-invalid @enderror"
                id="birth_date"
                name="birth_date"
                value="{{ old('birth_date', isset($player) ? $player->birth_date?->format('Y-m-d') : '') }}"
                max="{{ now()->format('Y-m-d') }}"
                required
            >
            <div class="invalid-feedback" data-error-for="birth_date">@error('birth_date'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="title_start" class="form-label">Начало титула</label>
            <input
                type="date"
                class="form-control @error('title_start') is-invalid @enderror"
                id="title_start"
                name="title_start"
                value="{{ old('title_start', isset($player) ? $player->title_start?->format('Y-m-d') : '') }}"
                required
            >
            <div class="form-text">Не раньше чем через 14 лет после даты рождения.</div>
            <div class="invalid-feedback" data-error-for="title_start">@error('title_start'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="title_end" class="form-label">Окончание титула</label>
            <input
                type="date"
                class="form-control @error('title_end') is-invalid @enderror"
                id="title_end"
                name="title_end"
                value="{{ old('title_end', isset($player) ? $player->title_end?->format('Y-m-d') : '') }}"
            >
            <div class="invalid-feedback" data-error-for="title_end">@error('title_end'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="biography" class="form-label">Биография</label>
            <textarea
                class="form-control @error('biography') is-invalid @enderror"
                id="biography"
                name="biography"
                rows="5"
                maxlength="20000"
                required
            >{{ old('biography', $player->biography ?? '') }}</textarea>
            <div class="form-text">От 10 до 200 слов.</div>
            <div class="invalid-feedback" data-error-for="biography">@error('biography'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Фотография</label>

            @if (isset($player) && $player->image)
                <div class="mb-2">
                    <img
                        src="{{ asset('storage/players/' . basename($player->image)) }}"
                        alt="{{ $player->name }}"
                        class="img-thumbnail player-image-preview"
                    >
                </div>
            @endif

            <input
                type="file"
                class="form-control @error('image') is-invalid @enderror"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.gif,.webp"
                {{ isset($player) ? '' : 'required' }}
            >

            <div class="form-text">
                JPG, PNG, GIF или WEBP, до 2 МБ. Изображение автоматически уменьшается до 800×800 px.
                @if (isset($player))
                    Оставьте поле пустым, чтобы сохранить текущую фотографию.
                @endif
            </div>

            <div class="invalid-feedback" data-error-for="image">@error('image'){{ $message }}@enderror</div>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ isset($player) ? 'Сохранить изменения' : 'Добавить теннисистку' }}
        </button>

        <a href="{{ isset($player) ? route('players.show', $player) : route('players.index') }}" class="btn btn-outline-secondary">
            Отмена
        </a>
    </form>
</main>
@endsection
