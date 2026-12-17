<?php

namespace App\Actions\User;

use App\Events\User\ImpersonationStopped;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StopImpersonationAction
{
    public function execute(): User
    {
        $impersonatorId = session('impersonator_id');

        if (! $impersonatorId) {
            throw ValidationException::withMessages([
                'session' => ['Tidak ada sesi impersonasi yang sedang aktif.'],
            ]);
        }

        $impersonator = User::findOrFail($impersonatorId);
        $target = Auth::user();

        session()->forget('impersonator_id');

        Auth::login($impersonator);

        event(new ImpersonationStopped(
            impersonatorId: $impersonator->id,
            impersonatorName: $impersonator->name,
            targetUserId: $target?->id,
            targetName: $target?->name,
        ));

        return $impersonator;
    }
}

