<?php

namespace App\Http\Controllers\Settings;

use App\Models\User;
use App\Http\Requests\Avatar\StoreRequest;
use App\Http\Controllers\Controller;
use App\UseCases\Avatar\StoreAction;
use App\UseCases\Avatar\DestroyAction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AvatarController extends Controller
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
    public function store(StoreRequest $request, StoreAction $action)
    {
        $user = auth()->user();

        $action($user,$request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', "画像を保存しました。");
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyAction $action)
    {
        $user = auth()->user();

        $action($user);

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', "画像を削除しました。");
    }
}
