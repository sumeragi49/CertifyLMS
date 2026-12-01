<?php

namespace App\Http\Controllers\Settings;

use App\Models\User;
use App\Http\Requests\Profile\UpdateRequest;
use App\Http\Controllers\Controller;
use App\UseCases\Profile\EditAction;
use App\UseCases\Profile\UpdateAction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(request $request, EditAction $action): View
    {
        $user = auth()->user();

        $data = $action($user,$request->query());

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

        $action($user,$request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success', "$user->name のデータを更新しました。");
    }
}
