<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_to_the_players_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('players.index'));
    }
}
