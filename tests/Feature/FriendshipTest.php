<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Player;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FriendshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_friendship_is_created_in_both_directions(): void
    {
        $alice = User::factory()->create(['name' => 'Алиса']);
        $bob = User::factory()->create(['name' => 'Боб']);

        $this->actingAs($alice)
            ->post(route('friends.store', $bob))
            ->assertRedirect();

        $this->assertDatabaseHas('friendships', [
            'user_id' => $alice->id,
            'friend_id' => $bob->id,
        ]);
        $this->assertDatabaseHas('friendships', [
            'user_id' => $bob->id,
            'friend_id' => $alice->id,
        ]);

        $this->assertTrue($alice->fresh()->isFriendWith($bob->fresh()));
        $this->assertTrue($bob->fresh()->isFriendWith($alice->fresh()));
    }

    public function test_friendship_can_be_removed_in_both_directions(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $alice->befriend($bob);

        $this->actingAs($alice)
            ->delete(route('friends.destroy', $bob))
            ->assertRedirect();

        $this->assertDatabaseMissing('friendships', [
            'user_id' => $alice->id,
            'friend_id' => $bob->id,
        ]);
        $this->assertDatabaseMissing('friendships', [
            'user_id' => $bob->id,
            'friend_id' => $alice->id,
        ]);
    }

    public function test_user_cannot_add_themselves_as_friend(): void
    {
        $alice = User::factory()->create();

        $this->actingAs($alice)
            ->post(route('friends.store', $alice))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseCount('friendships', 0);
    }

    public function test_feed_shows_only_friends_comments_in_reverse_chronological_order(): void
    {
        $viewer = User::factory()->create();
        $friend = User::factory()->create(['name' => 'Друг']);
        $stranger = User::factory()->create(['name' => 'Незнакомец']);
        $owner = User::factory()->create();

        $viewer->befriend($friend);

        $player = Player::create([
            'user_id' => $owner->id,
            'name' => 'Теннисистка',
            'country' => 'Россия',
            'birth_date' => '1990-01-01',
            'title_start' => '2010-01-01',
            'title_end' => '2020-01-01',
            'biography' => 'Биография.',
            'image' => 'seed.png',
        ]);

        $oldComment = Comment::create([
            'player_id' => $player->id,
            'user_id' => $friend->id,
            'body' => 'Старый комментарий друга',
        ]);
        Comment::query()->whereKey($oldComment->id)->update(['created_at' => now()->subDay()]);

        Comment::create([
            'player_id' => $player->id,
            'user_id' => $friend->id,
            'body' => 'Новый комментарий друга',
        ]);
        Comment::create([
            'player_id' => $player->id,
            'user_id' => $stranger->id,
            'body' => 'Комментарий незнакомца',
        ]);

        $response = $this->actingAs($viewer)->get(route('feed.index'));

        $response->assertOk()
            ->assertSee('Новый комментарий друга')
            ->assertSee('Старый комментарий друга')
            ->assertDontSee('Комментарий незнакомца');

        $response->assertSeeInOrder([
            'Новый комментарий друга',
            'Старый комментарий друга',
        ]);
    }

    public function test_users_page_shows_friend_controls(): void
    {
        $alice = User::factory()->create(['name' => 'Алиса']);
        $bob = User::factory()->create(['name' => 'Боб']);

        $this->actingAs($alice)
            ->get(route('users.show', $bob))
            ->assertOk()
            ->assertSee('Добавить в друзья');

        $alice->befriend($bob);

        $this->actingAs($alice)
            ->get(route('users.show', $bob))
            ->assertOk()
            ->assertSee('Удалить из друзей');
    }
}
