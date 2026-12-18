<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Persetujuan {{ $booking->kode }}</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; color: #1F2937; margin: 0; background: #eef1f5; }
        .toolbar { max-width: 210mm; margin: 12px auto 0; text-align: right; padding: 0 8px; }
        .toolbar button, .toolbar a { background: #0B3C6F; color: #fff; border: 0; padding: .55rem 1.1rem; border-radius: 6px; font-size: 15px; cursor: pointer; text-decoration: none; display: inline-block; }
        .toolbar a { background: #6b7280; margin-right: 6px; }
        .page { width: 210mm; max-width: 100%; box-sizing: border-box; min-height: 297mm; margin: 10px auto 30px; background: #fff; padding: 18mm; box-shadow: 0 2px 10px rgba(0,0,0,.15); }
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 4px double #0B3C6F; padding-bottom: 12px; margin-bottom: 20px; }
        .kop img { height: 82px; width: auto; }
        .kop small { display: block; text-transform: uppercase; letter-spacing: .08em; color: #4b5563; font-size: 12px; }
        .kop strong { display: block; font-size: 20px; color: #0B3C6F; line-height: 1.2; }
        .kop span { font-size: 13px; color: #4b5563; }
        h1 { text-align: center; font-size: 18px; margin: 12px 0 4px; text-transform: uppercase; letter-spacing: .04em; }
        .kode { text-align: center; font-size: 22px; font-weight: 700; letter-spacing: .08em; margin-bottom: 20px; color: #0B3C6F; }
        table.detail { width: 100%; border-collapse: collapse; font-size: 15px; }
        table.detail td { padding: 9px 6px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        table.detail td:first-child { width: 36%; color: #4b5563; }
        .status { display: inline-block; background: #198754; color: #fff; font-weight: 700; padding: 2px 14px; border-radius: 99px; font-size: 13px; letter-spacing: .05em; }
        .note { margin-top: 24px; font-size: 13px; color: #4b5563; line-height: 1.5; }
        .foot { margin-top: 34px; font-size: 12px; color: #6b7280; display: flex; justify-content: space-between; border-top: 1px solid #e5e7eb; padding-top: 10px; }
        @page { size: A4; margin: 12mm; }
        @media print {
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .toolbar { display: none; }
            .page { margin: 0; box-shadow: none; width: auto; min-height: 0; padding: 0; }
        }
    </style>
</head>
<body>
<div class="toolbar">
    <a href="{{ route('booking.status', ['kode' => $booking->kode]) }}">Kembali</a>
    <button onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="page">
    <div class="kop">
        @include('partials.logo', ['class' => ''])
        <div>
            <small>Pemerintah Kabupaten Bandung Barat</small>
            <strong>Dinas Komunikasi, Informatika, dan Statistik</strong>
            <span>Layanan Peminjaman Ruang Rapat</span>
        </div>
    </div>

    <h1>Bukti Persetujuan Penggunaan Ruang Rapat</h1>
    <div class="kode">{{ $booking->kode }}</div>

    <table class="detail">
        <tr><td>Status</td><td><span class="status">DISETUJUI</span></td></tr>
        <tr><td>Nama Kegiatan</td><td><strong>{{ $booking->nama_kegiatan }}</strong></td></tr>
        <tr><td>Ruangan</td><td>{{ $booking->room->nama }}</td></tr>
        <tr><td>Hari / Tanggal</td><td>{{ $booking->tanggal->translatedFormat('l, d F Y') }}</td></tr>
        <tr><td>Jam</td><td>{{ $booking->jam }} WIB</td></tr>
        <tr><td>Penginisiasi Rapat</td><td>{{ $booking->nama_penginisiasi }}</td></tr>
        <tr><td>Asal (Dinas / Bidang / Seksi)</td><td>{{ $booking->asal_label }}</td></tr>
        <tr><td>Disetujui pada</td><td>{{ $booking->updated_at->translatedFormat('d F Y, H:i') }} WIB</td></tr>
        @if ($booking->dipindah_pada)
            <tr><td>Jadwal semula</td><td>{{ $booking->jadwal_asli }} (dipindahkan {{ $booking->dipindah_pada->translatedFormat('d F Y, H:i') }} WIB)</td></tr>
        @endif
        @if ($booking->catatan_admin)
            <tr><td>Catatan</td><td>{{ $booking->catatan_admin }}</td></tr>
        @endif
    </table>

    <div class="note">
        Dokumen ini dihasilkan otomatis oleh sistem dan merupakan bukti bahwa pengajuan di atas telah disetujui.
        Mohon menggunakan ruangan sesuai tanggal dan jam yang tertera, serta menjaga kebersihan dan ketertiban.
        Bila kegiatan batal, mohon membatalkan pengajuan melalui menu Cek Status agar ruangan dapat dipakai pihak lain.
    </div>

    <div class="foot">
        <span>Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        <span>{{ $booking->kode }}</span>
    </div>
</div>
</body>
</html>
