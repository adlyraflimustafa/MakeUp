<x-layout-admin :title="'Paket Layanan'">
<div class="flex items-center justify-between">
    <p class="text-sm text-maroon-950/60">Total {{ $daftar->total() }} paket · harga dan durasi tampil langsung di katalog klien.</p>
    <a href="{{ route('admin.paket.create') }}" class="tombol-utama !py-2 !text-xs">+ Tambah paket</a>
</div>

<div class="mt-4 overflow-hidden rounded-2xl border border-krem-300 bg-white">
    <table class="w-full text-sm">
        <thead class="bg-krem-100 text-left text-xs uppercase tracking-wide text-maroon-950/55">
            <tr>
                <th class="px-4 py-3">Paket</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3">Durasi</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-krem-200">
            @foreach ($daftar as $p)
                <tr class="hover:bg-krem-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($p->gambar)
                                <img src="{{ url_gambar($p->gambar) }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                            @endif
                            <div>
                                <p class="font-medium">{{ $p->nama }}</p>
                                <p class="text-xs text-maroon-950/50">{{ $p->kapasitas_per_slot }} orang / slot · {{ $p->home_service ? 'home service' : 'studio' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-maroon-950/70">{{ $p->kategori->nama }}</td>
                    <td class="px-4 py-3">{{ $p->hargaRupiah() }}</td>
                    <td class="px-4 py-3 text-maroon-950/70">{{ $p->durasiLabel() }}</td>
                    <td class="px-4 py-3">
                        <span class="badge {{ $p->aktif ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-stone-200 text-stone-700 ring-stone-300' }}">
                            {{ $p->aktif ? 'tampil' : 'nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('admin.paket.destroy', $p) }}" onsubmit="return confirm('Hapus paket ini?')">
                            @csrf @method('DELETE')
                            <button class="mr-2 text-xs text-maroon-700 hover:underline">Hapus</button>
                        </form>
                        <a href="{{ route('admin.paket.edit', $p) }}" class="text-xs font-medium text-maroon-800 hover:underline">Ubah</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $daftar->links() }}</div>
</x-layout-admin>
