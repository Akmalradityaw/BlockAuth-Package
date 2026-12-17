<?php

namespace App\Listeners\Audit;

use App\Events\Contracts\AuditableEvent;
use App\Models\AuditLog;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class RecordAuditLogListener implements ShouldHandleEventsAfterCommit
{
    public bool $afterCommit = true;

    public function handle(AuditableEvent $event): void
    {
        AuditLog::record(
            $event->auditAction(),
            $event->auditDescription(),
            $event->auditProperties() ?: null,
            $event->auditActorId()
        );
    }
}
