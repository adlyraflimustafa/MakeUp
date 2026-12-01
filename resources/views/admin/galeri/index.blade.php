<x-layout-admin :title="'Galeri dari Pemesanan'">
<p class="max-w-2xl text-sm text-maroon-950/60">
    Hasil riasan dari acara yang sudah selesai dapat dijadikan portofolio publik. Foto hanya boleh ditampilkan
    setelah klien memberi izin. Foto baru masuk berstatus tersembunyi dan ditinjau admin.
</p>

<div class="mt-5 grid gap-5 xl:grid-cols-12">
    <div class="xl:col-span-8 space-y-3">
        @forelse ($pemesanan as $p)
            <div class="rounded-2xl border border-krem-300 bg-white p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-medium text-maroon-900">{{ $p->klien->nama }} · {{ $p->kode_booking }}</p>
                        <p class="text-xs text-maroon-950/55">{{ $p->tanggal_acara->translatedFormat('d F Y') }} · {{ $p->paket->nama }}</p>
                    </div>
                    <span class="badge {{ $p->status->warna() }} !text-[10px]">{{ $p->status->label() }}</span>
                </div>
                <details class="mt-3">
                    <summary class="cursor-pointer text-xs font-medium text-maroon-800">+ Tambah foto ke portofolio</summary>
                    <form method="POST" action="{{ route('admin.galeri.simpan', $p) }}" enctype="multipart/form-data" class="mt-2 grid gap-2 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                        @csrf
                        <input type="text" name="judul" class="input-form !py-1.5 !text-xs" placeholder="Judul foto" value="Riasan {{ $p->klien->nama }} — {{ $p->paket->nama }}" required>
                        <input type="file" name="gambar_file" accept="image/*" class="input-form !py-1 !text-xs" required>
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-1 text-[11px]"><input type="checkbox" name="izin_klien" value="1" class="h-3.5 w-3.5 accent-maroon-800" required> Izin klien</label>
                            <button class="rounded-lg bg-maroon-800 px-3 py-1.5 text-xs text-krem-50">Unggah</button>
                        </div>
                    </form>
                </details>
            </div>
        @empty
            <p class="rounded-2xl border border-krem-300 bg-white p-6 text-sm text-maroon-950/50">
                Belum ada acara selesai. Ubah status pemesanan menjadi <b>Acara Selesai</b> agar muncul di sini.
            </p>
        @endforelse
        <div>{{ $pemesanan->links() }}</div>
    </div>

    <div class="xl:col-span-4 rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Foto dari galeri acara</h2>
        <ul class="mt-4 space-y-3 text-xs">
            @foreach ($terbit as $item)
                <li class="flex items-center gap-3">
                    <img src="{{ url_gambar($item->gambar) }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-maroon-900">{{ $item->judul }}</p>
                        <p class="text-maroon-950/50">{{ $item->pemesanan?->kode_booking }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.galeri.tampil', $item) }}">
                        @csrf
                        <button class="rounded-full px-2 py-1 {{ $item->tampil ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $item->tampil ? 'tampil' : 'sembunyi' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.galeri.hapus', $item) }}" onsubmit="return confirm('Hapus foto?')">
                        @csrf @method('DELETE')
                        <button class="text-maroon-700 hover:underline">×</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</div>
</x-layout-admin>

