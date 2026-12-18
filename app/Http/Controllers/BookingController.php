<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Seksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private const JAM_BUKA = '08:00';     // jam operasional mulai
    private const JAM_TUTUP = '22:00';    // jam operasional selesai
    private const DURASI_MINIMAL = 30;    // menit

    /** Halaman utama: sambutan + lobby (agenda hari ini) + kalender sebulan + jadwal 1 bulan ke depan. */
    public function beranda(Request $request)
    {
        $mulai = today();
        $akhir = today()->addMonthNoOverflow();
        $roomId = $request->integer('ruangan') ?: null;

        $rooms = Room::orderBy('id')->get();

        // ---- Jadwal 1 bulan ke depan ----
        $bookings = Booking::with(['room', 'bidang', 'seksi'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$mulai->toDateString(), $akhir->toDateString()])
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->orderBy('tanggal')->orderBy('jam_mulai')
            ->get();

        $perTanggal = $bookings->groupBy(fn ($b) => $b->tanggal->toDateString());

        // ---- Lobby: agenda hari ini + status ruangan saat ini ----
        $now = now()->format('H:i:s');
        $hariIni = Booking::with(['bidang', 'seksi'])
            ->where('status', 'disetujui')
            ->whereDate('tanggal', today())
            ->orderBy('jam_mulai')->get()->groupBy('room_id');

        foreach ($rooms as $room) {
            $list = $hariIni->get($room->id, collect());
            $room->sedang = $list->first(fn ($b) => $b->jam_mulai <= $now && $b->jam_selesai > $now);
        }

        // ---- Kalender (bulan ini, bisa maju sampai 6 bulan) ----
        $bulanMin = today()->startOfMonth();
        $bulanMax = today()->startOfMonth()->addMonthsNoOverflow(6);
        $kal = $bulanMin->copy();
        if (preg_match('/^\d{4}-\d{2}$/', (string) $request->input('bulan'))) {
            try {
                $req = Carbon::createFromFormat('!Y-m', $request->input('bulan'));
                if ($req->gte($bulanMin) && $req->lte($bulanMax)) {
                    $kal = $req;
                }
            } catch (\Throwable $e) {
                // abaikan, pakai bulan ini
            }
        }
        $kalPrev = $kal->gt($bulanMin) ? $kal->copy()->subMonthNoOverflow() : null;
        $kalNext = $kal->lt($bulanMax) ? $kal->copy()->addMonthNoOverflow() : null;

        $kalBookings = Booking::where('status', 'disetujui')
            ->whereBetween('tanggal', [$kal->copy()->startOfMonth()->toDateString(), $kal->copy()->endOfMonth()->toDateString()])
            ->orderBy('jam_mulai')->get()->groupBy('room_id');

        return view('booking.beranda', compact(
            'rooms', 'perTanggal', 'bookings', 'mulai', 'akhir', 'roomId',
            'hariIni', 'now', 'kal', 'kalPrev', 'kalNext', 'kalBookings'
        ));
    }

    public function create()
    {
        return view('booking.create', [
            'rooms' => Room::orderBy('id')->get(),
            'bidangs' => Bidang::with('seksis:id,bidang_id,nama')->orderBy('id')->get(),
            'upcoming' => Booking::with('room')
                ->where('status', 'disetujui')
                ->whereDate('tanggal', '>=', today())
                ->orderBy('tanggal')->orderBy('jam_mulai')
                ->limit(8)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kegiatan' => 'required|string|max:200',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'room_id' => 'required|exists:rooms,id',
            'nama_penginisiasi' => 'required|string|max:150',
            'no_hp' => 'required|string|max:20',
            'asal_dinas' => 'nullable|string|max:150',
            'bidang_id' => 'required_without:asal_dinas|nullable|exists:bidangs,id',
            'seksi_id' => 'nullable|exists:seksis,id',
            'keterangan' => 'nullable|string|max:1000',
            'jumlah_peserta' => 'nullable|integer|min:1|max:1000',
            'tata_tertib' => 'nullable|string|max:1000',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ], [
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
            'file.mimes' => 'File harus berupa PDF, DOC, DOCX, JPG, atau PNG.',
            'bidang_id.required_without' => 'Pilih bidang, atau isi asal dinas bila pemohon berasal dari dinas lain.',
        ]);

        // Seksi harus milik bidang yang dipilih
        if (!empty($data['seksi_id']) &&
            !Seksi::where('id', $data['seksi_id'])->where('bidang_id', $data['bidang_id'] ?? 0)->exists()) {
            return back()->withInput()->withErrors(['seksi_id' => 'Seksi tidak sesuai dengan bidang yang dipilih.']);
        }

        // Jam operasional dan durasi minimal (dicek di server, bukan hanya di browser)
        $menitMulai = $this->keMenit($data['jam_mulai']);
        $menitSelesai = $this->keMenit($data['jam_selesai']);
        if ($menitMulai < $this->keMenit(self::JAM_BUKA) || $menitSelesai > $this->keMenit(self::JAM_TUTUP)) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Peminjaman hanya dapat dilakukan pada pukul ' . self::JAM_BUKA . ' - ' . self::JAM_TUTUP . ' WIB.',
            ]);
        }
        if ($menitSelesai - $menitMulai < self::DURASI_MINIMAL) {
            return back()->withInput()->withErrors([
                'jam_selesai' => 'Durasi peminjaman minimal ' . self::DURASI_MINIMAL . ' menit.',
            ]);
        }

        // Jumlah peserta tidak boleh melebihi kapasitas ruangan
        $room = Room::find($data['room_id']);
        if (!empty($data['jumlah_peserta']) && $room && $room->kapasitas && $data['jumlah_peserta'] > $room->kapasitas) {
            return back()->withInput()->withErrors([
                'jumlah_peserta' => 'Jumlah peserta melebihi kapasitas ' . $room->nama . ' (maksimal ' . $room->kapasitas . ' orang).',
            ]);
        }

        // Cegah jadwal bentrok
        // Hanya jadwal yang SUDAH DISETUJUI yang menghalangi. Pengajuan lain yang masih menunggu tidak menghalangi,
        // supaya pengajuan iseng tidak bisa memblokir slot; admin yang memutuskan.
        if (Booking::bentrok($data['room_id'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'], null, ['disetujui'])->exists()) {
            return back()->withInput()->withErrors([
                'jam_mulai' => 'Ruangan sudah terpakai (kegiatan disetujui) pada jam tersebut. Silakan pilih jam atau ruangan lain.',
            ]);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('surat', 'local');
            $data['file_nama_asli'] = $file->getClientOriginalName();
        }
        unset($data['file']);

        $data['kode'] = 'RR-' . date('ymd') . '-' . strtoupper(Str::random(4));
        $data['status'] = 'menunggu';

        $booking = Booking::create($data);

        return redirect()->route('booking.sukses', $booking->kode);
    }

    public function sukses(string $kode)
    {
        $booking = Booking::with(['room', 'bidang', 'seksi'])->where('kode', $kode)->firstOrFail();

        return view('booking.sukses', compact('booking'));
    }

    public function status(Request $request)
    {
        $booking = null;
        if ($request->filled('kode')) {
            $booking = Booking::with(['room', 'bidang', 'seksi'])
                ->where('kode', strtoupper(trim($request->kode)))->first();
        }

        return view('booking.status', compact('booking'));
    }

    /** Bukti persetujuan yang bisa dicetak / disimpan sebagai PDF (hanya untuk pengajuan disetujui). */
    public function bukti(string $kode)
    {
        $booking = Booking::with(['room', 'bidang', 'seksi'])->where('kode', strtoupper(trim($kode)))->firstOrFail();

        if ($booking->status !== 'disetujui') {
            return redirect()->route('booking.status', ['kode' => $booking->kode])
                ->with('error', 'Bukti persetujuan hanya tersedia untuk pengajuan yang sudah disetujui.');
        }

        return view('booking.bukti', compact('booking'));
    }

    /** Pembatalan oleh pemohon (verifikasi: 4 digit terakhir nomor HP). */
    public function batal(Request $request, string $kode)
    {
        $booking = Booking::where('kode', strtoupper(trim($kode)))->firstOrFail();

        $request->validate([
            'hp4' => 'required|digits:4',
            'alasan' => 'nullable|string|max:300',
        ], [
            'hp4.required' => 'Isi 4 digit terakhir nomor HP yang didaftarkan.',
            'hp4.digits' => 'Isi tepat 4 angka.',
        ]);

        $digits = preg_replace('/\D/', '', (string) $booking->no_hp);
        if (substr($digits, -4) !== $request->hp4) {
            return back()->withErrors(['hp4' => '4 digit terakhir nomor HP tidak cocok.'])->withInput();
        }
        if (!in_array($booking->status, ['menunggu', 'disetujui'], true)) {
            return back()->with('error', 'Pengajuan ini tidak dapat dibatalkan.');
        }
        if ($booking->tanggal->lt(today())) {
            return back()->with('error', 'Kegiatan yang sudah lewat tidak dapat dibatalkan.');
        }

        $booking->update([
            'status' => 'dibatalkan',
            'alasan_batal' => $request->alasan,
            'dibatalkan_pada' => now(),
        ]);

        return redirect()->route('booking.status', ['kode' => $booking->kode])
            ->with('success', 'Pengajuan berhasil dibatalkan. Jadwal ruangan kembali tersedia.');
    }

    /** "08:30" -> 510 (menit sejak tengah malam) */
    private function keMenit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', substr($jam, 0, 5)));

        return $h * 60 + $m;
    }
}
