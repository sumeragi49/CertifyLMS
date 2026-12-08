<?php

declare(strict_types=1);

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateRequest;
use App\UseCases\Profile\EditAction;
use App\UseCases\Profile\UpdateAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, EditAction $action): View
    {
        $user = auth()->user();

        $data = $action($user, $request->query());

        return view('settings.profile', [
            'user' => $user,
            'tabs' => $data['tabs'],
            'activeTab' => $data['activeTab'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, UpdateAction $action): RedirectResponse
    {
        $user = auth()->user();

        $action($user, $request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', "$user->name のデータを更新しました。");
    }
}
