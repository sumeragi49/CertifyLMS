<?php

declare(strict_types=1);

namespace App\UseCases\EnrollmentGoal;

use App\Models\EnrollmentGoal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

final class UnachieveAction
{
    public function __invoke(EnrollmentGoal $goal): EnrollmentGoal
    {
        return DB::transaction(function () use ($goal) {
            if (is_null($goal->achieved_at)) {
                abort(400, 'この学習目標はすでに未達成状態になっています。');
            }

            $goal->update([
                'achieved_at' => null,
            ]);

            return $goal->fresh();
        });
    }
}