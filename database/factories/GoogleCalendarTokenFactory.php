<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\GoogleCalendarToken;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GoogleCalendarToken>
 */
class GoogleCalendarTokenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->coach(),
            'calendar_id' => 'primary',
            'access_token' => 'fake_access_token',
            'refresh_token' => 'fake_refresh_token',
            'connected_at' => now(),
        ];
    }
}
