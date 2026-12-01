<x-layout-admin :title="'Pendapatan'">
<form method="GET" class="flex items-end gap-2">
    <div>
        <label class="label-form text-xs" for="tahun">Tahun</label>
        <select name="tahun" id="tahun" class="input-form !py-2" onchange="this.form.submit()">
            @foreach (range(now()->year - 2, now()->year + 1) as $t)
                <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="mt-5 grid gap-4 sm:grid-cols-3">
    <x-kartu-stat label="Total DP terverifikasi {{ $tahun }}" nilai="'Rp ' . number_format($total, 0, ',', '.')" warna="maroon" />
    @foreach ($perJenis as $j)
        <x-kartu-stat :label="ucfirst($j->jenis) . ' (' . $j->jumlah . ' transaksi)'" :nilai="'Rp ' . number_format((float) $j->nilai, 0, ',', '.')" warna="emas" />
    @endforeach
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-12">
    <div class="xl:col-span-8 rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Pendapatan per bulan {{ $tahun }}</h2>
        <div class="mt-6 flex h-44 items-end gap-2">
            @foreach ($perBulan as $b)
                <div class="group flex flex-1 flex-col items-center justify-end gap-1">
                    <span class="text-[9px] text-maroon-950/50 opacity-0 group-hover:opacity-100">
                        {{ $b['jumlah'] ? 'Rp ' . number_format($b['jumlah'] / 1000, 0, ',', '.') . 'k' : '0' }}
                    </span>
                    <div class="w-full rounded-t bg-gold-400 transition group-hover:bg-maroon-800"
                         style="height: {{ max(3, (int) round($b['jumlah'] / $maks * 150)) }}px"></div>
                    <span class="text-[9px] text-maroon-950/50">{{ $b['bulan'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="xl:col-span-4 rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Belum lunas</h2>
        <ul class="mt-3 space-y-2 text-xs">
            @foreach ($belumLunas as $p)
                <li class="flex items-center justify-between gap-2 rounded-lg bg-krem-100 px-3 py-2">
                    <span>
                        <b>{{ $p->klien->nama }}</b>
                        <span class="block text-maroon-950/50">{{ $p->tanggal_acara->format('d/m/Y') }}</span>
                    </span>
                    <span class="text-right">
                        <span class="block text-maroon-800">Rp {{ number_format($p->sisaBayar(), 0, ',', '.') }}</span>
                        <a href="{{ route('admin.pemesanan.show', $p) }}" class="text-maroon-800 hover:underline">kelola</a>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
</x-layout-admin>

