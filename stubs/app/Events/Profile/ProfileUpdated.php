<?php

namespace App\Events\Profile;

use App\Events\Contracts\AuditableEvent;

class ProfileUpdated implements AuditableEvent
{
    public function __construct(
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'profile:update';
    }

    public function auditDescription(): string
    {
        return 'Memperbarui data teks profil akun';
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
