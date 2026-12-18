@extends('layouts.app')
@section('title', 'Jadwal Ruangan')

@section('content')
<form method="GET" class="row g-2 mb-4 align-items-end">
    <div class="col-auto">
        <label class="form-label mb-0">Tanggal</label>
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" onchange="this.form.submit()">
    </div>
    <div class="col-auto"><button class="btn btn-primary">Tampilkan</button></div>
</form>

<h5 class="mb-3">{{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</h5>

<div class="row g-4">
    @foreach ($rooms as $room)
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white"><strong>{{ $room->nama }}</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse ($room->bookings as $b)
                        <li class="list-group-item">
                            <div class="fw-semibold">{{ $b->jam }} &middot; {{ $b->nama_kegiatan }}</div>
                            <div class="small text-muted">
                                {{ $b->nama_penginisiasi }} &middot; {{ $b->bidang->nama }}@if($b->seksi) / {{ $b->seksi->nama }}@endif
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-success">Tersedia sepanjang hari</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection
