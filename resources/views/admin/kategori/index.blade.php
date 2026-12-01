<x-layout-admin :title="'Kategori Layanan'">
<div class="grid gap-5 lg:grid-cols-12">
    <div class="lg:col-span-8 overflow-hidden rounded-2xl border border-krem-300 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-krem-100 text-left text-xs uppercase tracking-wide text-maroon-950/55">
                <tr><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">Portofolio</th><th class="px-4 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-krem-200">
                @foreach ($daftar as $k)
                    <tr>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="flex flex-wrap items-center gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="nama" value="{{ $k->nama }}" class="input-form !w-40 !py-1.5 !text-xs" required>
                                <input type="text" name="deskripsi" value="{{ $k->deskripsi }}" class="input-form !w-56 !py-1.5 !text-xs" placeholder="Deskripsi singkat">
                                <input type="number" name="urutan" value="{{ $k->urutan }}" class="input-form !w-16 !py-1.5 !text-xs">
                                <button class="text-xs font-medium text-maroon-800 hover:underline">Simpan</button>
                            </form>
                        </td>
                        <td class="px-4 py-3">{{ $k->paket_count }}</td>
                        <td class="px-4 py-3">{{ $k->portofolio_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-maroon-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="lg:col-span-4 space-y-3 rounded-2xl border border-krem-300 bg-white p-5">
        @csrf
        <h2 class="font-display text-lg text-maroon-900">Kategori baru</h2>
        <input type="text" name="nama" class="input-form" placeholder="Nama kategori" required>
        <textarea name="deskripsi" rows="2" class="input-form" placeholder="Deskripsi singkat"></textarea>
        <input type="number" name="urutan" class="input-form" placeholder="Urutan tampil" value="0">
        <button class="tombol-utama w-full !py-2.5 !text-xs">Tambah kategori</button>
    </form>
</div>
</x-layout-admin>
