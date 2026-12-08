<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Avatar\StoreRequest;
use App\UseCases\Avatar\DestroyAction;
use App\UseCases\Avatar\StoreAction;

class AvatarController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request, StoreAction $action)
    {
        $user = auth()->user();

        $action($user, $request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', '画像を保存しました。');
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
            ->with('success', '画像を削除しました。');
    }
}
