<x-layout-admin :title="'Laporan Operasional'">
<form method="GET" class="flex flex-wrap items-end gap-2 rounded-2xl border border-krem-300 bg-white p-4">
    <div>
        <label class="label-form text-xs" for="dari">Dari tanggal</label>
        <input type="date" name="dari" id="dari" class="input-form !py-2" value="{{ $dari->toDateString() }}">
    </div>
    <div>
        <label class="label-form text-xs" for="sampai">Sampai tanggal</label>
        <input type="date" name="sampai" id="sampai" class="input-form !py-2" value="{{ $sampai->toDateString() }}">
    </div>
    <button class="tombol-utama !py-2 !text-xs">Tampilkan</button>
    <a href="{{ route('admin.laporan.index') }}" class="text-xs text-maroon-800 hover:underline">Bulan ini</a>
</form>

<div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-kartu-stat label="Pemesanan (bukan batal)" :nilai="$totalPemesanan" warna="maroon" />
    <x-kartu-stat label="Acara selesai / lunas" :nilai="$selesai" warna="hijau" />
    <x-kartu-stat label="Dibatalkan / kedaluwarsa" :nilai="$dibatalkan" warna="putih" />
    <x-kartu-stat label="Layanan di lokasi" :nilai="$homeService" :keterangan="'dari ' . $totalPemesanan . ' pemesanan'" warna="emas" />
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Pemesanan per paket</h2>
        <table class="mt-3 w-full text-sm">
            <tbody class="divide-y divide-krem-200">
                @foreach ($perPaket as $baris)
                    <tr>
                        <td class="py-2">{{ $baris->paket->nama ?? '—' }}</td>
                        <td class="py-2 text-right">{{ $baris->jumlah }}×</td>
                        <td class="py-2 text-right text-maroon-950/60">Rp {{ number_format((float) $baris->nilai, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Beban kerja penata rias</h2>
        <table class="mt-3 w-full text-sm">
            <tbody class="divide-y divide-krem-200">
                @foreach ($perPenata as $m)
                    <tr>
                        <td class="py-2">{{ $m->nama }}</td>
                        <td class="py-2 text-right">{{ $m->pemesanan_count }} acara</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5 overflow-hidden rounded-2xl border border-krem-300 bg-white">
    <table class="w-full text-sm">
        <thead class="bg-krem-100 text-left text-xs uppercase tracking-wide text-maroon-950/55">
            <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Klien</th><th class="px-4 py-3">Paket</th><th class="px-4 py-3">Penata</th><th class="px-4 py-3">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-krem-200">
            @forelse ($daftar as $p)
                <tr>
                    <td class="px-4 py-2.5">{{ $p->tanggal_acara->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5 text-xs">{{ $p->kode_booking }}</td>
                    <td class="px-4 py-2.5">{{ $p->klien->nama }}</td>
                    <td class="px-4 py-2.5 text-maroon-950/70">{{ $p->paket->nama }}</td>
                    <td class="px-4 py-2.5 text-maroon-950/70">{{ $p->penataRias->nama ?? '—' }}</td>
                    <td class="px-4 py-2.5"><x-badge-status :status="$p->status" class="!text-[10px]" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-maroon-950/50">Tidak ada pemesanan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</x-layout-admin>
