@extends('layouts.app')
@section('title', 'Data Master')

@section('content')
@include('admin._nav')

@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="row g-4">
    {{-- ================= RUANGAN ================= --}}
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Ruangan</strong></div>
            <div class="card-body">
                @foreach ($rooms as $r)
                    <div class="d-flex gap-2 mb-2 align-items-center">
                        <form method="POST" action="{{ route('admin.master.update', ['jenis' => 'ruangan', 'id' => $r->id]) }}" class="d-flex gap-2 flex-grow-1">
                            @csrf @method('PUT')
                            <input type="text" name="nama" value="{{ $r->nama }}" class="form-control form-control-sm" required>
                            <input type="number" name="kapasitas" min="1" value="{{ $r->kapasitas }}" class="form-control form-control-sm" style="max-width:90px" placeholder="Kapasitas">
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.master.destroy', ['jenis' => 'ruangan', 'id' => $r->id]) }}"
                              onsubmit="return confirm('Hapus ruangan {{ $r->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                @endforeach

                <hr>
                <div class="small fw-semibold mb-2">Tambah ruangan</div>
                <form method="POST" action="{{ route('admin.master.store', 'ruangan') }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama ruangan" required>
                    <input type="number" name="kapasitas" min="1" class="form-control form-control-sm" style="max-width:90px" placeholder="Kapasitas">
                    <button class="btn btn-sm btn-primary">Tambah</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= BIDANG & SEKSI ================= --}}
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white"><strong>Tambah Bidang</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.master.store', 'bidang') }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama bidang / sekretariat" required>
                    <button class="btn btn-sm btn-primary">Tambah</button>
                </form>
            </div>
        </div>

        @foreach ($bidangs as $b)
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white">
                    <div class="d-flex gap-2 align-items-center">
                        <form method="POST" action="{{ route('admin.master.update', ['jenis' => 'bidang', 'id' => $b->id]) }}" class="d-flex gap-2 flex-grow-1">
                            @csrf @method('PUT')
                            <input type="text" name="nama" value="{{ $b->nama }}" class="form-control form-control-sm fw-semibold" required>
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.master.destroy', ['jenis' => 'bidang', 'id' => $b->id]) }}"
                              onsubmit="return confirm('Hapus bidang {{ $b->nama }} beserta seluruh seksinya?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @forelse ($b->seksis as $s)
                        <div class="d-flex gap-2 mb-2 align-items-center">
                            <form method="POST" action="{{ route('admin.master.update', ['jenis' => 'seksi', 'id' => $s->id]) }}" class="d-flex gap-2 flex-grow-1">
                                @csrf @method('PUT')
                                <input type="text" name="nama" value="{{ $s->nama }}" class="form-control form-control-sm" required>
                                <button class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.master.destroy', ['jenis' => 'seksi', 'id' => $s->id]) }}"
                                  onsubmit="return confirm('Hapus seksi {{ $s->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <div class="text-muted small mb-2">Belum ada seksi pada bidang ini.</div>
                    @endforelse

                    <form method="POST" action="{{ route('admin.master.store', 'seksi') }}" class="d-flex gap-2 mt-3">
                        @csrf
                        <input type="hidden" name="bidang_id" value="{{ $b->id }}">
                        <input type="text" name="nama" class="form-control form-control-sm" placeholder="Tambah seksi baru di bidang ini" required>
                        <button class="btn btn-sm btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
<p class="text-muted small mt-2">Nama yang sudah dipakai pada pengajuan tidak bisa dihapus, tetapi masih bisa diganti namanya.</p>
@endsection
