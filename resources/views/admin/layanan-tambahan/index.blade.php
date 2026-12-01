<x-layout-admin :title="'Layanan Tambahan'">
<div class="mb-5 grid gap-3 sm:grid-cols-3">
    <div class="rounded-2xl border border-black/5 bg-white p-4"><p class="text-xs font-medium text-[#8A8C91]">Total layanan</p><p class="mt-2 text-2xl font-bold text-[#232427]">{{ $daftar->total() }}</p></div>
    <div class="rounded-2xl border border-black/5 bg-white p-4"><p class="text-xs font-medium text-[#8A8C91]">Layanan aktif</p><p class="mt-2 text-2xl font-bold text-[#7A263A]">{{ \App\Models\LayananTambahan::where('aktif', true)->count() }}</p></div>
    <div class="rounded-2xl border border-black/5 bg-white p-4"><p class="text-xs font-medium text-[#8A8C91]">Sudah digunakan</p><p class="mt-2 text-2xl font-bold text-[#232427]">{{ \App\Models\PemesananLayanan::distinct('layanan_tambahan_id')->count('layanan_tambahan_id') }}</p></div>
</div>
<div class="grid gap-5 xl:grid-cols-12">
    <section class="space-y-3 xl:col-span-8">
        @forelse ($daftar as $layanan)
            <article class="rounded-2xl border border-black/5 bg-white p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-semibold text-[#232427]">{{ $layanan->nama }}</h2>
                            <span class="badge {{ $layanan->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $layanan->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            @if ($layanan->per_orang)<span class="badge bg-[#F5E9EC] text-[#7A263A]">Per orang</span>@endif
                        </div>
                        <p class="mt-1 text-xs text-[#777980]">{{ $layanan->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                        <p class="mt-3 text-sm font-bold text-[#7A263A]">Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}</p>
                        <p class="mt-1 text-[10px] text-[#9A9BA0]">Digunakan {{ $layanan->pemesanan_count }} kali dalam transaksi</p>
                    </div>
                    <details class="w-full sm:w-auto">
                        <summary class="cursor-pointer rounded-full border border-black/10 px-4 py-2 text-center text-xs font-semibold text-[#55575C] hover:bg-[#F5E9EC] hover:text-[#7A263A]">Ubah data</summary>
                        <form method="POST" action="{{ route('admin.layanan-tambahan.update', $layanan) }}" class="mt-3 grid gap-3 rounded-xl bg-[#F4F5F5] p-4 sm:min-w-[320px]">
                            @csrf @method('PUT')
                            <div><label class="label-form">Nama layanan</label><input name="nama" value="{{ $layanan->nama }}" class="input-form" required></div>
                            <div><label class="label-form">Deskripsi</label><textarea name="deskripsi" rows="2" class="input-form">{{ $layanan->deskripsi }}</textarea></div>
                            <div><label class="label-form">Harga (Rp)</label><input type="number" name="harga" min="0" step="1000" value="{{ (int) $layanan->harga }}" class="input-form" required></div>
                            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="per_orang" value="1" @checked($layanan->per_orang) class="accent-[#7A263A]"> Harga dihitung per orang</label>
                            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="aktif" value="1" @checked($layanan->aktif) class="accent-[#7A263A]"> Tampilkan kepada klien</label>
                            <button class="tombol-utama w-full">Simpan perubahan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.layanan-tambahan.destroy', $layanan) }}" onsubmit="return confirm('Hapus atau nonaktifkan layanan ini?')" class="mt-2">
                            @csrf @method('DELETE')
                            <button class="w-full rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus / nonaktifkan</button>
                        </form>
                    </details>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-black/15 bg-white p-10 text-center"><p class="font-semibold text-[#414348]">Belum ada layanan tambahan</p><p class="mt-1 text-xs text-[#8A8C91]">Tambahkan layanan seperti hairdo, aksesori, atau transportasi.</p></div>
        @endforelse
        <div>{{ $daftar->links() }}</div>
    </section>
    <form method="POST" action="{{ route('admin.layanan-tambahan.store') }}" class="h-fit space-y-4 rounded-2xl border border-black/5 bg-white p-5 xl:col-span-4">
        @csrf
        <div><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#7A263A]">Katalog tambahan</p><h2 class="mt-2 text-lg font-bold text-[#232427]">Tambah layanan</h2><p class="mt-1 text-xs leading-relaxed text-[#777980]">Layanan aktif otomatis tersedia pada formulir pemesanan klien.</p></div>
        <div><label class="label-form">Nama layanan</label><input name="nama" class="input-form" placeholder="Contoh: Hairdo" required></div>
        <div><label class="label-form">Deskripsi</label><textarea name="deskripsi" rows="3" class="input-form" placeholder="Keterangan singkat layanan"></textarea></div>
        <div><label class="label-form">Harga (Rp)</label><input type="number" name="harga" min="0" step="1000" class="input-form" placeholder="0" required></div>
        <label class="flex items-center gap-2 text-xs text-[#55575C]"><input type="checkbox" name="per_orang" value="1" class="accent-[#7A263A]"> Harga dihitung per orang</label>
        <label class="flex items-center gap-2 text-xs text-[#55575C]"><input type="checkbox" name="aktif" value="1" checked class="accent-[#7A263A]"> Langsung tampil kepada klien</label>
        <button class="tombol-utama w-full">Tambah layanan</button>
    </form>
</div>
</x-layout-admin>
