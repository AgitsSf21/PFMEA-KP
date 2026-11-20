<?php

declare(strict_types=1);

namespace App\DTO\Pfmea;

final class UpdatePfmeaDto
{
    public function __construct(
        public array $headerData,
        public array $processes = [],
        public array $failures = [],
        public ?int $picaId = null,
        public ?string $revisionDescription = null
    ) {}

    public static function fromRequest(array $data): self
    {
        $headerKeys = [
            'company_name', 'plant_location', 'customer_name', 'model_year',
            'subject', 'pfmea_start', 'pfmea_revision', 'revision',
            'revision_description', 'revision_category', 'cross_functional',
            'pfmea_number', 'process_responsibility', 'confidentiality_level',
        ];

        $headerData = [];
        foreach ($headerKeys as $key) {
            if (array_key_exists($key, $data)) {
                $headerData[$key] = $data[$key];
            }
        }

        return new self(
            headerData: $headerData,
            processes: $data,
            failures: $data,
            picaId: !empty($data['pica_id']) ? (int) $data['pica_id'] : null,
            revisionDescription: isset($data['revision_description']) ? (string) $data['revision_description'] : null
        );
    }
}
