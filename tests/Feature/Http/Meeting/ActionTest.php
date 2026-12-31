<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Meeting;

use App\Enums\MeetingStatus;
use App\Models\Certification;
use App\Models\CoachAvailability;
use App\Models\Enrollment;
use App\Models\Meeting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ActionTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_student_can_view_meeting_list(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('meetings.index'));

        $response->assertOk();
        $response->assertViewIs('meeting.index');
    }

    public function test_coach_can_view_meeting_list(): void
    {
        $coach = User::factory()->coach()->create();

        $response = $this->actingAs($coach)->get(route('coach.meetings.index'));

        $response->assertOk();
        $response->assertViewIs('meeting.coach.index');
    }

    public function test_student_can_view_meeting_show_list(): void
    {
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->get(route('meetings.show', $meeting));

        $response->assertOk();
        $response->assertViewIs('meeting.show');
    }

    public function test_student_can_view_meeting_create(): void
    {
        $student = User::factory()->student()->create();
        $enrollment = Enrollment::factory()->create([
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->get(route('meetings.create', $enrollment));

        $response->assertOk();
        $response->assertViewIs('meeting.create');
    }

    public function test_student_can_view_meeting_create_fallback(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('meetings.fallback.create'));

        $response->assertOk();
        $response->assertViewIs('meeting.empty-state');
    }

    public function test_student_can_store_meeting(): void
    {
        $student = User::factory()->student()->inProgress()->create(['max_meetings' => 3]);
        $admin = User::factory()->admin()->create();
        $coach = User::factory()->coach()->inProgress()->create([
            'meeting_url' => 'https://meet.example.com/coach-room',
        ]);
        $certification = Certification::factory()->published()->create();
        $this->attachCoach($certification, $coach, $admin);
        CoachAvailability::factory()->forCoach($coach)->onDay(1)->timeRange('09:00:00', '18:00:00')->create();

        $enrollment = Enrollment::factory()->for($student, 'user')->for($certification)->learning()->create();
        $scheduledAt = now()->startOfDay()->next(Carbon::MONDAY)->setTime(10, 0); // 次の月曜 10:00(未来)

        $response = $this->actingAs($student)->post(route('meetings.store', $enrollment), [
            'scheduled_at' => $scheduledAt->format('Y-m-d\TH:i:s'),
            'topic' => '相談したい',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('meetings', [
            'student_id' => $student->id,
            'coach_id' => $coach->id,
            'enrollment_id' => $enrollment->id,
            'status' => MeetingStatus::Reserved->value,
        ]);
    }

    private function attachCoach(Certification $certification, User $coach, User $admin): void
    {
        $certification->coaches()->attach($coach->id, [
            'id' => (string) Str::ulid(),
            'assigned_by_user_id' => $admin->id,
            'assigned_at' => now(),
            'unassigned_at' => null,
        ]);
    }

    public function test_student_can_destroy_meeting(): void
    {
        $student = User::factory()->student()->create();
        $meeting = Meeting::factory()->create([
            'student_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->post(route('meetings.cancel', $meeting));

        $response->assertRedirect();
        $this->assertDatabaseHas('meetings', [
            'status' => 'canceled',
        ]);
    }

    public function test_coach_can_store_meeting_memo(): void
    {
        $coach = User::factory()->coach()->create();
        $meeting = Meeting::factory()->create([
            'coach_id' => $coach->id,
        ]);

        $memo = [
            'body' => 'test body',
        ];

        $response = $this->actingAs($coach)->put(route('coach.meetings.memo', $meeting), $memo);

        $response->assertRedirect();
        $this->assertDatabaseHas('meeting_memos', [
            'body' => 'test body',
        ]);
    }
}
