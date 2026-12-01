<x-layout-admin :title="'Penata Rias'">
<div class="grid gap-5 lg:grid-cols-12">
    <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
        @foreach ($daftar as $p)
            <div class="rounded-2xl border border-krem-300 bg-white p-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $p->foto ? url_gambar($p->foto) : asset('img/mua/penata-01.jpg') }}" alt=""
                         class="h-14 w-14 rounded-full object-cover">
                    <div>
                        <p class="font-medium text-maroon-900">{{ $p->nama }}</p>
                        <p class="text-xs text-maroon-950/55">{{ $p->spesialisasi }}</p>
                    </div>
                </div>
                <p class="mt-2 text-xs text-maroon-950/60">{{ $p->bio }}</p>
                <div class="mt-3 flex items-center justify-between text-xs">
                    <span class="badge {{ $p->aktif ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-stone-200 text-stone-700 ring-stone-300' }}">
                        {{ $p->aktif ? 'aktif' : 'nonaktif' }} · {{ $p->pemesanan_count }} acara
                    </span>
                    <span class="text-maroon-950/50">{{ $p->no_hp }}</span>
                </div>
                <details class="mt-3">
                    <summary class="cursor-pointer text-xs font-medium text-maroon-800">Ubah data</summary>
                    <form method="POST" action="{{ route('admin.penata-rias.update', $p) }}" enctype="multipart/form-data" class="mt-2 space-y-2">
                        @csrf @method('PUT')
                        <input type="text" name="nama" value="{{ $p->nama }}" class="input-form !py-1.5 !text-xs" required>
                        <input type="text" name="no_hp" value="{{ $p->no_hp }}" class="input-form !py-1.5 !text-xs" placeholder="Nomor HP">
                        <input type="text" name="spesialisasi" value="{{ $p->spesialisasi }}" class="input-form !py-1.5 !text-xs" placeholder="Spesialisasi">
                        <textarea name="bio" rows="2" class="input-form !py-1.5 !text-xs">{{ $p->bio }}</textarea>
                        <input type="file" name="foto_file" accept="image/*" class="input-form !py-1 !text-xs">
                        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="aktif" value="1" class="h-3.5 w-3.5 accent-maroon-800" @checked($p->aktif)> Aktif</label>
                        <button class="tombol-garis w-full !py-1.5 !text-xs">Simpan</button>
                    </form>
                </details>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.penata-rias.store') }}" enctype="multipart/form-data" class="lg:col-span-4 space-y-3 self-start rounded-2xl border border-krem-300 bg-white p-5">
        @csrf
        <h2 class="font-display text-lg text-maroon-900">Tambah penata rias</h2>
        <input type="text" name="nama" class="input-form" placeholder="Nama" required>
        <input type="text" name="no_hp" class="input-form" placeholder="Nomor HP">
        <input type="text" name="spesialisasi" class="input-form" placeholder="Spesialisasi (mis. pengantin)">
        <textarea name="bio" rows="2" class="input-form" placeholder="Bio singkat"></textarea>
        <input type="file" name="foto_file" accept="image/*" class="input-form py-2 text-xs">
        <button class="tombol-utama w-full !py-2.5 !text-xs">Tambah</button>
    </form>
</div>
</x-layout-admin>
