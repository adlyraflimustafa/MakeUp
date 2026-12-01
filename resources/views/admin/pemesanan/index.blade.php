<x-layout-admin :title="'Daftar Pemesanan'">
<form method="GET" class="flex flex-wrap items-end gap-2 rounded-2xl border border-krem-300 bg-white p-4">
    <div>
        <label class="label-form text-xs" for="cari">Cari</label>
        <input type="text" name="cari" id="cari" class="input-form !py-2" placeholder="Kode booking / nama / nomor HP" value="{{ $filter['cari'] ?? '' }}">
    </div>
    <div>
        <label class="label-form text-xs" for="status">Status</label>
        <select name="status" id="status" class="input-form !py-2">
            <option value="">Semua status</option>
            @foreach ($statusSemua as $s)
                <option value="{{ $s->value }}" @selected(($filter['status'] ?? '') === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="label-form text-xs" for="dari">Tanggal acara dari</label>
        <input type="date" name="dari" id="dari" class="input-form !py-2" value="{{ $filter['dari'] ?? '' }}">
    </div>
    <div>
        <label class="label-form text-xs" for="sampai">sampai</label>
        <input type="date" name="sampai" id="sampai" class="input-form !py-2" value="{{ $filter['sampai'] ?? '' }}">
    </div>
    <button class="tombol-utama !py-2 !text-xs">Terapkan</button>
    <a href="{{ route('admin.pemesanan.index') }}" class="text-xs text-maroon-800 hover:underline">Reset</a>
</form>

<div class="mt-5 overflow-hidden rounded-2xl border border-krem-300 bg-white">
    <table class="w-full text-sm">
        <thead class="bg-krem-100 text-left text-xs uppercase tracking-wide text-maroon-950/55">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Klien</th>
                <th class="px-4 py-3">Paket</th>
                <th class="px-4 py-3">Jadwal</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-krem-200">
            @forelse ($daftar as $p)
                <tr class="hover:bg-krem-50">
                    <td class="px-4 py-3 font-medium tracking-wide">{{ $p->kode_booking }}</td>
                    <td class="px-4 py-3">
                        {{ $p->klien->nama }}
                        <span class="block text-xs text-maroon-950/50">{{ $p->klien->no_hp }}</span>
                    </td>
                    <td class="px-4 py-3 text-maroon-950/75">{{ $p->paket->nama }}</td>
                    <td class="px-4 py-3">
                        {{ $p->tanggal_acara->format('d/m/Y') }}
                        <span class="block text-xs text-maroon-950/50">{{ substr($p->jam_acara, 0, 5) }} · {{ $p->home_service ? 'home service' : 'studio' }}</span>
                    </td>
                    <td class="px-4 py-3">Rp {{ number_format((float) $p->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3"><x-badge-status :status="$p->status" class="!text-[10px]" /></td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.pemesanan.show', $p) }}" class="text-xs font-medium text-maroon-800 hover:underline">Kelola →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-maroon-950/50">Tidak ada pemesanan sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $daftar->links() }}</div>
</x-layout-admin>
