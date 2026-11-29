<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentGoalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = User::query()
            ->where('role', UserRole::Student->value)
            ->orderBy('created_at')
            ->first();

        if ($student === null) {
            $this->command?->warn('UserSeeder: 受講生 User が存在しません。先に UserSeeder を実行してください。');

            return;
        }

        $enrollment = enrollment::query()
                           -> where('user_id', $student->id)
                           -> where('status', 'learning')
                           -> first();

        if (empty($enrollment)) {
            $this->command?->warn('EnrollmentSeeder: 受講登録が存在しません。先に EnrollmentSeeder を実行してください。');

            return;
        }

        $this->createEnrollmentGoal($student, $enrollment);
    }

    private function createEnrollmentGoal(User $student, $enrollment): array
    {
        $data = [
            [
                'title' => 'セクション1の終了',
                'target_date' => now()->subMonths(1)->format('Y-m-d'),
                'description' => "目標は1か月以内です。テストでは6割を目指します。",
                'archived_at' => now()->subDays(15),
            ],
            [
                'title' => 'セクション2の終了',
                'target_date' => now()->subDays(21)->format('Y-m-d'),
                'description' => "目標は3週間以内です。テストでは6割を目指します。",
                'archived_at' => null,
            ],
            [
                'title' => 'セクション3の終了',
                'target_date' => now()->subDays(14)->format('Y-m-d'),
                'description' => "目標は2か月以内です。テストでは8割を目指します。",
                'archived_at' => null,
            ],
            [
                'title' => 'セクション4の終了',
                'target_date' => now()->subDays(7)->format('Y-m-d'),
                'description' => "目標は1週間以内です。テストでは9割を目指します。",
                'archived_at' => null,
            ],
            [
                'title' => 'セクション5の終了',
                'target_date' => now()->addDays(7)->format('Y-m-d'),
                'description' => "目標は3週間以内です。テストでは6割を目指します。",
                'archived_at' => null,
            ],
        ];

        $enrollmentGoals = [];
        foreach ($data as $row) {
            $enrollmentGoals[] = EnrollmentGoal::factory()
                ->state([
                    'user_id' => $student->id,
                    'enrollment_id' => $enrollment->id,
                    'title' => $row['title'],
                    'target_date' => $row['target_date'],
                    'description' => $row['description'],
                    'archived_at' => $row['archived_at'],
                ])
                ->create();
        }

        return $enrollmentGoals;
    }
}
