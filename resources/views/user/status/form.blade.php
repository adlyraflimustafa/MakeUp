<x-layout-user :title="'Cek Pesanan — Nabila Make Up'">
<x-kepala-halaman label="Pelacakan pesanan" judul="Pesanan Anda, selangkah lagi." sub="Masukkan kode booking dan nomor WhatsApp yang digunakan saat reservasi untuk melihat perkembangan pesanan Anda." />

<section class="mx-auto grid max-w-[1440px] gap-10 px-5 py-14 sm:px-8 lg:grid-cols-12 lg:px-12 lg:py-20">
    <div class="lg:col-span-6">
        <p class="text-[10px] font-semibold uppercase tracking-[.25em] text-gold-700">Temukan pemesanan Anda</p>
        <h2 class="mt-3 font-display text-4xl text-maroon-950">Lacak pesanan Anda</h2>
        <p class="mt-4 max-w-lg text-sm leading-7 text-maroon-950/60">Gunakan kode booking yang Anda terima setelah mengirim formulir reservasi. Demi keamanan, nomor WhatsApp harus sesuai dengan data pemesanan.</p>
        <form method="POST" action="{{ route('status.cari') }}" class="mt-8 rounded-[24px] border border-krem-300 bg-white p-6 shadow-xl shadow-maroon-950/5 sm:p-8">
            @csrf
            <div><label class="label-form" for="kode_booking">Kode booking</label><input type="text" name="kode_booking" id="kode_booking" class="input-form font-display tracking-[.18em] uppercase" placeholder="NM-XXXXXX" value="{{ old('kode_booking') }}" required autocomplete="off"></div>
            <div class="mt-5"><label class="label-form" for="no_hp">Nomor WhatsApp</label><input type="tel" name="no_hp" id="no_hp" class="input-form" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" required></div>
            @error('kode_booking')<p class="mt-4 rounded-xl border border-maroon-200 bg-maroon-50 px-4 py-3 text-xs text-maroon-800">{{ $message }}</p>@enderror
            <button type="submit" class="tombol-utama mt-7 w-full !rounded-full">Lihat detail pesanan </button>
            <p class="mt-4 text-center text-[10px] text-maroon-950/40">Data Anda hanya digunakan untuk menampilkan pesanan yang sesuai.</p>
        </form>
    </div>
    <div class="space-y-6 lg:col-span-5 lg:col-start-8">
        <div class="relative overflow-hidden rounded-[24px] bg-[#232427] p-7 text-white sm:p-9">
            <div class="absolute -right-8 -top-8 h-44 w-44 rounded-full border border-gold-300/20"></div>
            <p class="relative text-[9px] font-semibold uppercase tracking-[.25em] text-gold-300">Butuh bantuan?</p>
            <h2 class="relative mt-4 font-display text-3xl">Belum menerima kode booking?</h2>
            <p class="relative mt-4 text-xs leading-6 text-krem-100/65">Kode booking ditampilkan setelah reservasi berhasil. Jika Anda tidak menemukannya, hubungi kami dengan menyertakan nama dan tanggal acara.</p>
            <a href="https://wa.me/{{ config('services.nabila.nomor_wa') }}?text={{ rawurlencode('Halo, saya tidak menerima kode booking. Nama saya ...') }}" target="_blank" rel="noopener" class="relative mt-7 inline-flex items-center gap-3 border-b border-gold-300 pb-2 text-xs font-semibold text-gold-200">Hubungi Nabila Make Up </a>
        </div>
        <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-gold-700">Panduan status pesanan</p>
            <h3 class="mt-2 font-display text-2xl text-maroon-950">Arti status pesanan</h3>
            <ul class="mt-5 space-y-3">
                @foreach (\App\Enums\StatusPemesanan::cases() as $status)
                    <li class="flex items-start gap-3 border-b border-krem-200 pb-3 last:border-0 last:pb-0">
                        <x-badge-status :status="$status" class="shrink-0 !text-[9px]" />
                        <span class="pt-1 text-[10px] leading-5 text-maroon-950/55">
                            @switch($status)
                                @case(\App\Enums\StatusPemesanan::MenungguPembayaran) Slot dikunci, menunggu transfer DP. @break
                                @case(\App\Enums\StatusPemesanan::MenungguVerifikasi) Bukti diterima dan sedang diperiksa pengelola. @break
                                @case(\App\Enums\StatusPemesanan::Terverifikasi) DP sah, jadwal Anda sudah pasti. @break
                                @case(\App\Enums\StatusPemesanan::PenataRiasDitugaskan) Penata rias sudah ditunjuk. @break
                                @case(\App\Enums\StatusPemesanan::AcaraBerlangsung) Sedang berlangsung / hari-H. @break
                                @case(\App\Enums\StatusPemesanan::AcaraSelesai) Riasan selesai, menunggu pelunasan. @break
                                @case(\App\Enums\StatusPemesanan::Lunas) Pembayaran penuh diterima. @break
                                @case(\App\Enums\StatusPemesanan::Selesai) Pesanan tuntas. @break
                                @case(\App\Enums\StatusPemesanan::DijadwalkanUlang) Jadwal dipindahkan atas kesepakatan. @break
                                @case(\App\Enums\StatusPemesanan::Kedaluwarsa) DP tidak dibayar sampai batas waktu. @break
                                @case(\App\Enums\StatusPemesanan::Dibatalkan) Pesanan dibatalkan. @break
                            @endswitch
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
</x-layout-user>
