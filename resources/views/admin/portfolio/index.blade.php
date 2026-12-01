<x-layout-admin :title="'Portofolio'">
<div class="grid gap-5 lg:grid-cols-[1fr_320px]">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
        @foreach ($daftar as $item)
            <div class="overflow-hidden rounded-2xl border border-krem-300 bg-white">
                <img src="{{ url_gambar($item->gambar) }}" alt="" class="aspect-[4/5] w-full object-cover">
                <div class="p-3 text-xs">
                    <p class="font-medium text-maroon-900">{{ $item->judul }}</p>
                    <p class="text-maroon-950/50">{{ $item->kategori->nama ?? '—' }} · {{ $item->penataRias->nama ?? '—' }}</p>
                    <div class="mt-2 flex items-center justify-between">
                        <span class="badge {{ $item->tampil ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-amber-100 text-amber-800 ring-amber-200' }}">
                            {{ $item->tampil ? 'tampil' : 'tersembunyi' }}
                        </span>
                    </div>
                    <details class="mt-2">
                        <summary class="cursor-pointer font-medium text-maroon-800">Ubah</summary>
                        <form method="POST" action="{{ route('admin.portfolio.update', $item) }}" enctype="multipart/form-data" class="mt-2 space-y-1.5">
                            @csrf @method('PUT')
                            <input type="text" name="judul" value="{{ $item->judul }}" class="input-form !py-1 !text-xs" required>
                            <select name="kategori_id" class="input-form !py-1 !text-xs">
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}" @selected($item->kategori_id === $k->id)>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                            <select name="penata_rias_id" class="input-form !py-1 !text-xs">
                                <option value="">— tanpa penata —</option>
                                @foreach ($penata as $m)
                                    <option value="{{ $m->id }}" @selected($item->penata_rias_id === $m->id)>{{ $m->nama }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="tema" value="{{ $item->tema }}" class="input-form !py-1 !text-xs" placeholder="Tema">
                            <textarea name="deskripsi" rows="2" class="input-form !py-1 !text-xs">{{ $item->deskripsi }}</textarea>
                            <input type="file" name="gambar_file" accept="image/*" class="input-form !py-1 !text-xs">
                            <label class="flex items-center gap-1"><input type="checkbox" name="tampil" value="1" class="h-3 w-3 accent-maroon-800" @checked($item->tampil)> Tampil</label>
                            <label class="flex items-center gap-1"><input type="checkbox" name="unggulan" value="1" class="h-3 w-3 accent-maroon-800" @checked($item->unggulan)> Unggulan</label>
                            <button class="tombol-garis w-full !py-1 !text-xs">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" onsubmit="return confirm('Hapus karya ini?')" class="mt-1">
                            @csrf @method('DELETE')
                            <button class="w-full text-[11px] text-maroon-700 hover:underline">Hapus</button>
                        </form>
                    </details>
                </div>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.portfolio.store') }}" enctype="multipart/form-data" class="space-y-3 self-start rounded-2xl border border-krem-300 bg-white p-5">
        @csrf
        <h2 class="font-display text-lg text-maroon-900">Tambah karya</h2>
        <input type="text" name="judul" class="input-form" placeholder="Judul karya" required>
        <select name="kategori_id" class="input-form">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="penata_rias_id" class="input-form">
            <option value="">— tanpa penata —</option>
            @foreach ($penata as $m)
                <option value="{{ $m->id }}">{{ $m->nama }}</option>
            @endforeach
        </select>
        <input type="text" name="tema" class="input-form" placeholder="Tema (opsional)">
        <textarea name="deskripsi" rows="2" class="input-form" placeholder="Deskripsi"></textarea>
        <input type="file" name="gambar_file" accept="image/*" class="input-form py-2 text-xs" required>
        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="tampil" value="1" class="h-4 w-4 accent-maroon-800" checked> Tampilkan</label>
        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="unggulan" value="1" class="h-4 w-4 accent-maroon-800"> Tandai unggulan</label>
        <button class="tombol-utama w-full !py-2.5 !text-xs">Unggah karya</button>
    </form>
</div>
<div class="mt-5">{{ $daftar->links() }}</div>
</x-layout-admin>

