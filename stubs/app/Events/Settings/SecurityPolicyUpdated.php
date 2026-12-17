<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class SecurityPolicyUpdated implements AuditableEvent
{
    public function __construct(
        public readonly int $minLength,
        public readonly int $maxLoginAttempts,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'settings:security_updated';
    }

    public function auditDescription(): string
    {
        return 'Memperbarui kebijakan keamanan kata sandi dan brute force throttling';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'min_length' => $this->minLength,
            'max_login_attempts' => $this->maxLoginAttempts,
        ];
    }
}
