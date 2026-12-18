@extends('layouts.app')
@section('title', 'Pengajuan Terkirim')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <h4 class="text-success mb-3">Pengajuan berhasil dikirim</h4>
                <p class="mb-1">Simpan kode pengajuan Anda untuk cek status:</p>
                <div class="display-6 fw-bold my-3">{{ $booking->kode }}</div>
                <p class="text-muted mb-4">
                    {{ $booking->nama_kegiatan }}<br>
                    {{ $booking->tanggal->translatedFormat('l, d F Y') }} &middot; {{ $booking->jam }} &middot; {{ $booking->room->nama }}
                </p>
                <a href="{{ route('booking.status', ['kode' => $booking->kode]) }}" class="btn btn-outline-primary">Cek Status</a>
                <a href="{{ route('booking.create') }}" class="btn btn-primary">Ajukan Lagi</a>
            </div>
        </div>
    </div>
</div>
@endsection
