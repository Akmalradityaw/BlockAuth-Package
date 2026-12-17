<?php

namespace App\Events\Profile;

use App\Events\Contracts\AuditableEvent;

class AccountDeleted implements AuditableEvent
{
    public function __construct(
        public readonly int $userId,
        public readonly string $email,
    ) {}

    public function auditAction(): string
    {
        return 'account:delete';
    }

    public function auditDescription(): string
    {
        return 'Menghapus akun mandiri secara permanen';
    }

    public function auditActorId(): ?int
    {
        return $this->userId;
    }

    public function auditProperties(): array
    {
        return [
            'user_id' => $this->userId,
            'email' => $this->email,
        ];
    }
}
