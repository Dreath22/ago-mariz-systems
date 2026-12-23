<?php

namespace App\Enums;

enum BatchStatus: string
{
    case Active = 'active';
    case ExpiringSoon = 'expiring_soon';
    case Expired = 'expired';
    case Depleted = 'depleted';

    /**
     * Human-readable status label for badges and reports.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::ExpiringSoon => 'Expiring Soon',
            self::Expired => 'Expired',
            self::Depleted => 'Depleted',
        };
    }

    /**
     * Filament badge color for the status.
     */
    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::ExpiringSoon => 'warning',
            self::Expired => 'danger',
            self::Depleted => 'gray',
        };
    }
}
