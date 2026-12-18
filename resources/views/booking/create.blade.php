@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Pengajuan Peminjaman Ruang Rapat</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        <strong>Operating Hours:</strong> Pukul 08:00 - 22:00 WIB
                        <br><strong>Minimal durasi:</strong> 30 menit
                    </p>

                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="row g-3">
                            <!-- Nama Kegiatan -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Nama Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}"
                                       class="form-control @error('nama_kegiatan') is-invalid @enderror"
                                       placeholder="Contoh: Rapat proyek bulanan">
                                @error('nama_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" min="{{ today()->toDateString() }}" value="{{ old('tanggal') }}"
                                       class="form-control @error('tanggal') is-invalid @enderror"
                                       aria-describedby="tanggalHelp">
                                <div id="tanggalHelp" class="form-text">Pilih tanggal hari ini atau di masa depan</div>
                                @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jam Mulai & Selesai -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Jam Peminjaman <span class="text-danger">*</span></label>
                                <small class="text-muted d-block">
                                    Format: HH:MM (24 jam)<br>
                                    Operating Hours: 08:00 - 22:00<br>
                                    Minimal durasi: 30 menit
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jam Mulai</label>
                                {{-- Isian yang dikirim ke server (diisi otomatis oleh script dari dropdown di bawah) --}}
                                <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                                <div class="input-group">
                                    <select class="form-select @error('jam_mulai') is-invalid @enderror" id="jam_mulai_h" aria-label="Jam Mulai - jam">
                                        <option value="">HH</option>
                                        @foreach (range(0, 23) as $h)
                                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                                        @endforeach
                                    </select>
                                    <span class="input-group-text">:</span>
                                    <select class="form-select @error('jam_mulai') is-invalid @enderror" id="jam_mulai_m" aria-label="Jam Mulai - menit">
                                        <option value="">MM</option>
                                        @foreach (range(0, 55, 5) as $m)
                                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-text">Pilih jam mulai peminjaman</div>
                                @error('jam_mulai')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jam Selesai</label>
                                <input type="hidden" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}">
                                <div class="input-group">
                                    <select class="form-select @error('jam_selesai') is-invalid @enderror" id="jam_selesai_h" aria-label="Jam Selesai - jam">
                                        <option value="">HH</option>
                                        @foreach (range(0, 23) as $h)
                                            <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                                        @endforeach
                                    </select>
                                    <span class="input-group-text">:</span>
                                    <select class="form-select @error('jam_selesai') is-invalid @enderror" id="jam_selesai_m" aria-label="Jam Selesai - menit">
                                        <option value="">MM</option>
                                        @foreach (range(0, 55, 5) as $m)
                                            <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-text">Pilih jam selesai peminjaman</div>
                                @error('jam_selesai')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>

                            <!-- Ruangan -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Ruangan <span class="text-danger">*</span></label>
                                <select name="room_id" class="form-select @error('room_id') is-invalid @enderror">
                                    <option value="">-- Pilih ruangan --</option>
                                    @foreach ($rooms as $room)
                                        <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
                                            {{ $room->nama }}@if($room->kapasitas) (kapasitas ±{{ $room->kapasitas }} orang)@endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penginisiasi -->
                            <div class="col-md-6">
                                <label class="form-label">Penginisiasi Rapat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_penginisiasi" value="{{ old('nama_penginisiasi') }}"
                                       class="form-control @error('nama_penginisiasi') is-invalid @enderror">
                                @error('nama_penginisiasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                       class="form-control @error('no_hp') is-invalid @enderror"
                                       placeholder="Contoh: 081234567890">
                                @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Asal Dinas (opsional) -->
                            <div class="col-12">
                                <label class="form-label">Asal Dinas / Instansi <span class="text-muted small">(opsional)</span></label>
                                <input type="text" name="asal_dinas" id="asal_dinas" value="{{ old('asal_dinas') }}" maxlength="150"
                                       class="form-control @error('asal_dinas') is-invalid @enderror"
                                       placeholder="Contoh: Dinas Kesehatan (isi hanya jika berasal dari dinas lain)">
                                <div class="form-text">Cukup ketik nama dinasnya. Jika diisi, pilihan Bidang dan Seksi di bawah tidak wajib diisi.</div>
                                @error('asal_dinas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Bidang & Seksi -->
                            <div class="col-md-6">
                                <label class="form-label">Bidang <span class="text-danger" id="reqBidang">*</span></label>
                                <select name="bidang_id" id="bidang" class="form-select @error('bidang_id') is-invalid @enderror">
                                    <option value="">-- Pilih bidang --</option>
                                    @foreach ($bidangs as $b)
                                        <option value="{{ $b->id }}" @selected(old('bidang_id') == $b->id)>{{ $b->nama }}</option>
                                    @endforeach
                                </select>
                                @error('bidang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Seksi</label>
                                <select name="seksi_id" id="seksi" class="form-select @error('seksi_id') is-invalid @enderror">
                                    <option value="">-- Pilih bidang dulu --</option>
                                </select>
                                @error('seksi_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Keterangan -->
                            <div class="col-12">
                                <label class="form-label">Keterangan / Kebutuhan</label>
                                <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Contoh: kebutuhan proyektor, sound system, dll.">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Jumlah Peserta</label>
                                <input type="number" name="jumlah_peserta" min="1" max="1000" value="{{ old('jumlah_peserta') }}"
                                       class="form-control @error('jumlah_peserta') is-invalid @enderror"
                                       placeholder="Contoh: 20">
                                @error('jumlah_peserta')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Tata Tertib</label>
                                <textarea name="tata_tertib" rows="3" class="form-control @error('tata_tertib') is-invalid @enderror"
                                          placeholder="Contoh: Hadir tepat waktu, membawa alat presentasi, membersihkan ruangan setelah digunakan.">{{ old('tata_tertib') }}</textarea>
                                @error('tata_tertib')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- File -->
                            <div class="col-12">
                                <label class="form-label">Lampiran Surat Permohonan / Undangan (opsional)</label>
                                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, DOC, DOCX, JPG, atau PNG. Maksimal 2 MB.</div>
                                @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol Submit -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                    <span id="submitText">Kirim Pengajuan</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar kanan: Jadwal Terdekat -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Jadwal Terdekat (Disetujui)</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($upcoming as $u)
                            <li class="list-group-item">
                                <div class="fw-semibold">{{ $u->nama_kegiatan }}</div>
                                <div class="small text-muted">
                                    {{ $u->tanggal->translatedFormat('d M Y') }} &middot; {{ $u->jam }}<br>{{ $u->room->nama }}
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada jadwal.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('beranda') }}#lobby" class="text-primary small">Lihat kalender &amp; jadwal 1 bulan &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ---------- Seksi mengikuti bidang ----------
const seksiByBidang = @json($bidangs->mapWithKeys(fn ($b) => [$b->id => $b->seksis->map(fn ($s) => ['id' => $s->id, 'nama' => $s->nama])->values()]));
const oldSeksi = @json(old('seksi_id'));
const bidangEl = document.getElementById('bidang');
const seksiEl = document.getElementById('seksi');

function isiSeksi() {
    const list = seksiByBidang[bidangEl.value] || [];
    seksiEl.innerHTML = '';
    const first = document.createElement('option');
    first.value = '';
    first.textContent = bidangEl.value ? (list.length ? '-- Pilih seksi --' : '(tidak ada seksi)') : '-- Pilih bidang dulu --';
    seksiEl.appendChild(first);
    list.forEach(s => {
        const o = document.createElement('option');
        o.value = s.id;
        o.textContent = s.nama;
        if (String(oldSeksi) === String(s.id)) o.selected = true;
        seksiEl.appendChild(o);
    });
}
bidangEl.addEventListener('change', isiSeksi);
isiSeksi();

// ---------- Jam 24 jam: gabungkan dropdown jam + menit ke isian tersembunyi (HH:MM) ----------
function syncJam(fieldId) {
    const h = document.getElementById(fieldId + '_h');
    const m = document.getElementById(fieldId + '_m');
    const hidden = document.getElementById(fieldId);

    // Jika hanya jam dipilih, menit otomatis 00
    if (h.value !== '' && m.value === '') {
        m.value = '00';
    }
    hidden.value = (h.value !== '' && m.value !== '') ? h.value + ':' + m.value : '';
}

['jam_mulai', 'jam_selesai'].forEach(id => {
    // pulihkan pilihan lama jika form gagal dan dimuat ulang
    const lama = (document.getElementById(id).value || '').split(':');
    if (lama[0]) document.getElementById(id + '_h').value = lama[0];
    if (lama[1]) document.getElementById(id + '_m').value = lama[1].substring(0, 2);

    ['_h', '_m'].forEach(s => {
        document.getElementById(id + s).addEventListener('change', () => syncJam(id));
    });
});

// ---------- Validasi di browser (server tetap memeriksa ulang) ----------
document.querySelector('form').addEventListener('submit', function (e) {
    syncJam('jam_mulai');
    syncJam('jam_selesai');

    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    if (!mulai || !selesai) {
        alert('Pilih jam mulai dan jam selesai terlebih dahulu.');
        e.preventDefault();
        return;
    }

    const toMenit = v => parseInt(v.split(':')[0], 10) * 60 + parseInt(v.split(':')[1], 10);
    const mulaiTotal = toMenit(mulai);
    const selesaiTotal = toMenit(selesai);
    const OPERATING_START = 8 * 60;   // 08:00
    const OPERATING_END = 22 * 60;    // 22:00

    if (mulaiTotal < OPERATING_START) {
        alert('Jam mulai harus pukul 08:00 atau setelahnya!');
        e.preventDefault();
        return;
    }
    if (selesaiTotal > OPERATING_END) {
        alert('Jam selesai harus pukul 22:00 atau sebelumnya!');
        e.preventDefault();
        return;
    }
    if (selesaiTotal - mulaiTotal < 30) {
        alert('Durasi peminjaman minimal 30 menit!');
        e.preventDefault();
        return;
    }
});

// ---------- Asal dinas diisi => bidang & seksi tidak wajib ----------
const dinasEl = document.getElementById('asal_dinas');
const reqBidang = document.getElementById('reqBidang');
function aturWajibBidang() {
    reqBidang.style.display = dinasEl.value.trim() ? 'none' : 'inline';
}
dinasEl.addEventListener('input', aturWajibBidang);
aturWajibBidang();
</script>
@endpush
