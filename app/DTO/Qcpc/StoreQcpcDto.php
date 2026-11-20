<?php

declare(strict_types=1);

namespace App\DTO\Qcpc;

final class StoreQcpcDto
{
    public function __construct(
        public array $headerData,
        public array $detailsData = []
    ) {}

    public static function fromRequest(array $data): self
    {
        $headerKeys = [
            'pfmea_header_id', 'document_number', 'publish_date', 'page',
            'customer_name', 'part_name', 'part_number', 'model', 'line',
            'revision', 'revision_category', 'revision_description', 'revision_date'
        ];

        $headerData = [];
        foreach ($headerKeys as $key) {
            if (array_key_exists($key, $data)) {
                $headerData[$key] = $data[$key];
            }
        }

        return new self(
            headerData: $headerData,
            detailsData: $data
        );
    }
}
