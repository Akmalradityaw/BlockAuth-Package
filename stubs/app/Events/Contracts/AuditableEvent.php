<?php

namespace App\Events\Contracts;

interface AuditableEvent
{
    public function auditAction(): string;

    public function auditDescription(): string;

    public function auditActorId(): ?int;

    public function auditProperties(): array;
}
