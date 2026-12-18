@extends('layouts.app')
@section('title', 'Detail Pengajuan')

@section('content')
@include('admin._nav')
<a href="{{ route('admin.index') }}" class="btn btn-link px-0 mb-2">&larr; Kembali</a>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h5>{{ $booking->nama_kegiatan }}</h5>
                    <span class="badge text-bg-{{ $booking->status_badge }} text-uppercase align-self-start">{{ $booking->status }}</span>
                </div>
                <dl class="row mb-0 mt-3">
                    <dt class="col-sm-4">Kode</dt><dd class="col-sm-8">{{ $booking->kode }}</dd>
                    <dt class="col-sm-4">Dikirim pada</dt>
                    <dd class="col-sm-8">{{ $booking->created_at->translatedFormat('l, d F Y') }}, pukul <strong>{{ $booking->created_at->format('H:i:s') }}</strong> WIB</dd>
                    <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>
                    <dt class="col-sm-4">Jam</dt><dd class="col-sm-8">{{ $booking->jam }}</dd>
                    <dt class="col-sm-4">Ruangan</dt><dd class="col-sm-8">{{ $booking->room->nama }}</dd>
                    <dt class="col-sm-4">Penginisiasi</dt><dd class="col-sm-8">{{ $booking->nama_penginisiasi }}</dd>
                    <dt class="col-sm-4">No. HP</dt><dd class="col-sm-8">{{ $booking->no_hp }}</dd>
                    @if ($booking->asal_dinas)
                        <dt class="col-sm-4">Asal Dinas</dt><dd class="col-sm-8">{{ $booking->asal_dinas }}</dd>
                    @endif
                    <dt class="col-sm-4">Bidang</dt><dd class="col-sm-8">{{ $booking->bidang->nama ?? '-' }}</dd>
                    <dt class="col-sm-4">Seksi</dt><dd class="col-sm-8">{{ $booking->seksi->nama ?? '-' }}</dd>
                    <dt class="col-sm-4">Jumlah peserta</dt><dd class="col-sm-8">{{ $booking->jumlah_peserta ?: '-' }}</dd>
                    <dt class="col-sm-4">Keterangan</dt><dd class="col-sm-8">{{ $booking->keterangan ?: '-' }}</dd>
                    @if ($booking->tata_tertib)
                        <dt class="col-sm-4">Tata tertib</dt><dd class="col-sm-8">{{ $booking->tata_tertib }}</dd>
                    @endif
                    <dt class="col-sm-4">Lampiran</dt>
                    <dd class="col-sm-8">
                        @if ($booking->file_path)
                            <a href="{{ route('admin.download', $booking) }}">{{ $booking->file_nama_asli }}</a>
                        @else - @endif
                    </dd>
                    @if ($booking->catatan_admin)
                        <dt class="col-sm-4">Catatan Admin</dt><dd class="col-sm-8">{{ $booking->catatan_admin }}</dd>
                    @endif
                    @if ($booking->dipindah_pada)
                        <dt class="col-sm-4">Dipindahkan</dt>
                        <dd class="col-sm-8">
                            {{ $booking->dipindah_pada->translatedFormat('d M Y H:i') }} WIB<br>
                            <span class="text-muted">Semula: {{ $booking->jadwal_asli }}</span>
                            @if ($booking->alasan_pindah)<br><span class="text-muted">Alasan: {{ $booking->alasan_pindah }}</span>@endif
                        </dd>
                    @endif
                    @if ($booking->status === 'dibatalkan')
                        <dt class="col-sm-4">Dibatalkan</dt>
                        <dd class="col-sm-8">
                            {{ optional($booking->dibatalkan_pada)->translatedFormat('d M Y H:i') }}
                            @if ($booking->alasan_batal) &mdash; {{ $booking->alasan_batal }}@endif
                        </dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Pengajuan lain yang berebut ruangan/hari yang sama --}}
        @if ($bersaing->isNotEmpty())
            <div class="card shadow-sm mt-3 border-danger">
                <div class="card-header bg-white"><strong>Pengajuan lain pada ruangan &amp; hari yang sama</strong>
                    <span class="text-muted small">(jam bertabrakan atau berdekatan)</span></div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light"><tr><th>Dikirim</th><th>Jam</th><th>Kegiatan / Penginisiasi</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($bersaing as $o)
                            <tr>
                                <td class="small text-nowrap">{{ $o->created_at->translatedFormat('D, d M') }}<br><strong>{{ $o->created_at->format('H:i:s') }}</strong></td>
                                <td class="small text-nowrap">{{ $o->jam }}</td>
                                <td class="small">{{ $o->nama_kegiatan }}<br><span class="text-muted">{{ $o->nama_penginisiasi }}</span></td>
                                <td><span class="badge text-bg-{{ $o->status_badge }} text-uppercase">{{ $o->status }}</span></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.show', $o) }}">Lihat</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        {{-- Keputusan --}}
        @if ($booking->status !== 'dibatalkan')
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white"><strong>Keputusan</strong></div>
                <div class="card-body">
                    @if (auth()->user()->bisaMemproses())
                        @error('catatan_admin')<div class="alert alert-danger">{{ $message }}</div>@enderror
                        <form method="POST" id="formKeputusan">
                            @csrf
                            <label class="form-label">Catatan (wajib jika menolak)</label>
                            <textarea name="catatan_admin" rows="3" class="form-control mb-3">{{ old('catatan_admin', $booking->catatan_admin) }}</textarea>
                            <button type="submit" class="btn btn-success"
                                    formaction="{{ route('admin.approve', $booking) }}">Setujui</button>
                            <button type="submit" class="btn btn-danger"
                                    formaction="{{ route('admin.reject', $booking) }}">Tolak</button>
                        </form>
                    @else
                        <div class="text-muted">Akun Anda berperan <strong>{{ auth()->user()->peran_label }}</strong> sehingga hanya dapat melihat pengajuan.</div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Pindahkan / geser jadwal --}}
        @if (auth()->user()->bisaMemproses() && in_array($booking->status, ['menunggu', 'disetujui'], true))
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white"><strong>Pindahkan / Geser Jadwal</strong></div>
                <div class="card-body">
                    @if ($errors->has('room_id') || $errors->has('tanggal') || $errors->has('alasan_pindah'))
                        <div class="alert alert-danger py-2 small mb-2">
                            @foreach (['room_id', 'tanggal', 'alasan_pindah'] as $f)@error($f)<div>{{ $message }}</div>@enderror @endforeach
                        </div>
                    @endif
                    <form method="POST" action="{{ route('admin.pindah', $booking) }}" id="formPindah" novalidate>
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small mb-0">Tanggal baru</label>
                            <input type="date" name="tanggal" min="{{ today()->toDateString() }}"
                                   value="{{ old('tanggal', $booking->tanggal->toDateString()) }}" class="form-control form-control-sm">
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">@include('admin._jam24', ['field' => 'jam_mulai', 'label' => 'Jam mulai', 'nilai' => old('jam_mulai', substr($booking->jam_mulai, 0, 5))])</div>
                            <div class="col-6">@include('admin._jam24', ['field' => 'jam_selesai', 'label' => 'Jam selesai', 'nilai' => old('jam_selesai', substr($booking->jam_selesai, 0, 5))])</div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-0">Ruangan</label>
                            <select name="room_id" class="form-select form-select-sm">
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}" @selected(old('room_id', $booking->room_id) == $room->id)>{{ $room->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small mb-0">Alasan pemindahan (opsional)</label>
                            <input type="text" name="alasan_pindah" maxlength="300" value="{{ old('alasan_pindah') }}" class="form-control form-control-sm"
                                   placeholder="Contoh: ruangan dipakai kegiatan pimpinan">
                        </div>
                        <button class="btn btn-warning btn-sm" onclick="return confirm('Pindahkan jadwal pengajuan ini?')">Pindahkan Jadwal</button>
                        <div class="form-text">Berlaku jam operasional 08:00 - 22:00 dan durasi minimal 30 menit. Status pengajuan tidak berubah.</div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Pemberitahuan --}}
        @php($bisaWaKeputusan = in_array($booking->status, ['disetujui', 'ditolak'], true))
        @php($bisaWaPindah = $booking->dipindah_pada && in_array($booking->status, ['menunggu', 'disetujui'], true))
        @if (($bisaWaKeputusan || $bisaWaPindah) && $booking->wa_nomor)
            <div class="card shadow-sm">
                <div class="card-header bg-white"><strong>Pemberitahuan ke Pemohon</strong></div>
                <div class="card-body">
                    @if ($bisaWaPindah)
                        <a class="btn btn-success mb-2 w-100" target="_blank" rel="noopener"
                           href="https://wa.me/{{ $booking->wa_nomor }}?text={{ rawurlencode($booking->pesan_whatsapp_pindah) }}">
                            WhatsApp: jadwal dipindahkan
                        </a>
                    @endif
                    @if ($bisaWaKeputusan)
                        <a class="btn btn-success mb-2 w-100" target="_blank" rel="noopener"
                           href="https://wa.me/{{ $booking->wa_nomor }}?text={{ rawurlencode($booking->pesan_whatsapp) }}">
                            WhatsApp: pengajuan {{ $booking->status }}
                        </a>
                    @endif
                    <div class="small text-muted mb-2">Membuka WhatsApp dengan pesan sudah terisi. Anda tinggal menekan kirim.</div>
                    @if ($booking->status === 'disetujui')
                        <a class="btn btn-outline-primary btn-sm" target="_blank" href="{{ route('booking.bukti', $booking->kode) }}">Lihat / cetak bukti persetujuan</a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Gabungkan dropdown jam + menit ke input tersembunyi (HH:MM)
    function syncJam(id) {
        const h = document.getElementById(id + '_h');
        const m = document.getElementById(id + '_m');
        if (!h) return;
        if (h.value !== '' && m.value === '') m.value = '00';
        document.getElementById(id).value = (h.value !== '' && m.value !== '') ? h.value + ':' + m.value : '';
    }
    ['jam_mulai', 'jam_selesai'].forEach(id => {
        const hidden = document.getElementById(id);
        if (!hidden) return;
        const v = (hidden.value || '').split(':');
        if (v[0]) document.getElementById(id + '_h').value = v[0];
        if (v[1]) document.getElementById(id + '_m').value = v[1].substring(0, 2);
        ['_h', '_m'].forEach(s => document.getElementById(id + s).addEventListener('change', () => syncJam(id)));
    });
    const formPindah = document.getElementById('formPindah');
    if (formPindah) formPindah.addEventListener('submit', () => { syncJam('jam_mulai'); syncJam('jam_selesai'); });
</script>
@endpush
