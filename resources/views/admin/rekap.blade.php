@extends('layouts.app')
@section('title', 'Rekap Bulanan')

@push('scripts')
<style>
    .xl { width: 100%; border-collapse: collapse; font-size: .88rem; background: #fff; }
    .xl th, .xl td { border: 1px solid #94a3b8; padding: .38rem .55rem; vertical-align: top; }
    .xl thead th { background: #0B3C6F; color: #fff; text-align: center; font-weight: 600; vertical-align: middle; }
    .xl tbody tr:nth-child(even) td { background: #f1f5f9; }
    .xl tfoot th, .xl tfoot td { background: #e2e8f0; font-weight: 700; }
    .xl .c { text-align: center; }
    .xl .r { text-align: right; }
    .xl .nw { white-space: nowrap; }
    .xl-judul { background: #C9A227; color: #1b1b1b; font-weight: 700; padding: .35rem .6rem; border: 1px solid #94a3b8; border-bottom: 0; font-size: .9rem; }
    .xl-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 18px; }
    @media (max-width: 900px) { .xl-grid { grid-template-columns: 1fr; } }
    .st-disetujui { color: #166534; font-weight: 600; }
    .st-ditolak { color: #b91c1c; font-weight: 600; }
    .st-menunggu { color: #a16207; font-weight: 600; }
    .st-dibatalkan { color: #6b7280; font-weight: 600; }
    @media print {
        @page { size: A4 landscape; margin: 10mm; }
        body { font-size: 10pt; }
        main.container { max-width: 100% !important; padding: 0 !important; }
        .xl { font-size: 9pt; }
        .xl thead { display: table-header-group; }
        .xl tr { page-break-inside: avoid; }
        .xl-grid { gap: 10px; }
    }
</style>
@endpush

@section('content')
@include('admin._nav')

{{-- Kop (hanya tampil saat dicetak) --}}
<div class="d-none d-print-block text-center mb-3">
    <div class="small text-uppercase">Pemerintah Kabupaten Bandung Barat</div>
    <div class="fw-bold">Dinas Komunikasi, Informatika, dan Statistik</div>
    <h4 class="mb-0 mt-1">Rekap Penggunaan Ruang Rapat</h4>
    <div>Periode {{ $bulan->translatedFormat('F Y') }}</div>
</div>

<form method="GET" class="row g-2 align-items-end mb-4 no-print">
    <div class="col-auto">
        <label class="form-label mb-0">Bulan</label>
        <input type="month" name="bulan" value="{{ $bulan->format('Y-m') }}" class="form-control">
    </div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
    <div class="col-auto ms-auto">
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
</form>

{{-- Ringkasan --}}
<div class="xl-grid">
    <div>
        <div class="xl-judul">Ringkasan Pengajuan</div>
        <table class="xl">
            <thead><tr><th>Status</th><th>Jumlah</th></tr></thead>
            <tbody>
                <tr><td>Disetujui</td><td class="c">{{ $jumlah['disetujui'] }}</td></tr>
                <tr><td>Ditolak</td><td class="c">{{ $jumlah['ditolak'] }}</td></tr>
                <tr><td>Menunggu</td><td class="c">{{ $jumlah['menunggu'] }}</td></tr>
                <tr><td>Dibatalkan</td><td class="c">{{ $jumlah['dibatalkan'] }}</td></tr>
            </tbody>
            <tfoot><tr><th>Total Pengajuan</th><th class="c">{{ $jumlah['total'] }}</th></tr></tfoot>
        </table>
    </div>
    <div>
        <div class="xl-judul">Penggunaan per Ruangan <span class="fw-normal">(disetujui)</span></div>
        <table class="xl">
            <thead><tr><th>Ruangan</th><th>Kegiatan</th><th>Total Jam</th></tr></thead>
            <tbody>
            @foreach ($perRuangan as $r)
                <tr><td>{{ $r['nama'] }}</td><td class="c">{{ $r['kegiatan'] }}</td><td class="r nw">{{ $r['jam'] }}</td></tr>
            @endforeach
            </tbody>
            <tfoot><tr><th>Total</th><th class="c">{{ $jumlah['disetujui'] }}</th><th class="r nw">{{ $totalJam }}</th></tr></tfoot>
        </table>
    </div>
    <div>
        <div class="xl-judul">Penggunaan per Bidang / Dinas <span class="fw-normal">(disetujui)</span></div>
        <table class="xl">
            <thead><tr><th>Bidang / Dinas</th><th>Kegiatan</th><th>Total Jam</th></tr></thead>
            <tbody>
            @forelse ($perAsal as $a)
                <tr><td>{{ $a['nama'] }}</td><td class="c">{{ $a['kegiatan'] }}</td><td class="r nw">{{ $a['jam'] }}</td></tr>
            @empty
                <tr><td colspan="3" class="c text-muted">Belum ada kegiatan disetujui.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Daftar seluruh pengajuan --}}
<div class="xl-judul">Daftar Pengajuan &mdash; {{ $bulan->translatedFormat('F Y') }}</div>
<table class="xl">
    <thead>
        <tr>
            <th style="width:36px">No</th>
            <th>Hari, Tanggal</th>
            <th>Jam</th>
            <th>Kegiatan</th>
            <th>Ruangan</th>
            <th>Penginisiasi</th>
            <th>Asal (Dinas / Bidang / Seksi)</th>
            <th>Peserta</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($semua as $b)
        <tr>
            <td class="c">{{ $loop->iteration }}</td>
            <td class="nw">{{ $b->tanggal->translatedFormat('l, d M Y') }}</td>
            <td class="nw c">{{ $b->jam }}</td>
            <td>{{ $b->nama_kegiatan }}</td>
            <td>{{ $b->room->nama }}</td>
            <td>{{ $b->nama_penginisiasi }}</td>
            <td>{{ $b->asal_label }}</td>
            <td class="c">{{ $b->jumlah_peserta ?: '-' }}</td>
            <td class="c st-{{ $b->status }}">{{ ucfirst($b->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="9" class="c text-muted py-3">Tidak ada pengajuan pada bulan ini.</td></tr>
    @endforelse
    </tbody>
    <tfoot>
        <tr><td colspan="9" class="r">Total {{ $jumlah['total'] }} pengajuan &middot; {{ $jumlah['disetujui'] }} disetujui &middot; {{ $totalJam }} penggunaan ruangan</td></tr>
    </tfoot>
</table>

<div class="d-none d-print-block small text-muted mt-2">
    Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB oleh {{ auth()->user()->name }}.
</div>
<p class="text-muted small mt-3 no-print">Klik <strong>Cetak / Simpan PDF</strong>, lalu pada pilihan printer pilih <strong>Save as PDF</strong>. Kertas diatur otomatis menjadi A4 landscape.</p>
@endsection
