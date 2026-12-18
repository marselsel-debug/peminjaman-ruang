<?php

namespace App\Support;

class JamOperasional
{
    public const BUKA = '08:00';
    public const TUTUP = '22:00';
    public const DURASI_MINIMAL = 30; // menit

    /** "08:30" -> 510 */
    public static function menit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', substr($jam, 0, 5)));

        return $h * 60 + $m;
    }

    /** Kembalikan [field, pesan] bila melanggar aturan, atau null bila valid. */
    public static function periksa(string $mulai, string $selesai): ?array
    {
        if (self::menit($mulai) < self::menit(self::BUKA) || self::menit($selesai) > self::menit(self::TUTUP)) {
            return ['jam_mulai', 'Peminjaman hanya dapat dilakukan pada pukul ' . self::BUKA . ' - ' . self::TUTUP . ' WIB.'];
        }
        if (self::menit($selesai) - self::menit($mulai) < self::DURASI_MINIMAL) {
            return ['jam_selesai', 'Durasi peminjaman minimal ' . self::DURASI_MINIMAL . ' menit.'];
        }

        return null;
    }
}
