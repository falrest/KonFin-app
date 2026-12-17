<?php

namespace App\Enums;

enum TransactionType: string
{
    case Income = 'masuk';
    case Expense = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::Income => 'Pemasukan',
            self::Expense => 'Pengeluaran',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
