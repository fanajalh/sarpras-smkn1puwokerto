<?php

namespace App\Support;

class SimasFormat
{
    public static function rupiah(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'Rp '.number_format($value, 0, ',', '.');
    }

    public static function rupiahCompact(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        if ($value >= 1_000_000_000) {
            return 'Rp '.number_format($value / 1_000_000_000, 2, ',', '.').' M';
        }

        if ($value >= 1_000_000) {
            return 'Rp '.number_format($value / 1_000_000, 1, ',', '.').' Jt';
        }

        return self::rupiah($value);
    }
}
