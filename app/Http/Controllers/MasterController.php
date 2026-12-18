<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksRole;
use App\Models\Bidang;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Seksi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola data master: ruangan, bidang, seksi (khusus admin). */
class MasterController extends Controller
{
    use ChecksRole;

    public function index()
    {
        $this->hanyaPeran('admin');

        return view('admin.master', [
            'rooms' => Room::orderBy('id')->get(),
            'bidangs' => Bidang::with(['seksis' => fn ($q) => $q->orderBy('id')])->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        $this->hanyaPeran('admin');

        if ($jenis === 'ruangan') {
            $d = $request->validate([
                'nama' => 'required|string|max:100|unique:rooms,nama',
                'kapasitas' => 'nullable|integer|min:1|max:1000',
            ], ['nama.unique' => 'Nama ruangan sudah ada.']);
            Room::create(['nama' => $d['nama'], 'kapasitas' => $request->filled('kapasitas') ? (int) $d['kapasitas'] : null]);
        } elseif ($jenis === 'bidang') {
            $d = $request->validate(['nama' => 'required|string|max:200|unique:bidangs,nama'], ['nama.unique' => 'Nama bidang sudah ada.']);
            Bidang::create(['nama' => $d['nama']]);
        } else { // seksi
            $d = $request->validate([
                'bidang_id' => 'required|exists:bidangs,id',
                'nama' => 'required|string|max:200',
            ]);
            if (Seksi::where('bidang_id', $d['bidang_id'])->where('nama', $d['nama'])->exists()) {
                return back()->with('error', 'Seksi dengan nama itu sudah ada pada bidang tersebut.');
            }
            Seksi::create($d);
        }

        return back()->with('success', 'Data ' . $jenis . ' berhasil ditambahkan.');
    }

    public function update(Request $request, string $jenis, int $id)
    {
        $this->hanyaPeran('admin');

        if ($jenis === 'ruangan') {
            $room = Room::findOrFail($id);
            $d = $request->validate([
                'nama' => ['required', 'string', 'max:100', Rule::unique('rooms', 'nama')->ignore($room->id)],
                'kapasitas' => 'nullable|integer|min:1|max:1000',
            ], ['nama.unique' => 'Nama ruangan sudah ada.']);
            $room->update(['nama' => $d['nama'], 'kapasitas' => $request->filled('kapasitas') ? (int) $d['kapasitas'] : null]);
        } elseif ($jenis === 'bidang') {
            $bidang = Bidang::findOrFail($id);
            $d = $request->validate([
                'nama' => ['required', 'string', 'max:200', Rule::unique('bidangs', 'nama')->ignore($bidang->id)],
            ], ['nama.unique' => 'Nama bidang sudah ada.']);
            $bidang->update($d);
        } else {
            $seksi = Seksi::findOrFail($id);
            $d = $request->validate(['nama' => 'required|string|max:200']);
            if (Seksi::where('bidang_id', $seksi->bidang_id)->where('nama', $d['nama'])->where('id', '!=', $seksi->id)->exists()) {
                return back()->with('error', 'Seksi dengan nama itu sudah ada pada bidang tersebut.');
            }
            $seksi->update($d);
        }

        return back()->with('success', 'Data ' . $jenis . ' berhasil diperbarui.');
    }

    public function destroy(string $jenis, int $id)
    {
        $this->hanyaPeran('admin');

        $pakai = match ($jenis) {
            'ruangan' => Booking::where('room_id', $id)->exists(),
            'bidang' => Booking::where('bidang_id', $id)->exists(),
            default => Booking::where('seksi_id', $id)->exists(),
        };
        if ($pakai) {
            return back()->with('error', 'Tidak bisa dihapus karena sudah dipakai pada pengajuan. Ubah namanya saja jika perlu.');
        }

        try {
            match ($jenis) {
                'ruangan' => Room::findOrFail($id)->delete(),
                'bidang' => Bidang::findOrFail($id)->delete(),   // seksi di bawahnya ikut terhapus
                default => Seksi::findOrFail($id)->delete(),
            };
        } catch (QueryException $e) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih terkait dengan data lain.');
        }

        return back()->with('success', 'Data ' . $jenis . ' dihapus.');
    }
}
