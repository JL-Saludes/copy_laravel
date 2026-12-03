<?php

namespace App\Enum;

enum ApplicationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Approved = 'approved';
    case Rejected = 'rejected';

    /**
     * Text shown to the user.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
        };
    }


/**
 * Bootstrap theme color used for the badge.
 */
    public function color(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Submitted => 'primary',
            self::UnderReview => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
        };
    }

    /**
 * Statuses an admin may set.
 */
    public static function reviewOptions(): array
    {
        return [
            self::UnderReview,
            self::Approved,
            self::Rejected,
        ];
    }

    }
