<?php

namespace App\Http\Controllers\Profile;

use App\Actions\Profile\UpdateUserPasswordAction;
use App\Events\Profile\PasswordChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdatePasswordRequest;

class PasswordController extends Controller
{
    public function update(UpdatePasswordRequest $request, UpdateUserPasswordAction $action)
    {
        $action->execute($request->user(), $request->validated()['password']);

        event(new PasswordChanged($request->user()?->id));

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}

