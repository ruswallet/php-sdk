<?php
declare(strict_types=1);

namespace RusWallet\Sdk\Enums;

/**
 * Mirrors App\Enums\ApplicationStatus on the RusWallet backend.
 */
enum ApplicationStatus: string
{
    case Draft = 'draft';
    case Created = 'created';
    case Submitting = 'submitting';
    case Pending = 'pending';
    case Approved = 'approved';
    case Signed = 'signed';
    case Issued = 'issued';
    case Declined = 'declined';
    case Cancelled = 'cancelled';
    case Failed = 'failed';
    case Expired = 'expired';
}
