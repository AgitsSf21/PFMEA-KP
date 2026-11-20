<?php

declare(strict_types=1);

namespace App\DTO\Revision;

final class RevisionDto
{
    public function __construct(
        public string $revision,
        public string $category = 'new',
        public ?string $date = null,
        public ?string $description = null,
        public ?string $engineer = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            revision: (string) ($data['revision'] ?? ''),
            category: (string) ($data['revision_category'] ?? 'new'),
            date: isset($data['revision_date']) ? (string) $data['revision_date'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            engineer: isset($data['engineer']) ? (string) $data['engineer'] : null
        );
    }
}
