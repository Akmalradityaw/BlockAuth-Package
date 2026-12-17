<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class GeneralSettingsUpdated implements AuditableEvent
{
    public function __construct(
        public readonly string $setting,
        public readonly array $payload,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return $this->setting === 'maintenance' ? 'settings:maintenance' : 'settings:banner';
    }

    public function auditDescription(): string
    {
        if ($this->setting === 'maintenance') {
            return ! empty($this->payload['maintenance'])
                ? 'Mengaktifkan mode pemeliharaan sistem'
                : 'Menonaktifkan mode pemeliharaan sistem';
        }

        return 'Memperbarui pesan banner siaran sistem';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return $this->payload;
    }
}
