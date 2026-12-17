<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class RolePermissionsSynced implements AuditableEvent
{
    public function __construct(
        public readonly int $rolesCount,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'roles:permissions_updated';
    }

    public function auditDescription(): string
    {
        return 'Memperbarui matriks hak akses dan izin peran sistem';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return ['roles_count' => $this->rolesCount];
    }
}
