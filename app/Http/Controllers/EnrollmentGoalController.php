<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentGoal;
use App\Http\Requests\EnrollmentGoal\StoreRequest;
use App\Http\Requests\EnrollmentGoal\UpdateRequest;
use App\UseCases\EnrollmentGoal\StoreAction;
use App\UseCases\EnrollmentGoal\UpdateAction;
use App\UseCases\EnrollmentGoal\DestroyAction;
use App\UseCases\EnrollmentGoal\AchieveAction;
use App\UseCases\EnrollmentGoal\UnachieveAction;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EnrollmentGoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, Enrollment $enrollment, StoreAction $action): RedirectResponse
    {
        $goal = $action($request->user(),$request->validated(),$enrollment);

        return redirect()
            ->route('enrollments.show', $goal['enrollment_id'])
            ->with('success', "学習目標を作成しました。");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EnrollmentGoal $goal): View
    {
        $this->authorize('update', $goal);

        return view('enrollment-goal.edit', [
            'goal' => $goal,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnrollmentGoal $goal, UpdateRequest $request, UpdateAction $action)
    {
        $action($goal,$request->validated());

        return redirect()
            ->route('enrollments.show', $goal['enrollment_id'])
            ->with('success', "学習目標を更新しました。");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EnrollmentGoal $goal, DestroyAction $action)
    {
        $this->authorize('delete', $goal);

        $action($goal);

        return redirect()
            ->route('enrollments.show', $goal['enrollment_id'])
            ->with('success', "学習目標を削除しました。");
    }

    public function markAchieve(User $student, EnrollmentGoal $goal, AchieveAction $action): RedirectResponse
    {
        $this->authorize('markAchieved', $goal);

        try {
            $action($goal, $student);

            return redirect()
                ->route('enrollments.show', $goal['enrollment_id'])
                ->with('success', "学習目標を達成状態にしました。");
        } catch (\Exception $e) {
            return redirect()
            -> route('enrollments.show', $goal['enrollment_id'])
                ->with('error', "学習目標は既に達成状態にです。");
        }
    }
    
    public function unmarkAchieve(User $student, EnrollmentGoal $goal, UnachieveAction $action): RedirectResponse
    {
        $this->authorize('unmarkAchieved', $goal);

        try {
            $action($goal, $student);

            return redirect()
                ->route('enrollments.show', $goal['enrollment_id'])
                ->with('success', "学習目標を未達成状態にしました。");
        } catch (\Exception $e) {
            return redirect()
            -> route('enrollments.show', $goal['enrollment_id'])
                ->with('error', "学習目標は既に未達成状態にです。");
        }
    }
}
