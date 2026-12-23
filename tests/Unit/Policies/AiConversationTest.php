<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\AiConversation;
use App\Models\User;
use App\Policies\AiConversationPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiConversationTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_student_can_full_access(): void
    {
        $student = User::factory()->student()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $student->id,
        ]);
        $policy = new AiConversationPolicy;

        $this->assertTrue($policy->viewAny($student));
        $this->assertTrue($policy->view($student, $conversation));
        $this->assertTrue($policy->create($student));
        $this->assertTrue($policy->update($student, $conversation));
        $this->assertTrue($policy->delete($student, $conversation));
    }

    public function test_coach_cannot_full_access(): void
    {
        $coach = User::factory()->coach()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $coach->id,
        ]);
        $policy = new AiConversationPolicy;

        $this->assertFalse($policy->viewAny($coach));
        $this->assertFalse($policy->view($coach, $conversation));
        $this->assertFalse($policy->create($coach));
        $this->assertFalse($policy->update($coach, $conversation));
        $this->assertFalse($policy->delete($coach, $conversation));
    }

    public function test_admin_cannot_full_access(): void
    {
        $admin = User::factory()->admin()->create();
        $conversation = AiConversation::factory()->create([
            'user_id' => $admin->id,
        ]);
        $policy = new AiConversationPolicy;

        $this->assertFalse($policy->viewAny($admin));
        $this->assertFalse($policy->view($admin, $conversation));
        $this->assertFalse($policy->create($admin));
        $this->assertFalse($policy->update($admin, $conversation));
        $this->assertFalse($policy->delete($admin, $conversation));
    }
}
