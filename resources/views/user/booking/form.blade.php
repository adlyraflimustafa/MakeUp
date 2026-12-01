<x-layout-user :title="'Reservasi Jadwal — Nabila Make Up'">
<x-kepala-halaman label="Formulir pemesanan" judul="Mari rencanakan momen istimewa Anda." sub="Pilih paket, tentukan jadwal, dan lengkapi detail acara Anda. Tidak perlu membuat akun untuk melakukan reservasi." />

<div class="mx-auto max-w-[1440px] px-5 py-12 sm:px-8 lg:px-12 lg:py-16">
    @if ($errors->any())
        <div class="mb-7 rounded-2xl border border-maroon-200 bg-maroon-50 p-5 text-sm text-maroon-800">
            <p class="font-semibold">Pemesanan belum dapat diproses:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            @if (session('saran_tanggal'))
                <p class="mt-3">Tanggal alternatif:
                    @foreach (session('saran_tanggal') as $t)<span class="ml-1 inline-block bg-white px-2 py-1">{{ $t->translatedFormat('d M') }}</span>@endforeach
                </p>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('booking.simpan') }}" id="form-jadwal" data-url-jam="{{ route('booking.jam') }}" data-muat="{{ $paket ? '1' : '0' }}" class="grid gap-8 lg:grid-cols-12">
        @csrf
        <div class="space-y-6 lg:col-span-8">
            <div class="mb-8 flex items-center gap-4 border-b border-krem-300 pb-5">
                <div class="flex-1"><p class="text-[9px] font-semibold uppercase tracking-[.22em] text-gold-700">Formulir pemesanan</p><p class="mt-1 font-display text-2xl text-maroon-950">Ceritakan rencana acara Anda</p></div>
                <p class="text-right text-[10px] leading-5 text-maroon-950/45">Tidak perlu akun<br>Pemesanan aman</p>
            </div>

            <section class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_14px_36px_-24px_rgba(35,36,39,.22)] sm:p-8">
                <div class="flex items-start gap-4">
                    <span class="font-display text-3xl italic text-gold-600">01</span>
                    <div><p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Layanan dan jadwal</p><h2 class="mt-1 font-display text-2xl text-maroon-950">Pilih layanan dan jadwal</h2><p class="mt-1 text-xs text-maroon-950/50">Tentukan paket riasan, tanggal, dan jam acara.</p></div>
                </div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label-form" for="input-paket">Paket riasan</label>
                        <select name="paket_id" id="input-paket" class="input-form" required>
                            <option value="">Pilih paket layanan</option>
                            @foreach ($semuaPaket as $p)
                                <option value="{{ $p->id }}" data-harga="{{ (float) $p->harga }}" @selected(old('paket_id', $paket->id ?? null) == $p->id)>{{ $p->kategori->nama }} · {{ $p->nama }} — {{ $p->hargaRupiah() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-form" for="input-tanggal">Tanggal acara</label>
                        <input type="date" name="tanggal_acara" id="input-tanggal" class="input-form" min="{{ now()->toDateString() }}" value="{{ old('tanggal_acara', $tanggal->toDateString()) }}" required>
                        <p class="mt-2 text-[10px] text-maroon-950/50" id="info-kuota">Sisa kuota tanggal ini: {{ $sisaKuota }} slot</p>
                    </div>
                    <div>
                        <span class="label-form">Jam mulai</span>
                        <div id="pilihan-jam" class="flex flex-wrap gap-2">
                            @if (old('jam_acara'))
                                <label class="cursor-pointer"><input type="radio" name="jam_acara" value="{{ old('jam_acara') }}" class="peer sr-only" checked><span class="inline-flex rounded-xl border border-maroon-800 bg-[#2E3034] px-4 py-3 text-xs text-white">{{ old('jam_acara') }}</span></label>
                            @else
                                <p class="py-2 text-xs text-maroon-950/50">Pilih tanggal untuk melihat jam tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-6 border-t border-krem-200 pt-5">
                    <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-maroon-900">Tanggal alternatif</p>
                    <div class="mt-3 flex flex-wrap gap-2" id="saran-tanggal"></div>
                    <p class="mt-2 text-[10px] text-maroon-950/45">Sistem akan menampilkan pilihan tanggal terdekat yang masih tersedia.</p>
                </div>
            </section>

            <section class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_14px_36px_-24px_rgba(35,36,39,.22)] sm:p-8">
                <div class="flex items-start gap-4"><span class="font-display text-3xl italic text-gold-600">02</span><div><p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Data diri Anda</p><h2 class="mt-1 font-display text-2xl text-maroon-950">Informasi klien</h2><p class="mt-1 text-xs text-maroon-950/50">Data ini digunakan untuk konfirmasi dan komunikasi.</p></div></div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2">
                    <div><label class="label-form" for="nama">Nama lengkap</label><input type="text" name="nama" id="nama" class="input-form" value="{{ old('nama') }}" placeholder="Nama lengkap Anda" required></div>
                    <div><label class="label-form" for="no_hp">Nomor WhatsApp</label><input type="tel" name="no_hp" id="no_hp" class="input-form" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required><p class="mt-2 text-[10px] text-maroon-950/45">Pastikan nomor aktif.</p></div>
                    <div><label class="label-form" for="email">Email <span class="font-normal text-maroon-950/40">(opsional)</span></label><input type="email" name="email" id="email" class="input-form" value="{{ old('email') }}" placeholder="nama@email.com"></div>
                    <div><label class="label-form" for="input-orang">Jumlah orang dirias</label><input type="number" name="jumlah_orang" id="input-orang" class="input-form" min="1" max="10" value="{{ old('jumlah_orang', 1) }}" required></div>
                    <div class="sm:col-span-2"><label class="label-form" for="catatan_khusus">Kondisi khusus <span class="font-normal text-maroon-950/40">(alergi / jenis kulit)</span></label><input type="text" name="catatan_khusus" id="catatan_khusus" class="input-form" value="{{ old('catatan_khusus') }}" placeholder="Contoh: kulit sensitif, alergi lem bulu mata"></div>
                </div>
            </section>

            <section class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_14px_36px_-24px_rgba(35,36,39,.22)] sm:p-8">
                <div class="flex items-start gap-4"><span class="font-display text-3xl italic text-gold-600">03</span><div><p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Lokasi dan layanan tambahan</p><h2 class="mt-1 font-display text-2xl text-maroon-950">Lokasi dan layanan tambahan</h2><p class="mt-1 text-xs text-maroon-950/50">Tambahkan detail agar kami dapat menyiapkan kebutuhan acara.</p></div></div>
                <label class="mt-7 flex cursor-pointer items-start gap-3 rounded-2xl border border-black/5 bg-[#F4F5F5] p-4 transition hover:border-gold-400">
                    <input type="checkbox" name="home_service" id="input-home-service" value="1" class="mt-1 h-4 w-4 accent-maroon-800" @checked(old('home_service'))>
                    <span><span class="block text-sm font-semibold text-maroon-900">Saya membutuhkan home service</span><span class="mt-1 block text-xs text-maroon-950/50">Penata rias datang ke alamat acara Anda.</span></span>
                </label>
                <div id="wrap-zona" class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label-form" for="lokasi">Alamat lokasi acara</label>
                        <input type="text" name="lokasi" id="lokasi" class="input-form" value="{{ old('lokasi') }}" placeholder="Nama jalan, nomor rumah, desa, kecamatan...">
                        <p class="mt-2 text-[10px] text-maroon-950/45">Tuliskan alamat lengkap sebagai petunjuk tambahan bagi penata rias.</p>
                    </div>
                    <div class="sm:col-span-2 overflow-hidden rounded-2xl border border-gold-200 bg-[#F8F3F4] p-4">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-gold-700 shadow-sm">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-maroon-900">Tandai titik rumah dengan GPS</p>
                                    <p class="mt-1 max-w-xl text-xs leading-5 text-maroon-950/55">GPS hanya diambil saat Anda menekan tombol ini, bukan pelacakan terus-menerus. Titik rumah akan dibagikan kepada admin dan penata rias untuk kebutuhan kunjungan.</p>
                                </div>
                            </div>
                            <button type="button" id="ambil-lokasi" class="tombol-utama shrink-0 !rounded-xl !px-4 !py-3 !text-xs">
                                <span id="teks-ambil-lokasi">Gunakan lokasi GPS saya</span>
                            </button>
                        </div>
                        <div id="status-gps" role="status" aria-live="polite" class="mt-3 rounded-xl bg-white/80 px-3 py-2.5 text-[11px] leading-5 text-maroon-950/60">
                            GPS belum diambil. Tekan tombol di atas dan izinkan akses lokasi pada perangkat Anda.
                        </div>
                        <input type="hidden" name="lokasi_latitude" id="lokasi-latitude" value="{{ old('lokasi_latitude') }}">
                        <input type="hidden" name="lokasi_longitude" id="lokasi-longitude" value="{{ old('lokasi_longitude') }}">
                        <input type="hidden" name="lokasi_akurasi" id="lokasi-akurasi" value="{{ old('lokasi_akurasi') }}">
                        <input type="hidden" name="lokasi_nama_jalan" id="lokasi-nama-jalan" value="{{ old('lokasi_nama_jalan') }}">
                        <input type="hidden" name="lokasi_nama_area" id="lokasi-nama-area" value="{{ old('lokasi_nama_area') }}">
                        <input type="hidden" name="lokasi_nama_area_latitude" id="lokasi-nama-area-latitude" value="{{ old('lokasi_nama_area_latitude') }}">
                        <input type="hidden" name="lokasi_nama_area_longitude" id="lokasi-nama-area-longitude" value="{{ old('lokasi_nama_area_longitude') }}">
                        <input type="hidden" name="lokasi_nama_desa" id="lokasi-nama-desa" value="{{ old('lokasi_nama_desa') }}">
                        <input type="hidden" name="lokasi_nama_desa_latitude" id="lokasi-nama-desa-latitude" value="{{ old('lokasi_nama_desa_latitude') }}">
                        <input type="hidden" name="lokasi_nama_desa_longitude" id="lokasi-nama-desa-longitude" value="{{ old('lokasi_nama_desa_longitude') }}">
                        <input type="hidden" name="lokasi_nama_kecamatan" id="lokasi-nama-kecamatan" value="{{ old('lokasi_nama_kecamatan') }}">
                        <input type="hidden" name="lokasi_nama_kabupaten" id="lokasi-nama-kabupaten" value="{{ old('lokasi_nama_kabupaten') }}">
                    </div>
                    <div><label class="label-form" for="input-zona">Zona transportasi</label><select name="zona_transport" id="input-zona" class="input-form">@foreach ($zona as $namaZona => $biaya)<option value="{{ $namaZona }}" data-biaya="{{ $biaya }}" @selected(old('zona_transport') === $namaZona)>{{ $namaZona }} — {{ $biaya ? 'Rp ' . number_format($biaya, 0, ',', '.') : 'gratis' }}</option>@endforeach</select></div>
                </div>
                <div class="mt-7">
                    <p class="label-form">Layanan tambahan</p>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($layananTambahan as $lt)
                            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-black/5 p-3.5 transition hover:border-gold-400">
                                <span class="flex items-center gap-2 text-xs font-medium text-maroon-900"><input type="checkbox" name="layanan[]" value="{{ $lt->id }}" class="js-layanan h-4 w-4 accent-maroon-800" data-harga="{{ (float) $lt->harga }}" data-per-orang="{{ $lt->per_orang ? 1 : 0 }}" @checked(in_array($lt->id, old('layanan', [])))>{{ $lt->nama }}</span>
                                <span class="shrink-0 text-[10px] text-maroon-950/55">Rp {{ number_format((float) $lt->harga, 0, ',', '.') }}{{ $lt->per_orang ? '/org' : '' }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="mt-6"><label class="label-form" for="catatan">Catatan untuk penata rias</label><textarea name="catatan" id="catatan" rows="3" class="input-form" placeholder="Referensi riasan, tema acara, atau permintaan khusus...">{{ old('catatan') }}</textarea></div>
            </section>
        </div>

        <aside class="space-y-5 lg:col-span-4 lg:sticky lg:top-28 lg:self-start">
            <div class="overflow-hidden rounded-[28px] border border-black/5 bg-white shadow-[0_20px_50px_-28px_rgba(35,36,39,.28)]">
                <div class="bg-[#232427] px-6 py-6 text-white"><p class="text-[9px] font-semibold uppercase tracking-[.25em] text-gold-300">Pemesanan Anda</p><h2 class="mt-2 font-display text-2xl">Ringkasan pemesanan</h2></div>
                <div class="p-6">
                    <div class="flex items-center justify-between gap-3 border-b border-krem-200 pb-4"><span class="text-xs text-maroon-950/55">Harga paket</span><span id="label-harga-paket" class="text-sm font-semibold text-maroon-900">{{ $paket?->hargaRupiah() ?? '—' }}</span></div>
                    <div class="flex items-center justify-between gap-3 border-b border-krem-200 py-4"><span class="text-xs text-maroon-950/55">Layanan tambahan</span><span class="text-[10px] text-maroon-950/45">Otomatis dihitung</span></div>
                    <div class="flex items-center justify-between gap-3 border-b border-krem-200 py-4"><span class="text-xs text-maroon-950/55">Transportasi</span><span class="text-[10px] text-maroon-950/45">Sesuai zona</span></div>
                    <div class="pt-5"><p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Perkiraan total</p><p id="estimasi-total" data-harga-paket="{{ (float) ($paket->harga ?? 0) }}" class="mt-2 font-display text-3xl text-maroon-900">Rp 0</p><div class="mt-3 flex items-center justify-between"><span class="text-xs text-maroon-950/55">DP {{ $persenDp }}%</span><span id="estimasi-dp" data-persen="{{ $persenDp }}" class="text-sm font-semibold text-gold-700">Rp 0</span></div></div>
                    <button type="submit" class="tombol-utama mt-7 w-full !rounded-full !py-4">Kunci slot & kirim </button>
                    <p class="mt-4 text-center text-[10px] leading-5 text-maroon-950/45">Dengan mengirim formulir, Anda menyetujui syarat dan ketentuan Nabila Make Up.</p>
                </div>
            </div>
            <div class="rounded-[24px] border border-[#D9AAB5]/50 bg-[#F5E9EC] p-5">
                <p class="text-xs font-semibold text-maroon-900">Setelah reservasi</p>
                <ol class="mt-3 space-y-2 text-[10px] leading-5 text-maroon-950/65">
                    <li>01 — Simpan kode booking yang diberikan.</li><li>02 — Transfer DP sesuai nominal.</li><li>03 — Unggah bukti pembayaran melalui Cek Pesanan.</li>
                </ol>
                <p class="mt-3 border-t border-gold-300/50 pt-3 text-[10px] text-maroon-950/55">Slot dikunci selama {{ $menitKunci }} menit setelah formulir dikirim.</p>
            </div>
        </aside>
    </form>
</div>
</x-layout-user>
