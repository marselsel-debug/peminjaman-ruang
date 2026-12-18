<?php

namespace App\Http\Controllers\Concerns;

trait ChecksRole
{
    /** Valid role yang terdaftar di sistem */
    const VALID_ROLES = ['admin', 'operator', 'pimpinan'];

    /** Hentikan dengan 403 jika peran pengguna tidak termasuk daftar. */
    protected function hanyaPeran(string ...$peran): void
    {
        $user = auth()->user();

        // Pastikan user login
        abort_unless($user, 403, 'Anda harus login terlebih dahulu.');

        // Validasi role user ada di daftar role yang valid
        $userRole = $user->role;
        abort_unless(
            in_array($userRole, self::VALID_ROLES, true),
            403,
            'Peran pengguna tidak valid.'
        );

        // Validasi role user memiliki izin untuk peran yang diminta
        abort_unless(
            in_array($userRole, $peran, true),
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }
}
