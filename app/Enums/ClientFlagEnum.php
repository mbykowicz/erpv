<?php

namespace App\Enums;

enum ClientFlagEnum: string
{
    case PAYMENT_OVERDUE = 'payment_overdue';
    case WARNING = 'warning';
    case WARRANTY_LOSS = 'warranty_loss';

    public function label(): string
    {
        return match ($this) {
            self::PAYMENT_OVERDUE => 'Payment Overdue',
            self::WARNING => 'Warning',
            self::WARRANTY_LOSS => 'Warranty Loss',
        };
    }

    public static function values(): array
    {
        return array_map(fn (self $flag) => $flag->value, self::cases());
    }

    public static function options(): array
    {
        return array_map(fn (self $flag) => [
            'value' => $flag->value,
            'label' => $flag->label(),
        ], self::cases());
    }
}
