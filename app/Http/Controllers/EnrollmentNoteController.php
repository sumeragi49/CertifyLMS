<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EnrollmentNote\StoreRequest;
use App\Http\Requests\EnrollmentNote\UpdateRequest;
use App\Models\Enrollment;
use App\Models\EnrollmentNote;
use App\UseCases\EnrollmentNote\DestroyAction;
use App\UseCases\EnrollmentNote\StoreAction;
use App\UseCases\EnrollmentNote\UpdateAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EnrollmentNoteController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, Enrollment $enrollment, StoreAction $action): RedirectResponse
    {
        $note = $action($request->user(), $request->validated(), $enrollment);

        return redirect()
            ->route('enrollments.show', $note['enrollment_id'])
            ->with('success', '新規のコーチメモを作成しました。');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EnrollmentNote $note): View
    {
        $this->authorize('update', $note);

        return view('enrollment-note.edit', [
            'note' => $note,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, EnrollmentNote $note, UpdateAction $action): RedirectResponse
    {
        $action($note, $request->validated());

        return redirect()
            ->route('enrollments.show', $note['enrollment_id'])
            ->with('success', 'コーチメモを更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EnrollmentNote $note, DestroyAction $action): RedirectResponse
    {
        $this->authorize('delete', $note);

        $action($note);

        return redirect()
            ->route('enrollments.show', $note['enrollment_id'])
            ->with('success', 'コーチメモを削除しました。');
    }
}
