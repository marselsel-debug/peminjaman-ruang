@extends('layouts.app')
@section('title', 'Akun Saya')

@section('content')
@include('admin._nav')

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Informasi Akun</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ auth()->user()->name }}</dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ auth()->user()->email }}</dd>
                    <dt class="col-sm-4">Peran</dt><dd class="col-sm-8">{{ auth()->user()->peran_label }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Ganti Password</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.akun.sandi') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Password lama</label>
                        <input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" autocomplete="current-password">
                        @error('password_lama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password baru (minimal 8 karakter)</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi password baru</label>
                        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                    </div>
                    <button class="btn btn-primary">Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
