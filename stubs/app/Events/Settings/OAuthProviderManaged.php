<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class OAuthProviderManaged implements AuditableEvent
{
    public function __construct(
        public readonly string $operation,
        public readonly string $providerId,
        public readonly ?string $providerName = null,
        public readonly ?string $driver = null,
        public readonly ?bool $isActive = null,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return "settings:oauth_provider_{$this->operation}";
    }

    public function auditDescription(): string
    {
        return match ($this->operation) {
            'created' => "Menambahkan provider OAuth baru: {$this->providerName} ({$this->providerId})",
            'updated' => "Memperbarui provider OAuth: {$this->providerName} ({$this->providerId})",
            'toggled' => "Status provider OAuth {$this->providerId} " . ($this->isActive ? 'diaktifkan' : 'dinonaktifkan'),
            default => "Menghapus provider OAuth: {$this->providerId}",
        };
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return array_filter([
            'provider_id' => $this->providerId,
            'driver' => $this->driver,
            'is_active' => $this->isActive,
        ], static fn ($v) => $v !== null);
    }
}
