<?php

namespace App\Events\DataPort;

use App\Events\Contracts\AuditableEvent;

class DataExported implements AuditableEvent
{
    public function __construct(
        public readonly string $entity,
        public readonly string $format,
        public readonly array $meta = [],
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return $this->entity === 'settings_backup' ? 'settings:backup' : 'users:export';
    }

    public function auditDescription(): string
    {
        return $this->entity === 'settings_backup'
            ? 'Mengunduh cadangan konfigurasi sistem (JSON)'
            : "Mengekspor data pengguna (format: {$this->format})";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return array_merge(['format' => $this->format], $this->meta);
    }
}
