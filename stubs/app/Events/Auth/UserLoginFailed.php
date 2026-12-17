<?php

namespace App\Events\Auth;

use App\Events\Contracts\AuditableEvent;

class UserLoginFailed implements AuditableEvent
{
    public function __construct(
        public readonly string $reason = 'credentials',
        public readonly ?string $email = null,
        public readonly ?int $userId = null,
    ) {}

    public function auditAction(): string
    {
        return $this->reason === 'credentials' ? 'auth:failed' : 'auth:2fa_failed';
    }

    public function auditDescription(): string
    {
        return match ($this->reason) {
            '2fa_totp' => 'Gagal memverifikasi kode 2FA Authenticator saat login',
            '2fa_recovery' => 'Gagal memverifikasi kode pemulihan darurat saat login',
            default => 'Percobaan masuk gagal: kredensial tidak cocok',
        };
    }

    public function auditActorId(): ?int
    {
        return $this->userId;
    }

    public function auditProperties(): array
    {
        return $this->email !== null ? ['email' => $this->email] : [];
    }
}
