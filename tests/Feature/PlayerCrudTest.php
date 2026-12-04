<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\User;
use App\Services\PlayerImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlayerCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_players_index_is_displayed(): void
    {
        $player = $this->createPlayer();

        $this->get(route('players.index'))
            ->assertOk()
            ->assertSee($player->name);
    }

    public function test_create_page_is_displayed(): void
    {
        $this->get(route('players.create'))->assertOk();
    }

    public function test_create_form_contains_country_dropdown_options(): void
    {
        $this->get(route('players.create'))
            ->assertOk()
            ->assertSee('<select', false)
            ->assertSee('<option value="Россия"', false)
            ->assertSee('<option value="Германия"', false);
    }

    public function test_player_form_disables_native_browser_validation(): void
    {
        $this->get(route('players.create'))
            ->assertOk()
            ->assertSee('novalidate', false);
    }

    public function test_player_can_be_created_with_resized_png_image(): void
    {
        $response = $this->post(route('players.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('photo.png', 1600, 1200),
        ]));

        $response->assertRedirect(route('players.index'));
        $response->assertSessionHas('success', 'Теннисистка успешно добавлена.');

        $player = Player::query()->firstOrFail();

        $this->assertSame($this->user->id, $player->user_id);

        Storage::disk('public')->assertExists('players/'.$player->image);

        $info = getimagesizefromstring(
            Storage::disk('public')->get('players/'.$player->image)
        );

        $this->assertNotFalse($info);
        $this->assertLessThanOrEqual(800, $info[0]);
        $this->assertLessThanOrEqual(800, $info[1]);
    }

    public function test_player_can_be_created_with_jpeg_image_when_supported(): void
    {
        $service = app(PlayerImageService::class);

        if (! in_array('jpg', $service->allowedExtensions(), true)) {
            $this->markTestSkipped('Обработка JPEG недоступна на этом сервере.');
        }

        $file = new UploadedFile(
            base_path('tests/Fixtures/player.jpg'),
            'player.jpg',
            'image/jpeg',
            null,
            true
        );

        $this->post(route('players.store'), $this->validPayload(['image' => $file]))
            ->assertRedirect(route('players.index'));

        $player = Player::query()->firstOrFail();

        Storage::disk('public')->assertExists('players/'.$player->image);

        $info = getimagesizefromstring(
            Storage::disk('public')->get('players/'.$player->image)
        );

        $this->assertNotFalse($info);
        $this->assertLessThanOrEqual(800, max($info[0], $info[1]));
    }

    public function test_player_can_be_created_with_gif_image(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'player_gif_');

        $image = imagecreatetruecolor(1200, 900);
        imagegif($image, $path);
        imagedestroy($image);

        try {
            $file = new UploadedFile($path, 'player.gif', 'image/gif', null, true);

            $this->post(route('players.store'), $this->validPayload(['image' => $file]))
                ->assertRedirect(route('players.index'));

            $player = Player::query()->firstOrFail();

            Storage::disk('public')->assertExists('players/'.$player->image);

            $info = getimagesizefromstring(
                Storage::disk('public')->get('players/'.$player->image)
            );

            $this->assertNotFalse($info);
            $this->assertLessThanOrEqual(800, max($info[0], $info[1]));
        } finally {
            @unlink($path);
        }
    }

    public function test_player_can_be_shown_and_edited(): void
    {
        $player = $this->createPlayer();

        $this->get(route('players.show', $player))
            ->assertOk()
            ->assertSee($player->name);

        $this->get(route('players.edit', $player))
            ->assertOk()
            ->assertSee($player->name);
    }

    public function test_show_page_preserves_biography_line_breaks_and_missing_title_end(): void
    {
        $player = $this->createPlayer([
            'biography' => "Первая строка.\nВторая строка.",
            'title_end' => null,
        ]);

        $this->get(route('players.show', $player))
            ->assertOk()
            ->assertSee('Первая строка.<br />', false)
            ->assertSee('Вторая строка.')
            ->assertSee('Не указано');
    }

    public function test_future_title_dates_are_rejected(): void
    {
        $future = now()->addYear()->toDateString();

        $this->post(route('players.store'), $this->validPayload([
            'title_start' => $future,
            'title_end' => $future,
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors(['title_start', 'title_end']);
    }

    public function test_player_can_be_updated_and_old_image_is_deleted(): void
    {
        $player = $this->createPlayer(['image' => 'old.png']);

        Storage::disk('public')->put('players/old.png', 'old image');

        $response = $this->put(route('players.update', $player), $this->validPayload([
            'name' => 'Обновлённая Теннисистка',
            'image' => UploadedFile::fake()->image('new.png', 1200, 800),
        ]));

        $response->assertRedirect(route('players.show', $player));
        $response->assertSessionHas('success', 'Данные успешно обновлены.');

        $player->refresh();

        $this->assertSame('Обновлённая Теннисистка', $player->name);
        $this->assertNotSame('old.png', $player->image);
        Storage::disk('public')->assertMissing('players/old.png');
        Storage::disk('public')->assertExists('players/'.$player->image);
    }

    public function test_player_can_be_soft_deleted(): void
    {
        $player = $this->createPlayer();

        $this->delete(route('players.destroy', $player))
            ->assertRedirect(route('players.index'))
            ->assertSessionHas('success', 'Теннисистка успешно удалена.');

        $this->assertSoftDeleted('players', ['id' => $player->id]);
    }

    public function test_success_message_is_displayed(): void
    {
        $this->withSession(['success' => 'Тестовое сообщение'])
            ->get(route('players.index'))
            ->assertOk()
            ->assertSee('Тестовое сообщение');
    }

    public function test_validation_errors_are_returned(): void
    {
        $this->from(route('players.create'))
            ->post(route('players.store'), [])
            ->assertRedirect(route('players.create'))
            ->assertSessionHasErrors([
                'name',
                'country',
                'birth_date',
                'title_start',
                'biography',
                'image',
            ]);
    }

    public function test_name_and_surname_must_be_at_least_two_characters(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'name' => 'А Б',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'name' => 'Имя и фамилия должны содержать минимум по 2 символа.',
        ]);
    }

    public function test_country_must_be_selected_from_the_allowed_list(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'country' => 'Япония',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'country' => 'Выберите страну из списка.',
        ]);
    }

    public function test_player_name_is_capitalized_before_saving(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'name' => '  никита якимов ',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertRedirect(route('players.index'));

        $this->assertSame('Никита Якимов', Player::query()->firstOrFail()->name);
    }

    public function test_title_start_must_be_at_least_fourteen_years_after_birth_date(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'birth_date' => '2001-01-01',
            'title_start' => '2014-12-31',
            'title_end' => '2020-01-01',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'title_start' => 'Начало титула должно быть не раньше чем через 14 лет после даты рождения.',
        ]);
    }

    public function test_title_start_exactly_fourteen_years_after_birth_date_is_accepted(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'birth_date' => '2001-01-01',
            'title_start' => '2015-01-01',
            'title_end' => '2020-01-01',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasNoErrors()
            ->assertRedirect(route('players.index'));
    }

    public function test_title_end_must_not_equal_title_start(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'title_start' => '2010-01-01',
            'title_end' => '2010-01-01',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'title_end' => 'Окончание титула должно быть позже начала титула.',
        ]);
    }

    public function test_biography_must_contain_between_10_and_200_words(): void
    {
        $this->post(route('players.store'), $this->validPayload([
            'biography' => 'Слишком коротко',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'biography' => 'Биография должна содержать минимум 10 слов.',
        ]);

        $this->post(route('players.store'), $this->validPayload([
            'name' => 'Другая Теннисистка',
            'biography' => implode(' ', array_fill(0, 201, 'слово')),
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'biography' => 'Биография должна содержать не более 200 слов.',
        ]);
    }

    public function test_duplicate_player_name_is_rejected(): void
    {
        $this->createPlayer(['name' => 'Дубликат Теннисистка']);

        $this->post(route('players.store'), $this->validPayload([
            'name' => '  дубликат   ТЕННИСИСТКА ',
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors([
            'name' => 'Такая теннисистка уже есть.',
        ]);
    }

    public function test_duplicate_check_ignores_current_player_on_update(): void
    {
        $player = $this->createPlayer(['name' => 'Уникальная Теннисистка']);

        $this->put(route('players.update', $player), $this->validPayload([
            'name' => '  уникальная   теннисистка ',
        ]))->assertSessionHasNoErrors()
            ->assertRedirect(route('players.show', $player));
    }

    public function test_same_player_name_is_allowed_for_another_user(): void
    {
        $other = User::factory()->create();

        Player::create([
            'user_id' => $other->id,
            'name' => 'Новая Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Биография другого пользователя для проверки списка.',
            'image' => 'seed.png',
        ]);

        $this->post(route('players.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasNoErrors()
            ->assertRedirect(route('players.index'));
    }

    public function test_legacy_country_value_is_allowed_when_editing(): void
    {
        $player = $this->createPlayer([
            'name' => 'Легаси Игрок',
            'country' => 'США / Чехословакия',
        ]);

        $this->put(route('players.update', $player), $this->validPayload([
            'name' => 'Легаси Игрок',
            'country' => 'США / Чехословакия',
        ]))->assertSessionHasNoErrors()
            ->assertRedirect(route('players.show', $player));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Новая Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Тестовая биография для проверки CRUD-операций, валидации формы и корректной работы приложения.',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createPlayer(array $overrides = []): Player
    {
        return Player::create(array_merge([
            'user_id' => $this->user->id,
            'name' => 'Тестовая Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Биография для теста.',
            'image' => 'seed.png',
        ], $overrides));
    }
}
