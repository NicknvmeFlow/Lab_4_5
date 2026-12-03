<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $commenter;

    private Player $player;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create(['name' => 'Владелец']);
        $this->commenter = User::factory()->create(['name' => 'Комментатор']);

        $this->player = Player::create([
            'user_id' => $this->owner->id,
            'name' => 'Тестовая Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Биография.',
            'image' => 'seed.png',
        ]);
    }

    public function test_user_can_comment_own_player(): void
    {
        $this->actingAs($this->owner)
            ->post(route('comments.store', $this->player), ['body' => 'Мой комментарий'])
            ->assertRedirect(route('players.show', $this->player));

        $this->assertDatabaseHas('comments', [
            'player_id' => $this->player->id,
            'user_id' => $this->owner->id,
            'body' => 'Мой комментарий',
        ]);
    }

    public function test_user_can_comment_foreign_player(): void
    {
        $this->actingAs($this->commenter)
            ->post(route('comments.store', $this->player), ['body' => 'Комментарий к чужой записи'])
            ->assertRedirect(route('players.show', $this->player));

        $this->assertDatabaseHas('comments', [
            'player_id' => $this->player->id,
            'user_id' => $this->commenter->id,
        ]);
    }

    public function test_comment_body_is_required(): void
    {
        $this->actingAs($this->commenter)
            ->post(route('comments.store', $this->player), ['body' => ''])
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_comments_are_displayed_on_player_page(): void
    {
        Comment::create([
            'player_id' => $this->player->id,
            'user_id' => $this->commenter->id,
            'body' => 'Отличная теннисистка',
        ]);

        $this->actingAs($this->owner)
            ->get(route('players.show', $this->player))
            ->assertOk()
            ->assertSee('Отличная теннисистка')
            ->assertSee($this->commenter->name);
    }

    public function test_comments_from_friends_are_highlighted(): void
    {
        $viewer = User::factory()->create(['name' => 'Зритель']);
        $viewer->befriend($this->commenter);

        Comment::create([
            'player_id' => $this->player->id,
            'user_id' => $this->commenter->id,
            'body' => 'Комментарий друга',
        ]);

        $this->actingAs($viewer)
            ->get(route('players.show', $this->player))
            ->assertOk()
            ->assertSee('Комментарий друга')
            ->assertSee('ваш друг');
    }

    public function test_comments_from_strangers_are_not_highlighted(): void
    {
        $viewer = User::factory()->create();
        $stranger = User::factory()->create();

        Comment::create([
            'player_id' => $this->player->id,
            'user_id' => $stranger->id,
            'body' => 'Комментарий незнакомца',
        ]);

        $this->actingAs($viewer)
            ->get(route('players.show', $this->player))
            ->assertOk()
            ->assertSee('Комментарий незнакомца')
            ->assertDontSee('ваш друг');
    }

    public function test_author_and_admin_can_delete_comment_but_stranger_cannot(): void
    {
        $comment = Comment::create([
            'player_id' => $this->player->id,
            'user_id' => $this->commenter->id,
            'body' => 'Удаляемый комментарий',
        ]);

        $this->actingAs($this->owner)
            ->delete(route('comments.destroy', $comment))
            ->assertForbidden();

        $this->actingAs($this->commenter)
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('players.show', $this->player));

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        $admin = User::factory()->create(['is_admin' => true]);
        $comment = Comment::create([
            'player_id' => $this->player->id,
            'user_id' => $this->commenter->id,
            'body' => 'Ещё один комментарий',
        ]);

        $this->actingAs($admin)
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect(route('players.show', $this->player));

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
