<?php

declare(strict_types=1);

namespace App\DTO\Pica;

final class PicaApprovalActionDto
{
    public function __construct(
        public string $action,
        public ?string $notes = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            action: (string) ($data['action'] ?? ''),
            notes: isset($data['notes']) ? (string) $data['notes'] : null
        );
    }
}
