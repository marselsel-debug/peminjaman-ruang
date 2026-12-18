<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'dibatalkan_pada' => 'datetime',
        'dipindah_pada' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function seksi()
    {
        return $this->belongsTo(Seksi::class);
    }

    /** Cari booking yang jamnya bertabrakan pada ruangan & tanggal yang sama. */
    public function scopeBentrok($q, $roomId, $tanggal, $mulai, $selesai, $exceptId = null, array $statuses = ['menunggu', 'disetujui'])
    {
        return $q->where('room_id', $roomId)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', $statuses)
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai)
            ->when($exceptId, fn ($qq) => $qq->where('id', '!=', $exceptId));
    }

    public function getJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' – ' . substr($this->jam_selesai, 0, 5);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'dibatalkan' => 'secondary',
            default => 'warning',
        };
    }

    /** Nomor HP dalam format internasional untuk link WhatsApp (62xxxxxxxx). */
    public function getWaNomorAttribute(): ?string
    {
        $d = preg_replace('/\D/', '', (string) $this->no_hp);
        if ($d === '') {
            return null;
        }
        if (str_starts_with($d, '0')) {
            return '62' . substr($d, 1);
        }
        if (str_starts_with($d, '62')) {
            return $d;
        }
        if (str_starts_with($d, '8')) {
            return '62' . $d;
        }

        return $d;
    }

    /** Isi pesan WhatsApp untuk pemohon (disetujui / ditolak). */
    public function getPesanWhatsappAttribute(): string
    {
        $rincian = [
            'Kode: ' . $this->kode,
            'Kegiatan: ' . $this->nama_kegiatan,
            'Ruangan: ' . optional($this->room)->nama,
            'Tanggal: ' . $this->tanggal->translatedFormat('l, d F Y'),
            'Jam: ' . $this->jam,
        ];

        $baris = ['Yth. ' . $this->nama_penginisiasi . ','];
        $baris[] = '';

        if ($this->status === 'disetujui') {
            $baris[] = 'Pengajuan peminjaman ruang rapat Anda telah DISETUJUI.';
            $baris[] = '';
            $baris = array_merge($baris, $rincian);
            if ($this->catatan_admin) {
                $baris[] = 'Catatan: ' . $this->catatan_admin;
            }
            $baris[] = '';
            $baris[] = 'Bukti persetujuan: ' . route('booking.bukti', $this->kode);
        } else {
            $baris[] = 'Mohon maaf, pengajuan peminjaman ruang rapat Anda belum dapat disetujui.';
            $baris[] = '';
            $baris = array_merge($baris, $rincian);
            $baris[] = 'Alasan: ' . ($this->catatan_admin ?: '-');
        }

        $baris[] = '';
        $baris[] = 'Terima kasih.';
        $baris[] = 'Diskominfotik Kabupaten Bandung Barat';

        return implode("\n", $baris);
    }

    /** Asal pemohon: dinas (diketik) / bidang / seksi, yang terisi saja. */
    public function getAsalLabelAttribute(): string
    {
        $bagian = array_filter([
            $this->asal_dinas ?: null,
            optional($this->bidang)->nama,
            optional($this->seksi)->nama,
        ]);

        return $bagian ? implode(' / ', $bagian) : '-';
    }

    /** Pesan WhatsApp bila jadwal dipindahkan admin. */
    public function getPesanWhatsappPindahAttribute(): string
    {
        $baris = [
            'Yth. ' . $this->nama_penginisiasi . ',',
            '',
            'Jadwal pengajuan peminjaman ruang rapat Anda (kode ' . $this->kode . ') telah dipindahkan oleh admin.',
            '',
        ];
        if ($this->jadwal_asli) {
            $baris[] = 'Jadwal semula: ' . $this->jadwal_asli;
        }
        $baris[] = 'Jadwal baru: ' . $this->tanggal->translatedFormat('l, d F Y') . ', ' . $this->jam . ' WIB, ' . optional($this->room)->nama;
        if ($this->alasan_pindah) {
            $baris[] = 'Alasan: ' . $this->alasan_pindah;
        }
        $baris[] = 'Status: ' . ($this->status === 'disetujui' ? 'disetujui' : 'menunggu persetujuan');
        $baris[] = '';
        $baris[] = 'Cek status: ' . route('booking.status', ['kode' => $this->kode]);
        $baris[] = '';
        $baris[] = 'Terima kasih.';
        $baris[] = 'Diskominfotik Kabupaten Bandung Barat';

        return implode("\n", $baris);
    }
}
