<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WeatherControllerTest extends TestCase {
    use RefreshDatabase;

    public function test_fetch_weather_requires_authentication() {
        $response = $this->getJson('/api/weather');
        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_fetch_weather() {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson('/api/weather');
        $response->assertStatus(200);
    }
}
