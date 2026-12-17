<?php

namespace App\Events\Settings;

use App\Events\Contracts\AuditableEvent;

class MailSettingsUpdated implements AuditableEvent
{
    public function __construct(
        public readonly string $host,
        public readonly int $port,
        public readonly string $encryption,
        public readonly string $fromAddress,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'settings:mail_updated';
    }

    public function auditDescription(): string
    {
        return "Memperbarui konfigurasi server SMTP ({$this->host}:{$this->port})";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => $this->encryption,
            'from_address' => $this->fromAddress,
        ];
    }
}
