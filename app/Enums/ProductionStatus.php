<?php

namespace App\Enums;

enum ProductionStatus: string
{
    case Draft = 'belum_dikirim';
    case Pending = 'menunggu';
    case Verified = 'terverifikasi';
    case Rejected = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Belum dikirim',
            self::Pending => 'Menunggu',
            self::Verified => 'Terverifikasi',
            self::Rejected => 'Ditolak',
        };
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
