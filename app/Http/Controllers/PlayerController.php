<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Services\PlayerImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    private const BIOGRAPHY_MIN_WORDS = 10;

    private const BIOGRAPHY_MAX_WORDS = 200;

    public function __construct(private readonly PlayerImageService $images) {}

    public function index()
    {
        $players = auth()->user()
            ->players()
            ->latest('id')
            ->get();

        return view('players.index', compact('players'));
    }

    public function create()
    {
        $countries = Player::COUNTRIES;
        $existingNames = auth()->user()->players()->pluck('name');

        return view('players.form', compact('existingNames', 'countries'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePlayer($request);
        $validated['image'] = $this->images->store($request->file('image'));
        $validated['user_id'] = $request->user()->id;

        Player::create($validated);

        return redirect()
            ->route('players.index')
            ->with('success', 'Теннисистка успешно добавлена.');
    }

    public function show(Player $player)
    {
        $player->load([
            'user',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ]);

        $friendIds = auth()->user()
            ->friends()
            ->pluck('users.id')
            ->all();

        return view('players.show', compact('player', 'friendIds'));
    }

    public function edit(Player $player)
    {
        Gate::authorize('update-player', $player);

        $countries = Player::COUNTRIES;

        if ($player->country && ! in_array($player->country, $countries, true)) {
            $countries[] = $player->country;
        }

        $existingNames = Player::query()
            ->where('user_id', $player->user_id)
            ->whereKeyNot($player->getKey())
            ->pluck('name');

        return view('players.form', compact('player', 'existingNames', 'countries'));
    }

    public function update(Request $request, Player $player)
    {
        Gate::authorize('update-player', $player);

        $validated = $this->validatePlayer($request, $player);

        if ($request->hasFile('image')) {
            $oldImage = $player->image;
            $validated['image'] = $this->images->store($request->file('image'));

            $player->update($validated);
            $this->images->delete($oldImage);
        } else {
            $player->update($validated);
        }

        return redirect()
            ->route('players.show', $player)
            ->with('success', 'Данные успешно обновлены.');
    }

    public function destroy(Player $player)
    {
        Gate::authorize('delete-player', $player);

        $player->delete();

        return redirect()
            ->route('players.index')
            ->with('success', 'Теннисистка успешно удалена.');
    }

    /**
     * Корзина администратора: все мягко удалённые записи.
     */
    public function trashed()
    {
        Gate::authorize('view-trashed-players');

        $players = Player::onlyTrashed()
            ->with('user')
            ->latest('deleted_at')
            ->get();

        return view('players.trashed', compact('players'));
    }

    public function restore(Player $player)
    {
        Gate::authorize('restore-player', $player);

        $player->restore();

        return redirect()
            ->route('players.trashed')
            ->with('success', 'Теннисистка восстановлена.');
    }

    /**
     * Восстанавливает все записи из корзины. Действие доступно только администраторам.
     */
    public function restoreAll()
    {
        Gate::authorize('view-trashed-players');

        $players = Player::onlyTrashed()->get();
        $restoredCount = 0;

        foreach ($players as $player) {
            if ($player->restore()) {
                $restoredCount++;
            }
        }

        return redirect()
            ->route('players.trashed')
            ->with('success', 'Восстановлено записей: '.$restoredCount.'.');
    }

    public function forceDestroy(Player $player)
    {
        Gate::authorize('force-delete-player', $player);

        $image = $player->image;
        $player->forceDelete();
        $this->images->delete($image);

        return redirect()
            ->route('players.trashed')
            ->with('success', 'Теннисистка удалена окончательно.');
    }

    /**
     * Окончательно удаляет все записи из корзины и их изображения.
     * Действие доступно только администраторам.
     */
    public function forceDestroyAll()
    {
        Gate::authorize('view-trashed-players');

        $players = Player::onlyTrashed()->get();
        $deletedCount = 0;

        foreach ($players as $player) {
            $image = $player->image;

            if ($player->forceDelete()) {
                $this->images->delete($image);
                $deletedCount++;
            }
        }

        return redirect()
            ->route('players.trashed')
            ->with('success', 'Окончательно удалено записей: '.$deletedCount.'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePlayer(Request $request, ?Player $player = null): array
    {
        $allowedExtensions = $this->images->allowedExtensions();

        $imageRules = $player ? ['nullable'] : ['required'];
        $imageRules[] = 'image';
        $imageRules[] = 'mimes:'.implode(',', $allowedExtensions);
        $imageRules[] = 'max:'.PlayerImageService::MAX_KILOBYTES;

        $allowedCountries = Player::COUNTRIES;

        if ($player && $player->country && ! in_array($player->country, $allowedCountries, true)) {
            $allowedCountries[] = $player->country;
        }

        // Дубликаты проверяются в пределах списка владельца записи.
        $ownerId = $player?->user_id ?? $request->user()?->id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) use ($player, $ownerId): void {
                    if (! is_string($value) || trim($value) === '') {
                        return;
                    }

                    $words = preg_split('/\s+/u', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];

                    if (count($words) < 2) {
                        $fail('Укажите имя и фамилию.');

                        return;
                    }

                    if (mb_strlen($words[0]) < 2 || mb_strlen($words[array_key_last($words)]) < 2) {
                        $fail('Имя и фамилия должны содержать минимум по 2 символа.');

                        return;
                    }

                    $normalized = $this->normalizeName($value);

                    $exists = Player::query()
                        ->when($ownerId, fn ($query) => $query->where('user_id', $ownerId))
                        ->when($player, fn ($query) => $query->whereKeyNot($player->getKey()))
                        ->pluck('name')
                        ->contains(fn ($name) => $this->normalizeName((string) $name) === $normalized);

                    if ($exists) {
                        $fail('Такая теннисистка уже есть.');
                    }
                },
            ],
            'country' => ['required', 'string', Rule::in($allowedCountries)],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'title_start' => [
                'required',
                'date',
                'before_or_equal:today',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $birthDate = $request->input('birth_date');

                    if (! is_string($value) || ! is_string($birthDate) || $value === '' || $birthDate === '') {
                        return;
                    }

                    $birthTimestamp = strtotime($birthDate);
                    $startTimestamp = strtotime($value);

                    if ($birthTimestamp === false || $startTimestamp === false) {
                        return;
                    }

                    if ($startTimestamp < strtotime('+14 years', $birthTimestamp)) {
                        $fail('Начало титула должно быть не раньше чем через 14 лет после даты рождения.');
                    }
                },
            ],
            'title_end' => ['nullable', 'date', 'after:title_start', 'before_or_equal:today'],
            'biography' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || trim($value) === '') {
                        return;
                    }

                    $wordCount = (int) preg_match_all(
                        "/[\p{L}\p{N}]+(?:[-'][\p{L}\p{N}]+)*/u",
                        $value
                    );

                    if ($wordCount < self::BIOGRAPHY_MIN_WORDS) {
                        $fail('Биография должна содержать минимум '.self::BIOGRAPHY_MIN_WORDS.' слов.');

                        return;
                    }

                    if ($wordCount > self::BIOGRAPHY_MAX_WORDS) {
                        $fail('Биография должна содержать не более '.self::BIOGRAPHY_MAX_WORDS.' слов.');
                    }
                },
            ],
            'image' => $imageRules,
        ], [
            'name.required' => 'Введите имя теннисистки.',
            'name.max' => 'Имя не должно превышать 255 символов.',
            'country.required' => 'Укажите страну.',
            'country.in' => 'Выберите страну из списка.',
            'birth_date.required' => 'Укажите дату рождения.',
            'birth_date.date' => 'Введите корректную дату рождения.',
            'birth_date.before_or_equal' => 'Дата рождения не может быть в будущем.',
            'title_start.required' => 'Укажите дату начала титула.',
            'title_start.date' => 'Введите корректную дату начала титула.',
            'title_start.before_or_equal' => 'Дата начала титула не может быть в будущем.',
            'title_end.date' => 'Введите корректную дату окончания титула.',
            'title_end.after' => 'Окончание титула должно быть позже начала титула.',
            'title_end.before_or_equal' => 'Дата окончания титула не может быть в будущем.',
            'biography.required' => 'Добавьте биографию.',
            'image.required' => 'Выберите изображение.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы изображения: '.strtoupper(implode(', ', $allowedExtensions)).'.',
            'image.max' => 'Размер изображения не должен превышать '
                .(PlayerImageService::MAX_KILOBYTES / 1024).' МБ.',
        ]);

        $collapsedName = preg_replace('/\s+/u', ' ', trim((string) $validated['name']));

        $validated['name'] = $this->capitalizeName($collapsedName ?? (string) $validated['name']);

        return $validated;
    }

    private function normalizeName(string $name): string
    {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim($name)) ?? '');
    }

    private function capitalizeName(string $name): string
    {
        return preg_replace_callback(
            "/(^\s*|[\s\-'])(\p{L})/u",
            fn (array $matches) => $matches[1].mb_strtoupper($matches[2]),
            $name
        ) ?? $name;
    }
}
