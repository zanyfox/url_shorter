<?php

namespace Tests\Feature;

use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Models\User;
use App\Services\ShortLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_can_create_short_link(): void
    {
        $response = $this->post('/shorten', [
            'url' => 'https://example.com/page',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('short_links', [
            'original_url' => 'https://example.com/page',
        ]);
    }

    public function test_redirect_tracks_click(): void
    {
        $shortLink = app(ShortLinkService::class)->create('https://example.com/target');

        $response = $this->get('/'.$shortLink->code);

        $response->assertRedirect('https://example.com/target');
        $this->assertDatabaseHas('link_clicks', [
            'short_link_id' => $shortLink->id,
        ]);
        $this->assertEquals(1, LinkClick::count());
    }

    public function test_authenticated_user_links_are_attached(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/shorten', [
            'url' => 'https://example.com/auth',
        ]);

        $this->assertDatabaseHas('short_links', [
            'original_url' => 'https://example.com/auth',
            'user_id' => $user->id,
        ]);
    }
}
