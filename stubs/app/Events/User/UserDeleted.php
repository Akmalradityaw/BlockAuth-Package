<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class UserDeleted implements AuditableEvent
{
    public function __construct(
        public readonly int $targetUserId,
        public readonly string $name,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'users:delete';
    }

    public function auditDescription(): string
    {
        return "Menghapus pengguna: {$this->name}";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'user_id' => $this->targetUserId,
        ];
    }
}
