<x-layout-user :title="'Reservasi Diterima — ' . $pemesanan->kode_booking">
<section class="mx-auto max-w-[1100px] px-5 py-14 sm:px-8 sm:py-20">
    <div class="mx-auto max-w-2xl text-center">
        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full border border-emerald-200 bg-emerald-50 text-emerald-700"><svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12.5l4.2 4.2L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        <p class="mt-6 text-[10px] font-semibold uppercase tracking-[.25em] text-gold-700">Pemesanan berhasil diterima</p>
        <h1 class="mt-3 font-display text-4xl text-maroon-950 sm:text-5xl">Terima kasih telah memesan layanan kami.</h1>
        <p class="mt-4 text-sm leading-7 text-maroon-950/60">Reservasi Anda sudah kami terima. Simpan kode booking berikut untuk melanjutkan pembayaran dan memantau status pesanan.</p>
    </div>

    <div class="mt-12 overflow-hidden rounded-[28px] border border-krem-300 bg-white shadow-2xl shadow-maroon-950/10">
        <div class="relative overflow-hidden bg-[#232427] px-6 py-10 text-center text-white sm:py-12">
            <div class="absolute inset-0 bg-ornamen opacity-25"></div>
            <p class="relative text-[9px] font-semibold uppercase tracking-[.28em] text-gold-300">Kode pemesanan Anda</p>
            <div class="relative mt-4 flex flex-wrap items-center justify-center gap-3">
                <p class="font-display text-4xl tracking-[.16em] sm:text-5xl">{{ $pemesanan->kode_booking }}</p>
                <button type="button" class="js-salin border border-white/25 px-3 py-2 text-[10px] font-semibold text-gold-200 transition hover:bg-white/10" data-kode="{{ $pemesanan->kode_booking }}">Salin kode</button>
            </div>
            @if ($pemesanan->slot_dikunci_sampai)
                <p class="relative mt-4 text-[10px] text-krem-100/65">Slot dikunci sampai {{ $pemesanan->slot_dikunci_sampai->translatedFormat('d F Y, H:i') }} WIB.</p>
            @endif
        </div>
        <div class="grid gap-8 p-6 sm:p-9 lg:grid-cols-2">
            <div>
                <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Rincian pemesanan</p>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex justify-between gap-4 border-b border-krem-200 pb-3"><dt class="text-maroon-950/50">Nama</dt><dd class="text-right font-semibold text-maroon-900">{{ $pemesanan->klien->nama }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-krem-200 pb-3"><dt class="text-maroon-950/50">WhatsApp</dt><dd class="text-right font-semibold text-maroon-900">{{ $pemesanan->klien->no_hp }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-krem-200 pb-3"><dt class="text-maroon-950/50">Paket</dt><dd class="text-right font-semibold text-maroon-900">{{ $pemesanan->paket->nama }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-krem-200 pb-3"><dt class="text-maroon-950/50">Jadwal</dt><dd class="text-right font-semibold text-maroon-900">{{ $pemesanan->tanggal_acara->translatedFormat('l, d F Y') }} · {{ substr($pemesanan->jam_acara, 0, 5) }} WIB</dd></div>
                    <div class="flex justify-between gap-4 border-b border-krem-200 pb-3"><dt class="text-maroon-950/50">Lokasi</dt><dd class="text-right font-semibold text-maroon-900">{{ $pemesanan->home_service ? 'Layanan di lokasi — ' . $pemesanan->lokasi : 'Studio Nabila Make Up' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-maroon-950/50">Status</dt><dd><x-badge-status :status="$pemesanan->status" /></dd></div>
                </dl>
            </div>
            <div class="rounded-2xl bg-[#F4F5F5] p-6 sm:p-7">
                <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Ringkasan pembayaran</p>
                <div class="mt-6 flex items-center justify-between border-b border-krem-300 pb-4"><span class="text-xs text-maroon-950/55">Total biaya</span><span class="font-display text-2xl text-maroon-900">Rp {{ number_format((float) $pemesanan->total, 0, ',', '.') }}</span></div>
                <div class="mt-4 flex items-center justify-between gap-4"><span class="text-xs text-maroon-950/55">DP ({{ $pemesanan->persenDp() }}%)</span><span class="font-display text-xl text-gold-700">Rp {{ number_format($pemesanan->jumlahDp(), 0, ',', '.') }}</span></div>
                <p class="mt-5 text-[10px] leading-5 text-maroon-950/50">Silakan lanjutkan pembayaran DP untuk proses verifikasi dan penguncian jadwal.</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-2">
        <a href="{{ route('status.form') }}" class="flex items-center justify-between rounded-2xl border border-maroon-900 bg-[#232427] px-6 py-5 text-white transition hover:bg-maroon-950"><span><span class="block text-sm font-semibold">Lanjutkan pembayaran</span><span class="mt-1 block text-[10px] text-white/60">Unggah bukti transfer dan pantau pesanan.</span></span><span></span></a>
        <a href="{{ $tautanAdmin }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-2xl border border-black/5 bg-white px-6 py-5 text-maroon-900 transition hover:border-gold-500"><span><span class="block text-sm font-semibold">Konfirmasi via WhatsApp</span><span class="mt-1 block text-[10px] text-maroon-950/50">@if ($modeApi) Pesan konfirmasi sudah dikirim otomatis. @else Kirim ringkasan pesanan ke pengelola. @endif</span></span><span></span></a>
    </div>
    <p class="mt-6 rounded-r-xl border-l-2 border-gold-500 bg-gold-50 px-5 py-4 text-[10px] leading-6 text-maroon-950/65">Penting: pemesanan baru berstatus terverifikasi dan terjadwal setelah admin memeriksa bukti pembayaran DP. Jika DP belum dibayar hingga batas waktu kunci slot, jadwal akan otomatis dilepas.</p>
    <div class="mt-8 text-center"><a href="{{ route('beranda') }}" class="text-xs font-semibold uppercase tracking-[.15em] text-maroon-800 hover:text-gold-700"> Kembali ke beranda</a></div>
</section>
</x-layout-user>
