<?php

namespace App\Events\Profile;

use App\Events\Contracts\AuditableEvent;

class SessionRevoked implements AuditableEvent
{
    public function __construct(
        public readonly ?int $actorId = null,
        public readonly string $mode = 'single',
        public readonly ?string $sessionId = null,
    ) {}

    public function auditAction(): string
    {
        return $this->mode === 'others' ? 'session:revoke_others' : 'session:destroy';
    }

    public function auditDescription(): string
    {
        return $this->mode === 'others'
            ? 'Mencabut seluruh sesi perangkat lain'
            : 'Mencabut satu sesi perangkat aktif';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return $this->sessionId !== null ? ['session_id' => $this->sessionId] : [];
    }
}
