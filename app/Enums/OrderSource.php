<?php

namespace App\Enums;

enum OrderSource: string
{
    case CustomerPortal = 'customer_portal';
    case WalkIn = 'walk-in';
    case Messenger = 'messenger';
    case Phone = 'phone';

    /**
     * Human-readable channel label for badges and reports.
     */
    public function label(): string
    {
        return match ($this) {
            self::CustomerPortal => 'Customer Portal',
            self::WalkIn => 'Walk-In',
            self::Messenger => 'Messenger',
            self::Phone => 'Phone',
        };
    }

    /**
     * Filament badge color for the channel.
     */
    public function color(): string
    {
        return match ($this) {
            self::CustomerPortal => 'success',
            self::WalkIn => 'info',
            self::Messenger => 'primary',
            self::Phone => 'gray',
        };
    }
}
