<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksRole;
use App\Models\Booking;
use App\Models\Room;
use App\Support\JamOperasional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    use ChecksRole;

    public function index(Request $request)
    {
        $bookings = Booking::with(['room', 'bidang', 'seksi'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where(function ($qq) use ($request) {
                $qq->where('nama_kegiatan', 'like', '%' . $request->q . '%')
                    ->orWhere('nama_penginisiasi', 'like', '%' . $request->q . '%')
                    ->orWhere('asal_dinas', 'like', '%' . $request->q . '%')
                    ->orWhere('kode', 'like', '%' . $request->q . '%');
            }))
            ->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'ditolak', 'dibatalkan')")
            ->orderBy('tanggal')->orderBy('jam_mulai')->orderBy('created_at')
            ->paginate(15)->withQueryString();

        // Jumlah pengajuan lain (menunggu) yang berebut ruangan & tanggal sama dengan jam tumpang tindih / berdekatan
        foreach ($bookings as $b) {
            $b->bersaing = $b->status === 'menunggu'
                ? $this->queryBersaing($b)->where('status', 'menunggu')->count()
                : 0;
        }

        $count = [
            'menunggu' => Booking::where('status', 'menunggu')->count(),
            'disetujui' => Booking::where('status', 'disetujui')->count(),
            'ditolak' => Booking::where('status', 'ditolak')->count(),
            'dibatalkan' => Booking::where('status', 'dibatalkan')->count(),
        ];

        return view('admin.index', compact('bookings', 'count'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['room', 'bidang', 'seksi']);

        $bersaing = $this->queryBersaing($booking)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->with('room')
            ->orderBy('created_at')
            ->get();

        $rooms = Room::orderBy('id')->get();

        return view('admin.show', compact('booking', 'bersaing', 'rooms'));
    }

    public function approve(Request $request, Booking $booking)
    {
        $this->hanyaPeran('admin', 'operator');
        $request->validate(['catatan_admin' => 'nullable|string|max:500']);

        $bentrok = Booking::bentrok(
            $booking->room_id,
            $booking->tanggal->toDateString(),
            $booking->jam_mulai,
            $booking->jam_selesai,
            $booking->id,
            ['disetujui']
        )->exists();

        if ($bentrok) {
            return back()->with('error', 'Tidak bisa disetujui: bentrok dengan jadwal lain yang sudah disetujui. Anda dapat memindahkan jadwal pengajuan ini atau menolaknya.');
        }

        $booking->update(['status' => 'disetujui', 'catatan_admin' => $request->catatan_admin]);

        return redirect()->route('admin.show', $booking)
            ->with('success', "Pengajuan {$booking->kode} disetujui. Anda dapat mengirim pemberitahuan lewat WhatsApp di bawah.");
    }

    public function reject(Request $request, Booking $booking)
    {
        $this->hanyaPeran('admin', 'operator');
        $request->validate(['catatan_admin' => 'required|string|max:500'], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $booking->update(['status' => 'ditolak', 'catatan_admin' => $request->catatan_admin]);

        return redirect()->route('admin.show', $booking)
            ->with('success', "Pengajuan {$booking->kode} ditolak. Anda dapat mengirim pemberitahuan lewat WhatsApp di bawah.");
    }

    /** Memindahkan / menggeser jadwal ke tanggal, jam, atau ruangan lain. */
    public function pindah(Request $request, Booking $booking)
    {
        $this->hanyaPeran('admin', 'operator');

        if (!in_array($booking->status, ['menunggu', 'disetujui'], true)) {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu atau disetujui yang dapat dipindahkan.');
        }

        $data = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'room_id' => 'required|exists:rooms,id',
            'alasan_pindah' => 'nullable|string|max:300',
        ], [
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        if ($err = JamOperasional::periksa($data['jam_mulai'], $data['jam_selesai'])) {
            return back()->withInput()->withErrors([$err[0] => $err[1]]);
        }

        $room = Room::findOrFail($data['room_id']);
        if ($booking->jumlah_peserta && $room->kapasitas && $booking->jumlah_peserta > $room->kapasitas) {
            return back()->withInput()->withErrors([
                'room_id' => "Jumlah peserta ({$booking->jumlah_peserta}) melebihi kapasitas {$room->nama} ({$room->kapasitas} orang).",
            ]);
        }

        if (Booking::bentrok($data['room_id'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'], $booking->id, ['disetujui'])->exists()) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Jadwal baru bentrok dengan kegiatan lain yang sudah disetujui di ruangan tersebut.',
            ]);
        }

        $booking->loadMissing('room');
        $jadwalAsli = $booking->jadwal_asli
            ?: $booking->tanggal->translatedFormat('l, d F Y') . ', ' . $booking->jam . ' WIB, ' . $booking->room->nama;

        $booking->update([
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'room_id' => $data['room_id'],
            'jadwal_asli' => $jadwalAsli,
            'dipindah_pada' => now(),
            'alasan_pindah' => $data['alasan_pindah'] ?? null,
        ]);

        return redirect()->route('admin.show', $booking)
            ->with('success', 'Jadwal berhasil dipindahkan. Anda dapat memberi tahu pemohon lewat WhatsApp di bawah.');
    }

    public function download(Booking $booking)
    {
        abort_unless($booking->file_path && Storage::disk('local')->exists($booking->file_path), 404);

        return Storage::disk('local')->download($booking->file_path, $booking->file_nama_asli);
    }

    /** Pengajuan lain pada ruangan & tanggal yang sama dengan jam tumpang tindih atau berdekatan (bersentuhan). */
    private function queryBersaing(Booking $b)
    {
        return Booking::where('id', '!=', $b->id)
            ->where('room_id', $b->room_id)
            ->whereDate('tanggal', $b->tanggal->toDateString())
            ->where('jam_mulai', '<=', $b->jam_selesai)
            ->where('jam_selesai', '>=', $b->jam_mulai);
    }
}
