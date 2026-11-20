<?php

declare(strict_types=1);

namespace App\DTO\Pfmea;

final class MasterRejectPfmeaDto
{
    public function __construct(
        public string $notes
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            notes: (string) ($data['notes'] ?? '')
        );
    }
}
