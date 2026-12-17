<?php

namespace App\Events\Auth;

use App\Events\Contracts\AuditableEvent;

class UserLockedOut implements AuditableEvent
{
    public function __construct(
        public readonly string $email,
        public readonly int $availableInSeconds,
    ) {}

    public function auditAction(): string
    {
        return 'auth:lockout';
    }

    public function auditDescription(): string
    {
        return 'Percobaan masuk dibatasi karena melebihi batas percobaan';
    }

    public function auditActorId(): ?int
    {
        return null;
    }

    public function auditProperties(): array
    {
        return [
            'email' => $this->email,
            'available_in_seconds' => $this->availableInSeconds,
        ];
    }
}
