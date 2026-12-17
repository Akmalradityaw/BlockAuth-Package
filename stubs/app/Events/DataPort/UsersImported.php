<?php

namespace App\Events\DataPort;

use App\Events\Contracts\AuditableEvent;

class UsersImported implements AuditableEvent
{
    public function __construct(
        public readonly int $importedCount,
        public readonly int $skippedCount,
        public readonly string $fileName,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return 'users:import';
    }

    public function auditDescription(): string
    {
        return "Mengimpor {$this->importedCount} pengguna dari berkas {$this->fileName}";
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return [
            'imported_count' => $this->importedCount,
            'skipped_count' => $this->skippedCount,
            'file_name' => $this->fileName,
        ];
    }
}
