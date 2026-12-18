@extends('layouts.app')
@section('title', 'Beranda')

@push('scripts')
<style>
    .hero { background: linear-gradient(135deg, var(--brand) 0%, #14589c 100%); color: #fff; border-radius: .75rem; padding: 2.25rem; position: relative; overflow: hidden; }
    .hero::after { content: ""; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: rgba(201,162,39,.25); }
    .hero h1 { font-size: 1.9rem; font-weight: 700; }

    /* ---- Layar Lobi (dua tabel ruangan) ---- */
    .lobby-screen { background: var(--brand-dark); color: #fff; border-radius: .75rem; overflow: hidden; box-shadow: 0 4px 14px rgba(8,43,80,.25); }
    .ls-header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; padding: 1.1rem 1.75rem; background: var(--brand); border-bottom: 5px solid var(--accent); }
    .ls-header small { display: block; letter-spacing: .1em; text-transform: uppercase; opacity: .8; font-size: .8rem; }
    .ls-header strong { font-size: 1.6rem; line-height: 1.15; }
    .ls-clock { text-align: right; }
    .ls-clock .time { font-size: 2.4rem; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; }
    .ls-clock .date { opacity: .9; }
    .ls-body { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr)); gap: 1.25rem; padding: 1.25rem 1.75rem; }
    .ls-room { background: #fff; color: var(--ink); border-radius: 12px; overflow: hidden; }
    .ls-room h3 { margin: 0; padding: .85rem 1.25rem; background: var(--accent); color: #1b1b1b; font-size: 1.4rem; font-weight: 700; display: flex; justify-content: space-between; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .ls-pill { font-size: .8rem; font-weight: 700; padding: .15rem .7rem; border-radius: 99px; color: #fff; }
    .ls-pill.busy { background: #dc3545; }
    .ls-pill.free { background: #198754; }
    .ls-item { display: flex; gap: 1rem; padding: .9rem 1.25rem; border-bottom: 1px solid #e5e7eb; align-items: flex-start; }
    .ls-item .jam { min-width: 130px; font-size: 1.15rem; font-weight: 700; color: var(--brand); font-variant-numeric: tabular-nums; }
    .ls-item .nama { font-size: 1.1rem; font-weight: 600; }
    .ls-item .meta { font-size: .9rem; color: #6b7280; margin-top: .1rem; }
    .ls-item.selesai { opacity: .45; }
    .ls-item.berlangsung { background: #e8f5ec; border-left: 8px solid #198754; }
    .ls-tag { display: inline-block; font-size: .7rem; font-weight: 700; padding: .1rem .55rem; border-radius: 99px; margin-left: .4rem; background: #198754; color: #fff; vertical-align: middle; }
    .ls-kosong { padding: 2rem 1.25rem; color: #198754; font-weight: 600; font-size: 1.1rem; }
    .ls-toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .75rem; padding: .7rem 1.75rem; background: rgba(255,255,255,.07); color: #dbe6f3; font-size: .9rem; }
    .ls-toolbar .legend-box { margin: 0 .35rem 0 .9rem; }
    .ls-toolbar .legend-box:first-child { margin-left: 0; }
    .ls-nav { display: flex; align-items: center; gap: .6rem; }
    .ls-nav strong { min-width: 150px; text-align: center; color: #fff; font-size: 1.05rem; }
    .ls-cal { padding: 1rem 1.25rem 1.25rem; border-top: 3px solid var(--accent); background: #fff; }
    .ls-cal-title { font-weight: 700; color: var(--brand); margin-bottom: .6rem; font-size: .95rem; }
    .ls-cal .cal-cell { aspect-ratio: 1.5 / 1; font-size: .9rem; }
    .ls-footer { padding: .6rem 1.75rem; background: #06223f; font-size: .85rem; opacity: .9; text-align: center; }

    .cal-head, .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
    .cal-head div { text-align: center; font-size: .8rem; font-weight: 600; color: #6b7280; padding: .25rem 0; }
    .cal-cell { aspect-ratio: 1.25 / 1; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-weight: 600; color: #fff; cursor: default; }
    .cal-cell.empty { background: transparent; }
    .cal-cell.busy { background: #dc3545; }
    .cal-cell.free { background: #198754; }
    .cal-cell.past { background: #e5e7eb; color: #9ca3af; font-weight: 500; }
    .cal-cell.today { outline: 3px solid var(--accent); outline-offset: 1px; }
    .legend-box { display: inline-block; width: 14px; height: 14px; border-radius: 3px; vertical-align: -2px; margin: 0 .35rem 0 .9rem; }

    .tgl-row td { background: var(--brand-light); color: var(--brand); font-weight: 600; border-top: 2px solid #cdd9e8; }
    .table-head th { background: var(--brand); color: #fff; font-weight: 600; border: 0; }
</style>
<script>
    // Jam digital 24 jam
    const jamEl = document.getElementById('jam');
    if (jamEl) {
        setInterval(() => {
            jamEl.textContent = new Date().toLocaleTimeString('id-ID', {
                hourCycle: 'h23', hour: '2-digit', minute: '2-digit', second: '2-digit'
            }).replace(/\./g, ':');
        }, 1000);
    }
    // Muat ulang otomatis tiap 5 menit supaya status ruangan selalu terbaru (berguna untuk layar TV)
    setTimeout(() => location.reload(), 5 * 60 * 1000);
</script>
@endpush

@section('content')
{{-- ===================== SELAMAT DATANG ===================== --}}
<section class="hero mb-4">
    <div class="position-relative" style="z-index:1">
        <h1>Selamat Datang di Layanan Peminjaman Ruang Rapat</h1>
        <p class="mb-4 col-lg-8">Ajukan penggunaan ruang rapat Diskominfotik secara online, pantau jadwal penggunaan satu bulan ke depan, dan cek status pengajuan Anda.</p>
        <a href="{{ route('booking.create') }}" class="btn btn-accent btn-lg me-2 mb-2">Ajukan Peminjaman</a>
        <a href="{{ route('booking.status') }}" class="btn btn-outline-light btn-lg mb-2">Cek Status</a>
    </div>
</section>

{{-- ===================== LOBI (dua tabel: Gedung B & Command Center) ===================== --}}
<section id="lobby" class="mb-5">
    <div class="lobby-screen">
        <div class="ls-header">
            <div>
                <small>Pemerintah Kabupaten Bandung Barat</small>
                <strong>Jadwal Penggunaan Ruang Rapat</strong>
            </div>
            <div class="ls-clock">
                <div class="time"><span id="jam">{{ now()->format('H:i:s') }}</span></div>
                <div class="date">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>

        <div class="ls-toolbar">
            <div>
                <span class="legend-box" style="background:#dc3545"></span>Sudah terisi
                <span class="legend-box" style="background:#198754"></span>Tersedia
                <span class="legend-box" style="background:#e5e7eb"></span>Sudah lewat
            </div>
            <div class="ls-nav">
                @if ($kalPrev)
                    <a class="btn btn-outline-light btn-sm" href="{{ route('beranda', ['bulan' => $kalPrev->format('Y-m'), 'ruangan' => $roomId]) }}#lobby">&laquo;</a>
                @else
                    <button class="btn btn-outline-light btn-sm" disabled>&laquo;</button>
                @endif
                <strong>{{ $kal->translatedFormat('F Y') }}</strong>
                @if ($kalNext)
                    <a class="btn btn-outline-light btn-sm" href="{{ route('beranda', ['bulan' => $kalNext->format('Y-m'), 'ruangan' => $roomId]) }}#lobby">&raquo;</a>
                @else
                    <button class="btn btn-outline-light btn-sm" disabled>&raquo;</button>
                @endif
            </div>
        </div>

        <div class="ls-body">
            @foreach ($rooms as $room)
                @php($list = $hariIni->get($room->id, collect()))
                <div class="ls-room">
                    <h3>
                        {{ $room->nama }}
                        <span class="ls-pill {{ $room->sedang ? 'busy' : 'free' }}">{{ $room->sedang ? 'Sedang digunakan' : 'Tersedia' }}</span>
                    </h3>
                    @forelse ($list as $b)
                        @php($st = $b->jam_selesai <= $now ? 'selesai' : ($b->jam_mulai <= $now ? 'berlangsung' : 'akan'))
                        <div class="ls-item {{ $st }}">
                            <div class="jam">{{ $b->jam }}</div>
                            <div>
                                <div class="nama">
                                    {{ $b->nama_kegiatan }}
                                    @if ($st === 'berlangsung')<span class="ls-tag">SEDANG BERLANGSUNG</span>@endif
                                </div>
                                <div class="meta">{{ $b->nama_penginisiasi }} &middot; {{ $b->asal_label }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="ls-kosong">Tidak ada kegiatan hari ini &mdash; ruangan tersedia.</div>
                    @endforelse

                    <div class="ls-cal">
                        <div class="ls-cal-title">Kalender {{ $kal->translatedFormat('F Y') }}</div>
                        @include('partials.kalender', ['room' => $room, 'kal' => $kal, 'items' => $kalBookings->get($room->id, collect())])
                    </div>
                </div>
            @endforeach
        </div>

        <div class="ls-footer">Agenda hari ini &middot; arahkan kursor ke tanggal merah untuk melihat kegiatannya &middot; diperbarui otomatis</div>
    </div>
</section>

{{-- ===================== JADWAL 1 BULAN KE DEPAN ===================== --}}
<section id="jadwal">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="h5 section-title mb-1">Jadwal Penggunaan Ruang Rapat</h2>
            <div class="text-muted small">
                {{ $mulai->translatedFormat('d F Y') }} &ndash; {{ $akhir->translatedFormat('d F Y') }}
                &middot; {{ $bookings->count() }} kegiatan
            </div>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter ruangan">
            <a href="{{ route('beranda', ['bulan' => request('bulan')]) }}#jadwal" class="btn {{ !$roomId ? 'btn-primary' : 'btn-outline-primary' }}">Semua Ruangan</a>
            @foreach ($rooms as $room)
                <a href="{{ route('beranda', ['ruangan' => $room->id, 'bulan' => request('bulan')]) }}#jadwal"
                   class="btn {{ $roomId == $room->id ? 'btn-primary' : 'btn-outline-primary' }}">{{ $room->nama }}</a>
            @endforeach
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-head">
                    <tr>
                        <th style="width:130px">Jam</th>
                        <th>Kegiatan</th>
                        <th>Ruangan</th>
                        <th>Penginisiasi</th>
                        <th>Asal (Dinas / Bidang / Seksi)</th>
                    </tr>
                </thead>
                @forelse ($perTanggal as $tgl => $items)
                    @php($c = \Illuminate\Support\Carbon::parse($tgl))
                    <tbody>
                        <tr class="tgl-row">
                            <td colspan="5">
                                {{ $c->translatedFormat('l, d F Y') }}
                                @if ($c->isToday())<span class="badge text-bg-warning ms-2">Hari ini</span>@endif
                                <span class="text-muted fw-normal ms-2 small">{{ $items->count() }} kegiatan</span>
                            </td>
                        </tr>
                        @foreach ($items as $b)
                            <tr>
                                <td class="text-nowrap fw-semibold">{{ $b->jam }}</td>
                                <td>{{ $b->nama_kegiatan }}</td>
                                <td>{{ $b->room->nama }}</td>
                                <td>{{ $b->nama_penginisiasi }}</td>
                                <td class="small">{{ $b->asal_label }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @empty
                    <tbody>
                        <tr><td colspan="5" class="text-center text-muted py-5">Belum ada kegiatan terjadwal pada periode ini.</td></tr>
                    </tbody>
                @endforelse
            </table>
        </div>
    </div>
    <p class="text-muted small mt-2">Hanya menampilkan kegiatan yang sudah disetujui. Ingin memakai ruangan? <a href="{{ route('booking.create') }}">Ajukan peminjaman</a>.</p>
</section>
@endsection
