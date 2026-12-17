<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class ImpersonationStopped implements AuditableEvent
{
    public function __construct(
        public readonly int $impersonatorId,
        public readonly string $impersonatorName,
        public readonly ?int $targetUserId = null,
        public readonly ?string $targetName = null,
    ) {}

    public function auditAction(): string
    {
        return 'user:impersonate_stop';
    }

    public function auditDescription(): string
    {
        return "SuperAdmin {$this->impersonatorName} mengakhiri impersonasi atas {$this->targetName}.";
    }

    public function auditActorId(): ?int
    {
        return $this->impersonatorId;
    }

    public function auditProperties(): array
    {
        return [
            'impersonator_id' => $this->impersonatorId,
            'target_id' => $this->targetUserId,
        ];
    }
}
