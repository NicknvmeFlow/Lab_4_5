<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlayerAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $other;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->owner = User::factory()->create(['name' => 'Владелец']);
        $this->other = User::factory()->create(['name' => 'Другой пользователь']);
        $this->admin = User::factory()->create(['name' => 'Администратор', 'is_admin' => true]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('players.index'))->assertRedirect(route('login'));
        $this->get(route('players.create'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_user_sees_only_own_players_on_index(): void
    {
        $own = $this->createPlayer($this->owner, 'Своя теннисистка');
        $foreign = $this->createPlayer($this->other, 'Чужая теннисистка');

        $this->actingAs($this->owner)
            ->get(route('players.index'))
            ->assertOk()
            ->assertSee($own->name)
            ->assertDontSee($foreign->name);
    }

    public function test_any_authenticated_user_can_view_foreign_player(): void
    {
        $player = $this->createPlayer($this->owner, 'Чужая теннисистка');

        $this->actingAs($this->other)
            ->get(route('players.show', $player))
            ->assertOk()
            ->assertSee($player->name)
            ->assertSee($this->owner->name);
    }

    public function test_user_list_is_available_by_username(): void
    {
        $player = $this->createPlayer($this->owner, 'Теннисистка владельца');

        $this->assertSame(
            url('/users/'.$this->owner->username),
            route('users.show', $this->owner)
        );

        $this->actingAs($this->other)
            ->get(route('users.show', $this->owner))
            ->assertOk()
            ->assertSee($player->name)
            ->assertSee($this->owner->name);
    }

    public function test_user_can_edit_and_delete_own_player(): void
    {
        $player = $this->createPlayer($this->owner);

        $this->actingAs($this->owner)
            ->get(route('players.edit', $player))
            ->assertOk();

        $this->actingAs($this->owner)
            ->put(route('players.update', $player), $this->validPayload(['name' => 'Обновлено владельцем']))
            ->assertRedirect(route('players.show', $player));

        $this->assertSame('Обновлено Владельцем', $player->fresh()->name);

        $this->actingAs($this->owner)
            ->delete(route('players.destroy', $player))
            ->assertRedirect(route('players.index'));

        $this->assertSoftDeleted('players', ['id' => $player->id]);
    }

    public function test_user_cannot_edit_or_delete_foreign_player(): void
    {
        $player = $this->createPlayer($this->owner);

        $this->actingAs($this->other)
            ->get(route('players.edit', $player))
            ->assertForbidden();

        $this->actingAs($this->other)
            ->put(route('players.update', $player), $this->validPayload())
            ->assertForbidden();

        $this->actingAs($this->other)
            ->delete(route('players.destroy', $player))
            ->assertForbidden();

        $this->assertNotSoftDeleted('players', ['id' => $player->id]);
    }

    public function test_model_event_blocks_unauthorized_update_without_controller(): void
    {
        $player = $this->createPlayer($this->owner);

        $this->actingAs($this->other);

        $this->expectException(AuthorizationException::class);

        $player->update(['name' => 'Попытка обхода']);
    }

    public function test_admin_can_edit_and_delete_foreign_player(): void
    {
        $player = $this->createPlayer($this->owner);

        $this->actingAs($this->admin)
            ->get(route('players.edit', $player))
            ->assertOk();

        $this->actingAs($this->admin)
            ->put(route('players.update', $player), $this->validPayload(['name' => 'Изменено админом']))
            ->assertRedirect(route('players.show', $player));

        $this->assertSame('Изменено Админом', $player->fresh()->name);

        $this->actingAs($this->admin)
            ->delete(route('players.destroy', $player))
            ->assertRedirect(route('players.index'));

        $this->assertSoftDeleted('players', ['id' => $player->id]);
    }

    public function test_only_admin_can_open_trash(): void
    {
        $this->actingAs($this->other)
            ->get(route('players.trashed'))
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('players.trashed'))
            ->assertOk();
    }

    public function test_admin_can_restore_and_force_delete_player(): void
    {
        $player = $this->createPlayer($this->owner);
        $player->delete();

        $this->actingAs($this->admin)
            ->get(route('players.trashed'))
            ->assertOk()
            ->assertSee($player->name);

        $this->actingAs($this->admin)
            ->patch(route('players.restore', $player))
            ->assertRedirect(route('players.trashed'));

        $this->assertNotSoftDeleted('players', ['id' => $player->id]);

        $player->delete();

        $this->actingAs($this->admin)
            ->delete(route('players.force-destroy', $player))
            ->assertRedirect(route('players.trashed'));

        $this->assertDatabaseMissing('players', ['id' => $player->id]);
    }

    public function test_non_admin_cannot_restore_or_force_delete(): void
    {
        $player = $this->createPlayer($this->owner);
        $player->delete();

        $this->actingAs($this->owner)
            ->patch(route('players.restore', $player))
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->delete(route('players.force-destroy', $player))
            ->assertForbidden();

        $this->assertSoftDeleted('players', ['id' => $player->id]);
    }

    private function createPlayer(User $user, string $name = 'Тестовая Теннисистка'): Player
    {
        return Player::create([
            'user_id' => $user->id,
            'name' => $name,
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Тестовая биография для проверки CRUD-операций, валидации формы и корректной работы приложения.',
            'image' => 'seed.png',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Тестовая Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Тестовая биография для проверки CRUD-операций, валидации формы и корректной работы приложения.',
        ], $overrides);
    }
}
