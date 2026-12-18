<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class GoogleCalendarRelationCoachSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $connectCoach = User::where('email', 'coach@certify-lms.test')
            ->first();

        $connectCoach->googleCredential()->updateOrCreate(
            ['user_id' => $connectCoach->id],
            [
                'calendar_id' => 'primary',
                'access_token' => 'dummy_access_token',
                'refresh_token' => 'dummy_refresh_token',
                'connected_at' => now(),
            ]
        );
    }
}
