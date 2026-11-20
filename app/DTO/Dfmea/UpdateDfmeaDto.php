<?php

declare(strict_types=1);

namespace App\DTO\Dfmea;

final class UpdateDfmeaDto
{
    public function __construct(
        public array $headerData = [],
        public array $details = [],
        public array $newDetails = [],
        public ?int $picaId = null,
        public ?string $from = null,
        public ?string $revisionDescription = null,
        public bool $replaceAllDetails = false
    ) {}

    public static function fromRequest(array $data): self
    {
        $headerKeys = [
            'document_number', 'publish_date', 'revision', 'revision_description',
            'revision_category', 'customer_name', 'part_name', 'part_number',
            'model', 'responsible_engineer',
        ];

        $headerData = [];
        foreach ($headerKeys as $key) {
            if (array_key_exists($key, $data)) {
                $headerData[$key] = $data[$key];
            }
        }

        return new self(
            headerData: $headerData,
            details: isset($data['details']) && is_array($data['details']) ? $data['details'] : [],
            newDetails: isset($data['new_details']) && is_array($data['new_details']) ? $data['new_details'] : [],
            picaId: !empty($data['pica_id']) ? (int) $data['pica_id'] : null,
            from: isset($data['from']) ? (string) $data['from'] : null,
            revisionDescription: isset($data['revision_description']) ? (string) $data['revision_description'] : null,
            replaceAllDetails: !empty($data['replace_all_details'])
        );
    }
}
