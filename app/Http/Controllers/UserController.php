<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use ChecksRole;

    public function index()
    {
        $this->hanyaPeran('admin');

        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $this->hanyaPeran('admin');

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'aktif' => true,
        ]);

        return back()->with('success', "Akun {$data['name']} berhasil dibuat.");
    }

    public function update(Request $request, User $user)
    {
        $this->hanyaPeran('admin');

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'role' => ['required', Rule::in(array_keys(User::PERAN))],
        ]);
        $aktif = $request->boolean('aktif');

        if ($user->id === $request->user()->id && (!$aktif || $data['role'] !== 'admin')) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan atau menurunkan peran akun Anda sendiri.');
        }

        if ($user->isAdmin() && $user->aktif && (!$aktif || $data['role'] !== 'admin') && $this->adminAktifLain($user) === 0) {
            return back()->with('error', 'Minimal harus ada satu admin yang aktif.');
        }

        $user->update(['name' => $data['name'], 'role' => $data['role'], 'aktif' => $aktif]);

        return back()->with('success', "Akun {$user->name} diperbarui.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->hanyaPeran('admin');

        $request->validate(['password' => 'required|string|min:8'], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Password {$user->name} berhasil direset.");
    }

    public function destroy(Request $request, User $user)
    {
        $this->hanyaPeran('admin');

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        if ($user->isAdmin() && $user->aktif && $this->adminAktifLain($user) === 0) {
            return back()->with('error', 'Minimal harus ada satu admin yang aktif.');
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$nama} dihapus.");
    }

    private function adminAktifLain(User $user): int
    {
        return User::where('role', 'admin')->where('aktif', true)->where('id', '!=', $user->id)->count();
    }
}
