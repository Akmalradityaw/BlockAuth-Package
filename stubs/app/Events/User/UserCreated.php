<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class UserCreated implements AuditableEvent
{
    public function __construct(
        public readonly int $targetUserId,
        public readonly string $name,
        public readonly string $email,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'users:create';
    }

    public function auditDescription(): string
    {
        return "Menambahkan pengguna baru: {$this->name}";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'user_id' => $this->targetUserId,
            'email' => $this->email,
        ];
    }
}
