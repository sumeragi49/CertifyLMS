<?php

namespace Database\Seeders;

use App\Enums\AnnouncementTargetType;
use App\Models\User;
use App\Models\Certification;
use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()
              -> where('email', 'admin@certify-lms.test')
              ->first();

        $allStudents = User::query()
                 -> where('role', 'student')
                 -> get();

        $targetCertification = Certification::query()
                            -> where('name', '基本情報技術者試験')
                            -> first();

        $certificationStudent = User::query()
                             -> with('enrollments')
                             -> whereHas('enrollments',
                                    fn ($q) => $q->where('certification_id', $targetCertification->id),
                                )
                             -> get();

        $targetStudent = User::query()
                      -> where('email', 'student@certify-lms.test')
                      -> first();

        $this->createAllStudentAnnouncement($admin, $allStudents);
        $this->createCertificationAnnouncement($admin, $targetCertification, $certificationStudent);
        $this->createOnlyUserAnnouncement($admin, $targetStudent);
    }

    private function createAllStudentAnnouncement(User $admin, $allStudents): array
    {
        $allStudentAnnouncement [] = Announcement::factory()
                ->state([
                    'title' => 'メンテナンスのお知らせ',
                    'body' => '~月~日01:00から~月~日06:00までメンテナンスのため本アプリケーションが使えません。',
                    'target_type' => AnnouncementTargetType::AllStudents->value,
                    'dispatched_count' => $allStudents->count(),
                    'dispatched_at' => now(),
                    'dispatcher_id' => $admin->id,
                ])
                ->create();

        return $allStudentAnnouncement;
    }

    private function createCertificationAnnouncement(User $admin, $targetCertification, $certificationStudents): array
    {
        $certificationAnnouncement [] = Announcement::factory()
                ->state([
                    'title' => '資格の試験日の変更のお知らせ',
                    'body' => '~月~日13:00から~月~日14:00からに試験日が変更になりました。受験者は注意してください',
                    'target_type' => AnnouncementTargetType::Certification->value,
                    'target_certification_id' => $targetCertification->id,
                    'dispatched_count' => $certificationStudents->count(),
                    'dispatched_at' => now(),
                    'dispatcher_id' => $admin->id,
                ])
                ->create();

        return $certificationAnnouncement;
    }

    private function createOnlyUserAnnouncement(User $admin, $targetStudent): array
    {
        $onlyUserAnnouncement [] = Announcement::factory()
                ->state([
                    'title' => '試験合格の通知',
                    'body' => '受講していた資格の取得おめでとうございます。現在受講中の資格の取得も頑張ってください。',
                    'target_type' => AnnouncementTargetType::User->value,
                    'target_user_id' => $targetStudent->id,
                    'dispatched_count' => 1,
                    'dispatched_at' => now(),
                    'dispatcher_id' => $admin->id,
                ])
                ->create();

        return $onlyUserAnnouncement;
    }
}
