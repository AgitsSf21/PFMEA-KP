<?php

declare(strict_types=1);

namespace App\Constants;

final class ApprovalStatus
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    private function __construct()
    {
        // Prevent instantiation
    }
}
