<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Rekap bulanan: dapat dilihat semua peran, hanya untuk dicetak / disimpan sebagai PDF. */
class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $this->bulan($request);
        $semua = $this->dataBulan($bulan);
        $setuju = $semua->where('status', 'disetujui');

        $jumlah = [
            'total' => $semua->count(),
            'disetujui' => $setuju->count(),
            'ditolak' => $semua->where('status', 'ditolak')->count(),
            'menunggu' => $semua->where('status', 'menunggu')->count(),
            'dibatalkan' => $semua->where('status', 'dibatalkan')->count(),
        ];

        $perRuangan = Room::orderBy('id')->get()->map(function ($room) use ($setuju) {
            $g = $setuju->where('room_id', $room->id);

            return ['nama' => $room->nama, 'kegiatan' => $g->count(), 'jam' => $this->formatJam($this->totalMenit($g))];
        });

        // Per asal: bidang bila ada, selain itu nama dinas yang diketik pemohon
        $perAsal = $setuju->groupBy(function ($b) {
            return $b->bidang_id ? 'b' . $b->bidang_id : 'd' . mb_strtolower(trim((string) $b->asal_dinas));
        })->map(function ($g) {
            $f = $g->first();

            return [
                'nama' => $f->bidang ? $f->bidang->nama : ('Dinas: ' . ($f->asal_dinas ?: '-')),
                'kegiatan' => $g->count(),
                'jam' => $this->formatJam($this->totalMenit($g)),
            ];
        })->sortByDesc('kegiatan')->values();

        $totalJam = $this->formatJam($this->totalMenit($setuju));

        return view('admin.rekap', compact('bulan', 'jumlah', 'perRuangan', 'perAsal', 'semua', 'totalJam'));
    }

    private function bulan(Request $request): Carbon
    {
        $b = (string) $request->input('bulan');
        if (preg_match('/^\d{4}-\d{2}$/', $b)) {
            try {
                return Carbon::createFromFormat('!Y-m', $b);
            } catch (\Throwable $e) {
                // abaikan, pakai bulan ini
            }
        }

        return today()->startOfMonth();
    }

    private function dataBulan(Carbon $bulan)
    {
        return Booking::with(['room', 'bidang', 'seksi'])
            ->whereBetween('tanggal', [
                $bulan->copy()->startOfMonth()->toDateString(),
                $bulan->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->get();
    }

    private function totalMenit($koleksi): int
    {
        return (int) $koleksi->sum(fn ($b) => (strtotime($b->jam_selesai) - strtotime($b->jam_mulai)) / 60);
    }

    private function formatJam(int $menit): string
    {
        return intdiv($menit, 60) . ' jam ' . str_pad((string) ($menit % 60), 2, '0', STR_PAD_LEFT) . ' menit';
    }
}
