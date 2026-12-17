<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class SettingsRestored implements AuditableEvent
{
    public function __construct(
        public readonly string $fileName,
        public readonly int $restoredKeysCount,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'settings:restore';
    }

    public function auditDescription(): string
    {
        return "Memulihkan konfigurasi sistem dari berkas cadangan ({$this->restoredKeysCount} pengaturan diperbarui)";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'file_name' => $this->fileName,
            'restored_keys_count' => $this->restoredKeysCount,
        ];
    }
}
