<?php

declare(strict_types=1);

namespace App\Constants;

final class DocumentStatus
{
    public const STATUS_DRAFT = 'Draft';
    public const STATUS_ON_PROGRESS = 'On Progress';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_REJECTED = 'Rejected';

    public const APPROVAL_DRAFT = 'draft';
    public const APPROVAL_IN_PROGRESS = 'in_progress';
    public const APPROVAL_APPROVED = 'approved';
    public const APPROVAL_REJECTED = 'rejected';

    private function __construct()
    {
        // Prevent instantiation
    }
}
