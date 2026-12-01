<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        return view('admin.pengguna.index', [
            'daftar' => User::orderByRaw("role = 'super_admin' desc")->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.pengguna.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'super_admin'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);
        $data['aktif'] = true;

        User::create($data);

        return back()->with('sukses', 'Akun pengguna ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return redirect()->route('admin.pengguna.index');
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'super_admin'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $aktif = $request->boolean('aktif');
        $tetapSuperAdminAktif = $data['role'] === 'super_admin' && $aktif;

        if ($pengguna->id === auth()->id() && ! $tetapSuperAdminAktif) {
            return back()->withInput()->withErrors(['pengguna' => 'Anda tidak dapat menonaktifkan atau menurunkan peran akun sendiri.']);
        }

        if ($pengguna->isSuperAdmin() && $pengguna->aktif && ! $tetapSuperAdminAktif
            && User::where('role', 'super_admin')->where('aktif', true)->count() <= 1) {
            return back()->withInput()->withErrors(['pengguna' => 'Minimal harus ada satu Super Admin aktif.']);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $data['aktif'] = $aktif;
        $pengguna->update($data);

        return back()->with('sukses', 'Akun pengguna diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->withErrors(['pengguna' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        if ($pengguna->isSuperAdmin() && User::where('role', 'super_admin')->where('aktif', true)->count() <= 1) {
            return back()->withErrors(['pengguna' => 'Minimal harus ada satu Super Admin aktif.']);
        }

        $pengguna->update(['aktif' => false]);

        return back()->with('sukses', 'Akun dinonaktifkan.');
    }
}
