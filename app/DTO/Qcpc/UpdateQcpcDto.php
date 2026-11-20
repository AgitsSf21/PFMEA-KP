<?php

declare(strict_types=1);

namespace App\DTO\Qcpc;

final class UpdateQcpcDto
{
    public function __construct(
        public array $headerData = [],
        public array $details = [],
        public array $newDetails = [],
        public ?int $picaId = null,
        public ?string $revisionDescription = null,
        public ?string $revisionDate = null,
        public bool $replaceAllDetails = false
    ) {}

    public static function fromRequest(array $data): self
    {
        $headerKeys = [
            'document_number', 'publish_date', 'page', 'customer_name',
            'part_name', 'part_number', 'model', 'line',
            'revision', 'revision_category', 'revision_description'
        ];

        $headerData = [];
        foreach ($headerKeys as $key) {
            if (array_key_exists($key, $data)) {
                $headerData[$key] = $data[$key];
            }
        }

        return new self(
            headerData: $headerData,
            details: (array) ($data['details'] ?? []),
            newDetails: (array) ($data['new_details'] ?? []),
            picaId: isset($data['pica_id']) && $data['pica_id'] !== '' ? (int) $data['pica_id'] : null,
            revisionDescription: $data['revision_description'] ?? null,
            revisionDate: $data['revision_date'] ?? null,
            replaceAllDetails: !empty($data['replace_all_details'])
        );
    }
}
