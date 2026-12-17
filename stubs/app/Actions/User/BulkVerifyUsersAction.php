<?php

namespace App\Actions\User;

use App\Events\User\UsersBulkActionPerformed;
use App\Models\User;

class BulkVerifyUsersAction
{
    public function execute(array $userIds): int
    {
        $count = User::whereIn('id', $userIds)
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);

        event(new UsersBulkActionPerformed(
            operation: 'verify',
            affectedCount: $count,
            targetIds: $userIds,
        ));

        return $count;
    }
}

