<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class ImpersonationStarted implements AuditableEvent
{
    public function __construct(
        public readonly int $impersonatorId,
        public readonly string $impersonatorName,
        public readonly string $impersonatorEmail,
        public readonly int $targetUserId,
        public readonly string $targetName,
        public readonly string $targetEmail,
    ) {}

    public function auditAction(): string
    {
        return 'user:impersonate_start';
    }

    public function auditDescription(): string
    {
        return "SuperAdmin {$this->impersonatorName} ({$this->impersonatorEmail}) memulai impersonasi sebagai {$this->targetName} ({$this->targetEmail})";
    }

    public function auditActorId(): ?int
    {
        return $this->targetUserId;
    }

    public function auditProperties(): array
    {
        return [
            'impersonator_id' => $this->impersonatorId,
            'target_id' => $this->targetUserId,
        ];
    }
}
