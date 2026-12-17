<?php

namespace App\Support;

use App\Models\AuditLog;

class AuditLogQuery
{
    public static function distinctActions(): array
    {
        return AuditLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action')
            ->values()
            ->all();
    }

    public static function totalCount(): int
    {
        return AuditLog::count();
    }
}
