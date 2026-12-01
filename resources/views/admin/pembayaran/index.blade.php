<x-layout-admin :title="'Verifikasi Pembayaran'">
<div class="flex flex-wrap gap-2 text-sm">
    @foreach (['menunggu_verifikasi' => 'Menunggu verifikasi', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $nilai => $label)
        <a href="{{ route('admin.pembayaran.index', ['status' => $nilai]) }}"
           class="rounded-full px-4 py-1.5 {{ $status === $nilai ? 'bg-maroon-800 text-krem-50' : 'border border-krem-300 bg-white text-maroon-900 hover:border-maroon-400' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="mt-5 grid gap-4 sm:grid-cols-3">
    <x-kartu-stat label="Menunggu verifikasi" :nilai="$ringkasan['menunggu'] . ' bukti'" warna="emas" />
    <x-kartu-stat label="DP terverifikasi bulan ini" :nilai="'Rp ' . number_format((float) $ringkasan['terverifikasi'], 0, ',', '.')" warna="hijau" />
    <x-kartu-stat label="Ditolak" :nilai="$ringkasan['ditolak'] . ' bukti'" warna="putih" />
</div>

<div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @forelse ($daftar as $byr)
        <div class="overflow-hidden rounded-2xl border border-krem-300 bg-white">
            <div class="flex items-start justify-between gap-2 border-b border-krem-200 px-4 py-3">
                <div>
                    <p class="font-medium text-maroon-900">{{ $byr->pemesanan->klien->nama }}</p>
                    <p class="text-xs text-maroon-950/50">{{ $byr->pemesanan->kode_booking }} · {{ ucfirst($byr->jenis) }}</p>
                </div>
                <span class="badge {{ $byr->status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : ($byr->status === 'ditolak' ? 'bg-maroon-100 text-maroon-800 ring-maroon-200' : 'bg-amber-100 text-amber-800 ring-amber-200') }}">
                    {{ str_replace('_', ' ', $byr->status) }}
                </span>
            </div>

            @if ($byr->bukti)
                @php $ekstensi = strtolower(pathinfo($byr->bukti, PATHINFO_EXTENSION)); @endphp
                <a href="{{ url_gambar($byr->bukti) }}" target="_blank" class="block bg-krem-100">
                    @if (in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp']))
                        <img src="{{ url_gambar($byr->bukti) }}" alt="Bukti transfer" class="h-44 w-full object-cover">
                    @else
                        <div class="grid h-44 place-items-center text-sm text-maroon-950/60">Lihat berkas PDF →</div>
                    @endif
                </a>
            @else
                <div class="grid h-32 place-items-center bg-krem-100 text-xs text-maroon-950/50">Tanpa lampiran (data contoh)</div>
            @endif

            <div class="px-4 py-3 text-sm">
                <div class="flex justify-between"><span class="text-maroon-950/60">Nominal</span><span class="font-medium">Rp {{ number_format((float) $byr->jumlah, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-maroon-950/60">Total pesanan</span><span>Rp {{ number_format((float) $byr->pemesanan->total, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-maroon-950/60">Tanggal acara</span><span>{{ $byr->pemesanan->tanggal_acara->format('d/m/Y') }}</span></div>
                <p class="mt-2 text-xs text-maroon-950/45">Diunggah {{ $byr->created_at->diffForHumans() }}</p>

                @if ($byr->status === 'menunggu_verifikasi')
                    <div class="mt-3 space-y-2">
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $byr) }}">
                            @csrf @method('PUT')
                            <input type="text" name="catatan_admin" class="input-form !py-1.5 !text-xs" placeholder="Catatan (opsional)">
                            <button class="mt-1.5 w-full rounded-lg bg-emerald-600 py-2 text-xs font-medium text-white hover:bg-emerald-700">Verifikasi &amp; kunci jadwal</button>
                        </form>
                        <form method="POST" action="{{ route('admin.pembayaran.tolak', $byr) }}">
                            @csrf @method('PUT')
                            <input type="text" name="catatan_admin" class="input-form !py-1.5 !text-xs" placeholder="Alasan penolakan" required>
                            <button class="mt-1.5 w-full rounded-lg border border-maroon-300 py-2 text-xs font-medium text-maroon-800 hover:bg-maroon-50">Tolak bukti</button>
                        </form>
                    </div>
                @elseif ($byr->catatan_admin)
                    <p class="mt-2 rounded bg-krem-100 px-2 py-1 text-xs">{{ $byr->catatan_admin }}</p>
                @endif
            </div>
        </div>
    @empty
        <p class="rounded-2xl border border-krem-300 bg-white p-6 text-sm text-maroon-950/50 md:col-span-2 xl:col-span-3">
            Tidak ada bukti pembayaran pada kategori ini.
        </p>
    @endforelse
</div>

<div class="mt-5">{{ $daftar->links() }}</div>
</x-layout-admin>
