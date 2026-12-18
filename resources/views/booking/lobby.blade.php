<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="60">
    <title>Layar Lobby - Jadwal Ruang Rapat</title>
    <style>
        :root { --brand:#0B3C6F; --brand-dark:#082B50; --accent:#C9A227; }
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; background: var(--brand-dark); color:#fff; font-family:"Segoe UI",system-ui,Arial,sans-serif; display:flex; flex-direction:column; }
        header { display:flex; align-items:center; justify-content:space-between; gap:1.5rem; padding:1.2rem 2.5rem; background:var(--brand); border-bottom:5px solid var(--accent); }
        .brand { display:flex; align-items:center; gap:1.2rem; }
        .brand-logo { height:80px; width:auto; }
        .brand small { display:block; letter-spacing:.1em; text-transform:uppercase; opacity:.8; font-size:.9rem; }
        .brand strong { font-size:1.9rem; line-height:1.15; }
        .clock { text-align:right; }
        .clock .time { font-size:3rem; font-weight:700; line-height:1; font-variant-numeric:tabular-nums; }
        .clock .date { font-size:1.1rem; opacity:.9; }
        main { flex:1; display:grid; grid-template-columns:repeat(auto-fit,minmax(420px,1fr)); gap:1.5rem; padding:1.5rem 2.5rem; }
        .room { background:#fff; color:#1F2937; border-radius:14px; overflow:hidden; display:flex; flex-direction:column; }
        .room h2 { margin:0; padding:1rem 1.5rem; background:var(--accent); color:#1b1b1b; font-size:1.7rem; }
        .item { display:flex; gap:1.2rem; padding:1rem 1.5rem; border-bottom:1px solid #e5e7eb; align-items:flex-start; }
        .item .jam { font-size:1.4rem; font-weight:700; min-width:150px; color:var(--brand); font-variant-numeric:tabular-nums; }
        .item .nama { font-size:1.35rem; font-weight:600; }
        .item .meta { font-size:1rem; color:#6b7280; margin-top:.15rem; }
        .item.selesai { opacity:.45; }
        .item.berlangsung { background:#e8f5ec; border-left:8px solid #198754; }
        .tag { display:inline-block; font-size:.8rem; font-weight:700; padding:.1rem .6rem; border-radius:99px; margin-left:.5rem; vertical-align:middle; }
        .tag.on { background:#198754; color:#fff; }
        .kosong { padding:2.5rem 1.5rem; font-size:1.4rem; color:#198754; font-weight:600; }
        footer { padding:.8rem 2.5rem; background:#06223f; font-size:1rem; opacity:.9; text-align:center; }
    </style>
</head>
<body>
@php($now = now()->format('H:i:s'))
<header>
    <div class="brand">
        @include('partials.logo', ['class' => 'brand-logo'])
        <div>
            <small>Pemerintah Kabupaten Bandung Barat</small>
            <strong>Jadwal Penggunaan Ruang Rapat</strong>
        </div>
    </div>
    <div class="clock">
        <div class="time" id="jam">{{ now()->format('H:i:s') }}</div>
        <div class="date">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
</header>

<main>
    @foreach ($rooms as $room)
        @php($list = $hariIni->get($room->id, collect()))
        <section class="room">
            <h2>{{ $room->nama }}</h2>
            @forelse ($list as $b)
                @php($status = $b->jam_selesai <= $now ? 'selesai' : ($b->jam_mulai <= $now ? 'berlangsung' : 'akan'))
                <div class="item {{ $status }}">
                    <div class="jam">{{ $b->jam }}</div>
                    <div>
                        <div class="nama">{{ $b->nama_kegiatan }}
                            @if ($status === 'berlangsung')<span class="tag on">SEDANG BERLANGSUNG</span>@endif
                        </div>
                        <div class="meta">{{ $b->nama_penginisiasi }} &middot; {{ $b->bidang->nama }}@if($b->seksi) / {{ $b->seksi->nama }}@endif</div>
                    </div>
                </div>
            @empty
                <div class="kosong">Tidak ada kegiatan hari ini &mdash; ruangan tersedia.</div>
            @endforelse
        </section>
    @endforeach
</main>

<footer>Untuk meminjam ruang rapat, ajukan melalui aplikasi Layanan Peminjaman Ruang Rapat &middot; Diskominfotik Kabupaten Bandung Barat</footer>

<script>
    const el = document.getElementById('jam');
    setInterval(() => {
        el.textContent = new Date().toLocaleTimeString('id-ID', {hour12: false}).replace(/\./g, ':');
    }, 1000);
</script>
</body>
</html>
