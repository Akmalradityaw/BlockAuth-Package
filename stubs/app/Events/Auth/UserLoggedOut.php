<?php

namespace App\Events\Auth;

use App\Events\Contracts\AuditableEvent;

class UserLoggedOut implements AuditableEvent
{
    public function __construct(
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'auth:logout';
    }

    public function auditDescription(): string
    {
        return 'Keluar dari sesi sistem';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [];
    }
}
