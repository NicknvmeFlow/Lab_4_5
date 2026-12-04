<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_locale_is_russian(): void
    {
        $this->assertSame('ru', app()->getLocale());
    }

    public function test_login_validation_message_is_in_russian(): void
    {
        $this->from(route('login'))
            ->post(route('login'), ['email' => '', 'password' => ''])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Поле «E-mail» обязательно для заполнения.',
            ]);
    }

    public function test_registration_validation_message_is_in_russian(): void
    {
        $this->post(route('register'), [])
            ->assertSessionHasErrors([
                'name' => 'Поле «имя» обязательно для заполнения.',
            ]);
    }

    public function test_auth_forms_disable_native_browser_validation(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('novalidate', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('novalidate', false);
    }

    public function test_registration_name_has_minimum_length(): void
    {
        $this->post(route('register'), [
            'name' => 'А',
            'username' => 'new_user',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors([
            'name' => 'Имя должно содержать минимум 2 символа.',
        ]);
    }

    public function test_not_found_page_is_in_russian(): void
    {
        $this->get('/missing-page')
            ->assertNotFound()
            ->assertSee('Страница не найдена', false);
    }

    public function test_forbidden_page_is_in_russian(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('players.trashed'))
            ->assertForbidden()
            ->assertSee('Доступ запрещён', false);
    }
}
