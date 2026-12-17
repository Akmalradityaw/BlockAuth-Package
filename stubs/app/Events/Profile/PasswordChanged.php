<?php

namespace App\Events\Profile;

use App\Events\Contracts\AuditableEvent;

class PasswordChanged implements AuditableEvent
{
    public function __construct(
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'password:change';
    }

    public function auditDescription(): string
    {
        return 'Memperbarui kata sandi akun';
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
