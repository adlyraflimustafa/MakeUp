<x-layout-admin :title="'Pengguna Sistem'">
<div class="grid gap-5 lg:grid-cols-12">
    <div class="lg:col-span-8 space-y-3">
        @foreach ($daftar as $u)
            <div class="rounded-2xl border border-krem-300 bg-white p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-medium text-maroon-900">{{ $u->name }}</p>
                        <p class="text-xs text-maroon-950/55">{{ $u->email }} · {{ $u->no_hp }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="badge {{ $u->role === 'super_admin' ? 'bg-maroon-100 text-maroon-800 ring-maroon-200' : 'bg-krem-200 text-maroon-900 ring-krem-300' }}">
                            {{ $u->role === 'super_admin' ? 'Administrator Utama / Pemilik' : 'Pengelola Operasional' }}
                        </span>
                        <span class="badge {{ $u->aktif ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-stone-200 text-stone-700 ring-stone-300' }}">
                            {{ $u->aktif ? 'aktif' : 'nonaktif' }}
                        </span>
                    </div>
                </div>
                <details class="mt-3">
                    <summary class="cursor-pointer text-xs font-medium text-maroon-800">Ubah akun</summary>
                    <form method="POST" action="{{ route('admin.pengguna.update', $u) }}" class="mt-2 grid gap-2 sm:grid-cols-2">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $u->name }}" class="input-form !py-1.5 !text-xs" required>
                        <input type="email" name="email" value="{{ $u->email }}" class="input-form !py-1.5 !text-xs" required>
                        <input type="text" name="no_hp" value="{{ $u->no_hp }}" class="input-form !py-1.5 !text-xs" placeholder="Nomor HP">
                        <select name="role" class="input-form !py-1.5 !text-xs">
                            <option value="admin" @selected($u->role === 'admin')>Pengelola Operasional</option>
                            <option value="super_admin" @selected($u->role === 'super_admin')>Administrator Utama / Pemilik</option>
                        </select>
                        <input type="password" name="password" class="input-form !py-1.5 !text-xs" placeholder="Kata sandi baru (opsional)">
                        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="aktif" value="1" class="h-4 w-4 accent-maroon-800" @checked($u->aktif)> Akun aktif</label>
                        <div class="sm:col-span-2"><button class="tombol-garis w-full !py-1.5 !text-xs">Simpan</button></div>
                    </form>
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Nonaktifkan akun ini?')" class="mt-1">
                            @csrf @method('DELETE')
                            <button class="text-[11px] text-maroon-700 hover:underline">Nonaktifkan akun</button>
                        </form>
                    @endif
                </details>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.pengguna.store') }}" class="lg:col-span-4 space-y-3 self-start rounded-2xl border border-krem-300 bg-white p-5">
        @csrf
        <h2 class="font-display text-lg text-maroon-900">Tambah akun</h2>
        <input type="text" name="name" class="input-form" placeholder="Nama" required>
        <input type="email" name="email" class="input-form" placeholder="Email" required>
        <input type="text" name="no_hp" class="input-form" placeholder="Nomor HP">
        <select name="role" class="input-form">
            <option value="admin">Pengelola Operasional</option>
            <option value="super_admin">Administrator Utama / Pemilik</option>
        </select>
        <input type="password" name="password" class="input-form" placeholder="Kata sandi (min. 8)" required>
        <button class="tombol-utama w-full !py-2.5 !text-xs">Tambah akun</button>
        <p class="text-[11px] leading-relaxed text-maroon-950/50">
            Administrator Utama dapat mengelola seluruh sistem termasuk akun pengguna. Pengelola Operasional mengelola pemesanan,
            jadwal, pembayaran, dan portofolio.
        </p>
    </form>
</div>
</x-layout-admin>
