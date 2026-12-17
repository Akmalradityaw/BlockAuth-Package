<?php

namespace App\Events\User;

use App\Events\Contracts\AuditableEvent;

class UsersBulkActionPerformed implements AuditableEvent
{
    public function __construct(
        public readonly string $operation,
        public readonly int $affectedCount,
        public readonly array $targetIds = [],
        public readonly ?string $targetRole = null,
        public readonly ?int $actorId = null,
    ) {}

    public function auditAction(): string
    {
        return match ($this->operation) {
            'role' => 'users:bulk_role',
            'verify' => 'users:bulk_verify',
            default => 'users:bulk_delete',
        };
    }

    public function auditDescription(): string
    {
        return match ($this->operation) {
            'role' => "Mengubah peran {$this->affectedCount} pengguna menjadi {$this->targetRole}",
            'verify' => "Memverifikasi email {$this->affectedCount} pengguna secara massal",
            default => "Menghapus {$this->affectedCount} pengguna secara massal",
        };
    }

    public function auditActorId(): ?int
    {
        return $this->actorId;
    }

    public function auditProperties(): array
    {
        return match ($this->operation) {
            'role' => [
                'target_role' => $this->targetRole,
                'affected_count' => $this->affectedCount,
            ],
            'verify' => [
                'verified_count' => $this->affectedCount,
                'user_ids' => $this->targetIds,
            ],
            default => [
                'deleted_count' => $this->affectedCount,
                'target_ids' => $this->targetIds,
            ],
        };
    }
}
