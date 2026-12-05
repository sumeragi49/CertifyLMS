<?php

namespace App\Http\Controllers;

use App\Http\Requests\Announcement\IndexRequest;
use App\Http\Requests\Announcement\StoreRequest;
use App\Models\Announcement;
use App\Models\Certification;
use App\Models\User;
use App\UseCases\Announcement\IndexAction;
use App\UseCases\Announcement\CreateAction;
use App\UseCases\Announcement\StoreAction;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request, IndexAction $action): View
    {
        $this->authorize('viewAny', Announcement::class);

        $validated = $request->validated();

        $result = $action($request->user(), $validated);

        return view('announcement.management.index', [
            'announcements' => $result['announcements'],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CreateAction $action): View
    {
        $this->authorize('create', Announcement::class);

        $result = $action();

        return view('announcement.management.create', [
            'students' => $result['students'],
            'certifications' => $result['certifications'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, StoreAction $action): RedirectResponse
    {
        $announcement = $action($request->user(), $request->validated());

        return redirect()
            -> route('admin.announcements.show',$announcement)
            -> with('success', "アナウンスを作成しました。");
    }

    /**
     * Display the specified resource.
     */
    public function show(Announcement $announcement): View
    {
        $this->authorize('view', $announcement);

        return view('announcement.management.show', [
            'announcement' => $announcement,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Announcement $announcement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Announcement $announcement)
    {
        //
    }
}
