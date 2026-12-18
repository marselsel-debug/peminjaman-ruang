@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
@include('admin._nav')

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Tambah Akun</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pengguna.store') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Peran</label>
                        <select name="role" class="form-select">
                            @foreach (\App\Models\User::PERAN as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('role', 'operator') === $kode)>{{ $label }}</option>
                            @endforeach
                        </select></div>
                    <div class="mb-3"><label class="form-label">Password (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control" required autocomplete="new-password"></div>
                    <button class="btn btn-primary w-100">Buat Akun</button>
                </form>
                <hr>
                <div class="small text-muted">
                    <strong>Admin</strong>: semua fitur.<br>
                    <strong>Operator</strong>: menyetujui / menolak pengajuan.<br>
                    <strong>Pimpinan</strong>: hanya melihat.
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        @foreach ($users as $u)
            <div class="card shadow-sm mb-3 {{ $u->aktif ? '' : 'border-secondary' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-semibold">{{ $u->email }}</div>
                            <div class="small text-muted">Dibuat {{ $u->created_at->translatedFormat('d M Y') }}</div>
                        </div>
                        <div>
                            @if ($u->id === auth()->id())<span class="badge text-bg-info">Anda</span>@endif
                            <span class="badge {{ $u->aktif ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-7">
                            <form method="POST" action="{{ route('admin.pengguna.update', $u) }}" class="row g-2 align-items-end">
                                @csrf @method('PUT')
                                <div class="col-sm-5"><label class="form-label small mb-0">Nama</label>
                                    <input type="text" name="name" value="{{ $u->name }}" class="form-control form-control-sm" required></div>
                                <div class="col-sm-4"><label class="form-label small mb-0">Peran</label>
                                    <select name="role" class="form-select form-select-sm">
                                        @foreach (\App\Models\User::PERAN as $kode => $label)
                                            <option value="{{ $kode }}" @selected($u->role === $kode)>{{ $label }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-sm-3">
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif{{ $u->id }}" @checked($u->aktif)>
                                        <label class="form-check-label small" for="aktif{{ $u->id }}">Aktif</label>
                                    </div>
                                    <button class="btn btn-sm btn-primary w-100">Simpan</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-5">
                            <form method="POST" action="{{ route('admin.pengguna.password', $u) }}" class="d-flex gap-2 align-items-end">
                                @csrf
                                <div class="flex-grow-1"><label class="form-label small mb-0">Reset password</label>
                                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Password baru" autocomplete="new-password"></div>
                                <button class="btn btn-sm btn-outline-primary">Reset</button>
                            </form>
                        </div>
                    </div>

                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="mt-3"
                              onsubmit="return confirm('Hapus akun {{ $u->name }}? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus akun</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
