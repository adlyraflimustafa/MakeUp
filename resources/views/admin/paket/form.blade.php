<x-layout-admin :title="($paket->exists ? 'Ubah' : 'Tambah') . ' Paket Layanan'">
<form method="POST" enctype="multipart/form-data"
      action="{{ $paket->exists ? route('admin.paket.update', $paket) : route('admin.paket.store') }}"
      class="grid max-w-4xl gap-5 lg:grid-cols-12">
    @csrf
    @if ($paket->exists) @method('PUT') @endif

    <div class="lg:col-span-8 space-y-4 rounded-2xl border border-krem-300 bg-white p-5">
        <div>
            <label class="label-form" for="nama">Nama paket</label>
            <input type="text" name="nama" id="nama" class="input-form" value="{{ old('nama', $paket->nama) }}" required>
        </div>
        <div>
            <label class="label-form" for="kategori_id">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="input-form" required>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id', $paket->kategori_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label-form" for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="input-form">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="label-form" for="harga">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" class="input-form" value="{{ old('harga', (int) $paket->harga) }}" required>
            </div>
            <div>
                <label class="label-form" for="durasi_menit">Durasi (menit)</label>
                <input type="number" name="durasi_menit" id="durasi_menit" class="input-form" value="{{ old('durasi_menit', $paket->durasi_menit) }}" required>
            </div>
            <div>
                <label class="label-form" for="kapasitas_per_slot">Kapasitas per slot</label>
                <input type="number" name="kapasitas_per_slot" id="kapasitas_per_slot" class="input-form" value="{{ old('kapasitas_per_slot', $paket->kapasitas_per_slot) }}" required>
            </div>
            <div>
                <label class="label-form" for="urutan">Urutan tampil</label>
                <input type="number" name="urutan" id="urutan" class="input-form" value="{{ old('urutan', $paket->urutan) }}">
            </div>
        </div>
        <div class="flex flex-wrap gap-4 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="aktif" value="1" class="h-4 w-4 accent-maroon-800" @checked(old('aktif', $paket->aktif))> Tampilkan di katalog</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="home_service" value="1" class="h-4 w-4 accent-maroon-800" @checked(old('home_service', $paket->home_service))> Bisa home service</label>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-4">
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <label class="label-form" for="gambar_file">Foto paket</label>
            @if ($paket->gambar)
                <img src="{{ url_gambar($paket->gambar) }}" alt="" class="mb-3 aspect-[4/3] w-full rounded-xl object-cover">
            @endif
            <input type="file" name="gambar_file" id="gambar_file" accept="image/*" class="input-form py-2 text-xs">
        </div>
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <button class="tombol-utama w-full !py-2.5 !text-xs">Simpan paket</button>
            <a href="{{ route('admin.paket.index') }}" class="mt-2 block text-center text-xs text-maroon-800 hover:underline">Batal</a>
        </div>
    </div>
</form>
</x-layout-admin>
