<?php

namespace App\Http\Controllers\Settings;

use App\Models\User;
use App\Http\Requests\Password\UpdateRequest;
use App\UseCases\Password\UpdateAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, UpdateAction $action): RedirectResponse
    {
        $user = auth()->user();

        $action($user,$request->validated());

        return redirect()
            ->route('settings.profile.edit')
            ->with('success',"パスワードを変更しました。");
    }
}
