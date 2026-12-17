<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class ModuleFeaturesUpdated implements AuditableEvent
{
    public function __construct(
        public readonly ?string $appName,
        public readonly string $appLogoUrl,
        public readonly array $features,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'settings:ui_modules_updated';
    }

    public function auditDescription(): string
    {
        return 'Memperbarui branding antarmuka dan modul halaman sistem';
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'app_name' => $this->appName,
            'app_logo_url' => $this->appLogoUrl,
            'features' => $this->features,
        ];
    }
}
