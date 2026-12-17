<?php

namespace App\Actions\Auth;

use App\Events\Auth\MagicLinkSent;
use App\Models\User;
use App\Notifications\MagicLinkNotification;

class SendMagicLinkAction
{
    public function execute(string $email): bool
    {
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->notify(new MagicLinkNotification());

            event(new MagicLinkSent($user->id, $user->email));
        }

        return true;
    }
}

