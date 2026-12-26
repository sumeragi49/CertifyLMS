<?php

declare(strict_types=1);

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Policies\PaymentPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentPolicyTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    use RefreshDatabase;

    public function test_student_can_perform_all_payment_operations(): void
    {
        $student = User::factory()->student()->create();
        $policy = new PaymentPolicy;

        $this->assertTrue($policy->viewAny($student));
        $this->assertTrue($policy->success($student));
        $this->assertTrue($policy->create($student));
    }

    public function test_coach_can_perform_all_payment_operations(): void
    {
        $coach = User::factory()->coach()->create();
        $policy = new PaymentPolicy;

        $this->assertFalse($policy->viewAny($coach));
        $this->assertFalse($policy->success($coach));
        $this->assertFalse($policy->create($coach));
    }

    public function test_admin_can_perform_all_payment_operations(): void
    {
        $admin = User::factory()->admin()->create();
        $policy = new PaymentPolicy;

        $this->assertFalse($policy->viewAny($admin));
        $this->assertFalse($policy->success($admin));
        $this->assertFalse($policy->create($admin));
    }
}
