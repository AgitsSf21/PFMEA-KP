<?php

declare(strict_types=1);

namespace App\DTO\Dfmea;

final class StoreDfmeaDto
{
    public function __construct(
        public string $customerName,
        public string $partName,
        public string $partNumber,
        public string $model,
        public string $responsibleEngineer,
        public ?string $publishDate = null,
        public ?string $documentNumber = null,
        public ?string $revision = null,
        public ?string $revisionDescription = null,
        public ?string $revisionCategory = null,
        public ?string $revisionDate = null,
        public array $details = []
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            customerName: trim((string) ($data['customer_name'] ?? '')),
            partName: trim((string) ($data['part_name'] ?? '')),
            partNumber: trim((string) ($data['part_number'] ?? '')),
            model: trim((string) ($data['model'] ?? '')),
            responsibleEngineer: trim((string) ($data['responsible_engineer'] ?? '')),
            publishDate: !empty($data['publish_date']) ? (string) $data['publish_date'] : null,
            documentNumber: !empty($data['document_number']) ? (string) $data['document_number'] : null,
            revision: !empty($data['revision']) ? (string) $data['revision'] : null,
            revisionDescription: !empty($data['revision_description']) ? (string) $data['revision_description'] : null,
            revisionCategory: !empty($data['revision_category']) ? (string) $data['revision_category'] : 'new',
            revisionDate: !empty($data['revision_date']) ? (string) $data['revision_date'] : null,
            details: $data
        );
    }
}
