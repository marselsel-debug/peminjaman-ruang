@extends('layouts.app')
@section('title', 'Cek Status')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('booking.status') }}" class="row g-2">
                    <div class="col">
                        <input type="text" name="kode" value="{{ request('kode') }}" class="form-control"
                               placeholder="Masukkan kode, mis. RR-250101-AB12">
                    </div>
                    <div class="col-auto"><button class="btn btn-primary">Cek</button></div>
                </form>
            </div>
        </div>

        @if (request()->filled('kode'))
            @if ($booking)
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5>{{ $booking->nama_kegiatan }}</h5>
                            <span class="badge text-bg-{{ $booking->status_badge }} text-uppercase">{{ $booking->status }}</span>
                        </div>
                        <dl class="row mb-0 mt-3">
                            <dt class="col-sm-4">Kode</dt><dd class="col-sm-8">{{ $booking->kode }}</dd>
                            <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>
                            <dt class="col-sm-4">Jam</dt><dd class="col-sm-8">{{ $booking->jam }}</dd>
                            <dt class="col-sm-4">Ruangan</dt><dd class="col-sm-8">{{ $booking->room->nama }}</dd>
                            <dt class="col-sm-4">Penginisiasi</dt><dd class="col-sm-8">{{ $booking->nama_penginisiasi }}</dd>
                            <dt class="col-sm-4">Asal</dt>
                            <dd class="col-sm-8">{{ $booking->asal_label }}</dd>
                            @if ($booking->catatan_admin)
                                <dt class="col-sm-4">Catatan Admin</dt><dd class="col-sm-8">{{ $booking->catatan_admin }}</dd>
                            @endif
                            @if ($booking->status === 'dibatalkan')
                                <dt class="col-sm-4">Dibatalkan</dt>
                                <dd class="col-sm-8">{{ optional($booking->dibatalkan_pada)->translatedFormat('d M Y H:i') }}@if($booking->alasan_batal) &mdash; {{ $booking->alasan_batal }}@endif</dd>
                            @endif
                            @if ($booking->dipindah_pada)
                                <dt class="col-sm-4">Jadwal dipindahkan</dt>
                                <dd class="col-sm-8">Semula: {{ $booking->jadwal_asli }}@if($booking->alasan_pindah)<br>Alasan: {{ $booking->alasan_pindah }}@endif</dd>
                            @endif
                        </dl>

                        @if ($booking->status === 'disetujui')
                            <a href="{{ route('booking.bukti', $booking->kode) }}" target="_blank" class="btn btn-success btn-sm mt-3">Lihat / Cetak Bukti Persetujuan</a>
                        @endif

                        @if (in_array($booking->status, ['menunggu', 'disetujui'], true) && !$booking->tanggal->lt(today()))
                            <hr>
                            <h6 class="mb-2">Batalkan pengajuan</h6>
                            <p class="small text-muted">Bila kegiatan tidak jadi dilaksanakan, batalkan agar ruangan bisa dipakai pihak lain. Untuk mengubah jadwal, batalkan lalu ajukan kembali.</p>
                            <form method="POST" action="{{ route('booking.batal', $booking->kode) }}"
                                  onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-sm-5">
                                        <label class="form-label small mb-0">4 digit terakhir No. HP pemohon</label>
                                        <input type="text" name="hp4" maxlength="4" inputmode="numeric" autocomplete="off"
                                               class="form-control form-control-sm @error('hp4') is-invalid @enderror">
                                        @error('hp4')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-sm-7">
                                        <label class="form-label small mb-0">Alasan (opsional)</label>
                                        <input type="text" name="alasan" maxlength="300" value="{{ old('alasan') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <button class="btn btn-outline-danger btn-sm">Batalkan Pengajuan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-warning">Kode tidak ditemukan.</div>
            @endif
        @endif
    </div>
</div>
@endsection
