@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
@include('admin._nav')

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-warning"><div class="card-body">
        <div class="text-muted">Menunggu</div><div class="fs-2 fw-bold">{{ $count['menunggu'] }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-success"><div class="card-body">
        <div class="text-muted">Disetujui</div><div class="fs-2 fw-bold">{{ $count['disetujui'] }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-danger"><div class="card-body">
        <div class="text-muted">Ditolak</div><div class="fs-2 fw-bold">{{ $count['ditolak'] }}</div></div></div></div>
    <div class="col-md-3"><div class="card border-secondary"><div class="card-body">
        <div class="text-muted">Dibatalkan</div><div class="fs-2 fw-bold">{{ $count['dibatalkan'] }}</div></div></div></div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                 placeholder="Cari kegiatan / penginisiasi / dinas / kode"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['menunggu', 'disetujui', 'ditolak', 'dibatalkan'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Dikirim</th><th>Kode</th><th>Kegiatan</th><th>Jadwal yang Diminta</th><th>Ruangan</th>
                    <th>Penginisiasi</th><th>Asal</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td class="small text-nowrap">
                        {{ $b->created_at->translatedFormat('D, d M Y') }}<br>
                        <strong>{{ $b->created_at->format('H:i:s') }}</strong> WIB
                    </td>
                    <td class="small">{{ $b->kode }}</td>
                    <td>{{ $b->nama_kegiatan }}</td>
                    <td class="small text-nowrap">{{ $b->tanggal->translatedFormat('D, d M Y') }}<br>{{ $b->jam }}</td>
                    <td>{{ $b->room->nama }}</td>
                    <td>{{ $b->nama_penginisiasi }}</td>
                    <td class="small">{{ $b->asal_label }}</td>
                    <td>
                        <span class="badge text-bg-{{ $b->status_badge }} text-uppercase">{{ $b->status }}</span>
                        @if ($b->bersaing > 0)
                            <div><span class="badge text-bg-danger mt-1" title="Ada {{ $b->bersaing }} pengajuan menunggu lain di ruangan dan hari yang sama dengan jam bertabrakan/berdekatan">Bersaing +{{ $b->bersaing }}</span></div>
                        @endif
                        @if ($b->dipindah_pada)
                            <div><span class="badge text-bg-info mt-1">Dipindahkan</span></div>
                        @endif
                    </td>
                    <td><a href="{{ route('admin.show', $b) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="small text-muted mt-2 mb-0">
    Kolom <strong>Dikirim</strong> menunjukkan hari dan jam pengajuan masuk (dipakai untuk menilai siapa yang lebih dulu).
    Label <span class="badge text-bg-danger">Bersaing</span> berarti ada pengajuan menunggu lain yang meminta ruangan dan hari yang sama dengan jam bertabrakan atau berdekatan.
</p>
<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection
