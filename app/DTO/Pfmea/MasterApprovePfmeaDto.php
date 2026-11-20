<?php

declare(strict_types=1);

namespace App\DTO\Pfmea;

final class MasterApprovePfmeaDto
{
    public function __construct(
        public ?string $notes = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            notes: isset($data['notes']) ? (string) $data['notes'] : null
        );
    }
}
