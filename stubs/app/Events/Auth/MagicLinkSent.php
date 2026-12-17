<?php

namespace App\Events\Auth;

use App\Events\Contracts\AuditableEvent;

class MagicLinkSent implements AuditableEvent
{
    public function __construct(
        public readonly int $userId,
        public readonly string $email,
    ) {}

    public function auditAction(): string
    {
        return 'auth:magic_link_sent';
    }

    public function auditDescription(): string
    {
        return "Tautan login Magic Link dikirimkan ke {$this->email}";
    }

    public function auditActorId(): ?int
    {
        return $this->userId;
    }

    public function auditProperties(): array
    {
        return ['user_id' => $this->userId];
    }
}
