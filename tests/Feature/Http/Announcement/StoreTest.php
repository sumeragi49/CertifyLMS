<?php

namespace Tests\Feature\Http\Announcement;

use App\Models\Announcement;
use App\Models\Certification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoreTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;
    
    private function allStudentPayload(array $override = []): array
    {
        $announcement = Announcement::factory()->create();

        return array_merge([
            'title' => 'メンテナンスのお知らせ',
            'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
            'target_type' => 'all_students',
        ], $override);
    }

    public function test_admin_can_create_announcement_for_all_student(): void
    {
        $admin = User::factory()->admin()->create();
        $storeAnnouncement = $this->allStudentPayload();

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $storeAnnouncement);

        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'title' => 'メンテナンスのお知らせ',
            'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
            'target_type' => 'all_students',
        ]);
    }

    private function certificationPayload(array $override = []): array
    {
        $announcement = Announcement::factory()->create();
        $certification = Certification::factory()->create();

        return array_merge([
            'title' => '資格の試験日の変更のお知らせ',
            'body' => '~月~日13:00から~月~日14:00からに試験日が変更になりました。受験者は注意してください',
            'target_type' => 'certification',
            'target_certification_id' => $certification->id,
        ], $override);
    }

    public function test_admin_can_create_announcement_for_certification_student(): void
    {
        $admin = User::factory()->admin()->create();
        $storeAnnouncement = $this->certificationPayload();

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $storeAnnouncement);

        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'title' => '資格の試験日の変更のお知らせ',
            'body' => '~月~日13:00から~月~日14:00からに試験日が変更になりました。受験者は注意してください',
            'target_type' => 'certification',
        ]);
    }

    private function onlyStudentPayload(array $override = []): array
    {
        $announcement = Announcement::factory()->create();
        $student = User::factory()->create();

        return array_merge([
            'title' => '試験合格の通知',
            'body' => '受講していた資格の取得おめでとうございます。現在受講中の資格の取得も頑張ってください。',
            'target_type' => 'student',
            'target_user_id' => $student->id,
        ], $override);
    }

    public function test_admin_can_create_announcement_for_only_student(): void
    {
        $admin = User::factory()->admin()->create();
        $storeAnnouncement = $this->onlyStudentPayload();

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), $storeAnnouncement);

        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'title' => '試験合格の通知',
            'body' => '受講していた資格の取得おめでとうございます。現在受講中の資格の取得も頑張ってください。',
            'target_type' => 'student',
        ]);
    }

    public function test_required_fields_are_validated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->allStudentPayload(['title' => '']))
            ->assertSessionHasErrors('title');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->allStudentPayload(['body' => '']))
            ->assertSessionHasErrors('body');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->allStudentPayload(['target_type' => '']))
            ->assertSessionHasErrors('target_type');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->allStudentPayload(['target_type' => 'certification', 'target_certification_id' => '']))
            ->assertSessionHasErrors('target_certification_id');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), $this->allStudentPayload(['target_type' => 'student', 'target_user_id' => '']))
            ->assertSessionHasErrors('target_user_id');
    }

    public function test_coach_cannot_create_announcement(): void
    {
        $coach = User::factory()->coach()->create();

        $response = $this->actingAs($coach)->post(route('admin.announcements.store'), $this->allStudentPayload());

        $response->assertForbidden();
    }

    public function test_student_cannot_create_announcement(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->post(route('admin.announcements.store'), $this->allStudentPayload());

        $response->assertForbidden();
    }
}
