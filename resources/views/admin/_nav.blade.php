@php($u = auth()->user())
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.index', 'admin.show') ? 'active' : '' }}" href="{{ route('admin.index') }}">Pengajuan</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.rekap', 'admin.rekap.unduh') ? 'active' : '' }}" href="{{ route('admin.rekap') }}">Rekap Bulanan</a></li>
        @if ($u->isAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.master') ? 'active' : '' }}" href="{{ route('admin.master') }}">Data Master</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pengguna') ? 'active' : '' }}" href="{{ route('admin.pengguna') }}">Pengguna</a></li>
        @endif
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.akun') ? 'active' : '' }}" href="{{ route('admin.akun') }}">Akun Saya</a></li>
    </ul>
    <span class="small text-muted">Masuk sebagai <strong>{{ $u->name }}</strong> <span class="badge text-bg-secondary">{{ $u->peran_label }}</span></span>
</div>
