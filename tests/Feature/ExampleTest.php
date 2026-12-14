<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_card_page_displays_the_sender_from_the_query_string(): void
    {
        $cardData = [
            'to' => 'Recipient',
            'from' => 'Sender',
            'wish' => 'Best wishes',
        ];

        $this->get('/?'.http_build_query($cardData))
            ->assertRedirect(route('card.show', $cardData));

        $this->get(route('card.show', $cardData))
            ->assertOk()
            ->assertSee('Sender');
    }
}
