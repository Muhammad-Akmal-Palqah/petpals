<?php

namespace App\Services;

class KalkulatorBiaya
{
    public const BIAYA_LAYANAN_DEFAULT = 5000.00;
    public const PERSENTASE_KOMISI = 0.10; // 10% (rentang SRS 5% - 10%)

    public static function hitungTotal(float $tarifHarian, int $durasiHari, float $biayaLayanan = self::BIAYA_LAYANAN_DEFAULT): float
    {
        return round(($tarifHarian * max(1, $durasiHari)) + $biayaLayanan, 2);
    }

    public static function hitungKomisi(float $totalBiaya): float
    {
        return round($totalBiaya * self::PERSENTASE_KOMISI, 2);
    }
}