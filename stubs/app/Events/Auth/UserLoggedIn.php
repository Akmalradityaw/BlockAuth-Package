<?php

namespace App\Events\Auth;

use App\Events\Contracts\AuditableEvent;

class UserLoggedIn implements AuditableEvent
{
    public function __construct(
        public readonly int $userId,
        public readonly string $method = 'password',
        public readonly ?string $email = null,
        public readonly ?string $provider = null,
        public readonly ?string $driver = null,
    ) {}

    public function auditAction(): string
    {
        return $this->method === 'magic_link' ? 'auth:login_magic_link' : 'auth:login';
    }

    public function auditDescription(): string
    {
        return match ($this->method) {
            'oauth' => 'Berhasil masuk ke sistem via ' . ucfirst((string) $this->provider),
            'totp' => 'Berhasil masuk ke sistem via 2FA TOTP',
            'recovery_code' => 'Berhasil masuk ke sistem via kode pemulihan darurat 2FA',
            'magic_link' => "Pengguna ({$this->email}) berhasil login melalui Magic Link",
            default => 'Berhasil masuk ke sistem',
        };
    }

    public function auditActorId(): ?int
    {
        return $this->userId;
    }

    public function auditProperties(): array
    {
        return array_filter([
            'method' => $this->method !== 'password' && $this->method !== 'magic_link' ? $this->method : null,
            'provider' => $this->provider,
            'driver' => $this->driver,
            'email' => $this->email,
            'user_id' => $this->method === 'magic_link' ? $this->userId : null,
        ], static fn ($v) => $v !== null);
    }
}
