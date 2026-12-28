<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Download;

use App\Models\Certificate;
use App\Models\Certification;
use App\Models\CertificationCoachAssignment;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_download_certificate_pdf(): void
    {
        $student = User::factory()->student()->create();
        $certificate = Certificate::factory()->create([
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->get(route('certificates.download', $certificate));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertHeader('content-disposition', 'attachment; filename=certificate.file');
    }

    public function test_assigned_coach_can_download_certificate_pdf(): void
    {
        $coach = User::factory()->coach()->create();
        $otherCoach = User::factory()->coach()->create();
        $certification = Certification::factory()->create();
        $enrollment = Enrollment::factory()->create([
            'certification_id' => $certification->id,
        ]);
        $certificate = Certificate::factory()->create([
            'enrollment_id' => $enrollment->id,
        ]);
        CertificationCoachAssignment::factory()->create([
            'user_id' => $coach->id,
            'certification_id' => $certification->id,
        ]);

        $response = $this->actingAs($coach)->get(route('certificates.download', $certificate));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertHeader('content-disposition', 'attachment; filename=certificate.file');
    }

    public function test_admin_can_download_certificate_pdf(): void
    {
        $admin = User::factory()->admin()->create();
        $certificate = Certificate::factory()->create();

        $response = $this->actingAs($admin)->get(route('certificates.download', $certificate));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertHeader('content-disposition', 'attachment; filename=certificate.file');
    }
}
