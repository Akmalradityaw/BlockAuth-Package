<?php

namespace App\Events\Profile;

use App\Events\Contracts\AuditableEvent;

class TwoFactorStateChanged implements AuditableEvent
{
    public function __construct(
        public readonly ?int $actorId = null,
        public readonly string $change = 'enabled',
    ) {}

    public function auditAction(): string
    {
        return match ($this->change) {
            'disabled' => 'auth:2fa_disabled',
            'recovery_codes_regenerated' => 'auth:2fa_regenerate_codes',
            default => 'auth:2fa_enabled',
        };
    }

    public function auditDescription(): string
    {
        return match ($this->change) {
            'disabled' => 'Menonaktifkan autentikasi dua faktor (2FA) pada akun',
            'recovery_codes_regenerated' => 'Memperbarui kode pemulihan darurat 2FA akun',
            default => 'Mengaktifkan autentikasi dua faktor (2FA)',
        };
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
