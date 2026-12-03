<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coach1 = User::query()->where('email', 'coach@certify-lms.test')->first();
        $coach2 = User::query()->where('email', 'coach2@certify-lms.test')->first();

        $certifications1 = Certification::with('coaches')
                        -> whereHas(
                                'coaches',
                                fn ($q) => $q->where('user_id', $coach1->id),
                            )
                        -> pluck('id');

        $certifications2 = Certification::with('coaches')
                        -> whereHas(
                                'coaches',
                                fn ($q) => $q->where('user_id', $coach2->id),
                            )
                        -> pluck('id');

        $enrollments1 = Enrollment::query()
                           -> whereIn('certification_id', $certifications1)
                           -> get();

        $enrollments2 = Enrollment::query()
                           -> whereIn('certification_id', $certifications2)
                           -> get();


        $this->createEnrollmentNote1($coach1, $enrollments1);
        $this->createEnrollmentNote2($coach2, $enrollments2);
        $this->createEnrollmentNote3($coach1, $enrollments1);
        $this->createEnrollmentNote4($coach2, $enrollments2);
    }

    private function createEnrollmentNote1(User $coach1, $enrollments1): array
    {
        $enrollmentNotes1 = [];
        foreach ($enrollments1 as $row) {
            $enrollmentNotes1[] = EnrollmentNote::factory()
                ->state([
                    'author_id' => $coach1->id,
                    'enrollment_id' => $row->id,
                    'body' => '順調です',
                ])
                ->create();
        }

        return $enrollmentNotes1;
    }

    private function createEnrollmentNote2(User $coach2, $enrollments2): array
    {
        $enrollmentNotes2 = [];
        foreach ($enrollments2 as $row) {
            $enrollmentNotes2[] = EnrollmentNote::factory()
                ->state([
                    'author_id' => $coach2->id,
                    'enrollment_id' => $row->id,
                    'body' => '順調です',
                ])
                ->create();
        }

        return $enrollmentNotes2;
    }

    private function createEnrollmentNote3(User $coach1, $enrollments1): array
    {
        $enrollmentNotes3 = [];
        foreach ($enrollments1 as $row) {
            $enrollmentNotes3[] = EnrollmentNote::factory()
                ->state([
                    'author_id' => $coach1->id,
                    'enrollment_id' => $row->id,
                    'body' => 'かなり頑張っているようで、学習時間も申し分ないです。もしも今のままなら安定して突破できると思います。',
                ])
                ->create();
        }

        return $enrollmentNotes3;
    }

    private function createEnrollmentNote4(User $coach2, $enrollments2): array
    {
        $enrollmentNotes4 = [];
        foreach ($enrollments2 as $row) {
            $enrollmentNotes4[] = EnrollmentNote::factory()
                ->state([
                    'author_id' => $coach2->id,
                    'enrollment_id' => $row->id,
                    'body' => 'かなり頑張っているようで、学習時間も申し分ないです。もしも今のままなら安定して突破できると思います。',
                ])
                ->create();
        }

        return $enrollmentNotes4;
    }
}
