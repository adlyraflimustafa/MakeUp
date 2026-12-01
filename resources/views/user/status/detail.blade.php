<x-layout-user :title="'Status Pemesanan ' . $pemesanan->kode_booking . ' — Nabila Make Up'">

@php
    $urutanStatus = [
        \App\Enums\StatusPemesanan::MenungguPembayaran,
        \App\Enums\StatusPemesanan::MenungguVerifikasi,
        \App\Enums\StatusPemesanan::Terverifikasi,
        \App\Enums\StatusPemesanan::PenataRiasDitugaskan,
        \App\Enums\StatusPemesanan::AcaraBerlangsung,
        \App\Enums\StatusPemesanan::AcaraSelesai,
        \App\Enums\StatusPemesanan::Selesai,
    ];
    $indeks = array_search($pemesanan->status, $urutanStatus, true);
    $bisaUnggah = in_array($pemesanan->status, [
        \App\Enums\StatusPemesanan::MenungguPembayaran,
        \App\Enums\StatusPemesanan::MenungguVerifikasi,
    ], true);
    $bisaUlasan = in_array($pemesanan->status, [
        \App\Enums\StatusPemesanan::AcaraSelesai,
        \App\Enums\StatusPemesanan::Lunas,
        \App\Enums\StatusPemesanan::Selesai,
    ], true);
@endphp

<div class="mx-auto max-w-[1440px] px-5 py-12 sm:px-8 lg:px-12 lg:py-16">
    @if (session('sukses'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('sukses') }}</div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-5 border-b border-krem-300 pb-7">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[.25em] text-gold-700">Pelacakan pesanan · Kode booking</p>
            <h1 class="mt-3 font-display text-4xl tracking-[.12em] text-maroon-950 sm:text-5xl">{{ $pemesanan->kode_booking }}</h1>
            <p class="mt-1 text-sm text-maroon-950/60">
                {{ $pemesanan->klien->nama }} · {{ $pemesanan->tanggal_acara->translatedFormat('l, d F Y') }} ·
                {{ substr($pemesanan->jam_acara, 0, 5) }} WIB
            </p>
        </div>
        <x-badge-status :status="$pemesanan->status" class="!px-4 !py-2 !text-sm" />
    </div>

    {{-- Timeline status --}}
    <div class="mt-7 rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_14px_36px_-24px_rgba(35,36,39,.22)] sm:p-8">
        <ol class="grid gap-4 sm:grid-cols-7">
            @foreach ($urutanStatus as $i => $s)
                @php $aktif = $indeks !== false && $i <= $indeks; @endphp
                <li class="relative">
                    <div class="flex items-center gap-2 sm:flex-col sm:text-center">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-xs font-semibold
                            {{ $aktif ? 'bg-[#2E3034] text-krem-50' : 'bg-krem-200 text-maroon-950/40' }}">{{ $i + 1 }}</span>
                        <span class="text-[11px] leading-tight {{ $aktif ? 'font-medium text-maroon-900' : 'text-maroon-950/40' }}">{{ $s->label() }}</span>
                    </div>
                </li>
            @endforeach
        </ol>
        @if (in_array($pemesanan->status, [\App\Enums\StatusPemesanan::Kedaluwarsa, \App\Enums\StatusPemesanan::Dibatalkan, \App\Enums\StatusPemesanan::DijadwalkanUlang], true))
            <p class="mt-4 rounded-lg bg-krem-100 px-3 py-2 text-xs text-maroon-800">
                Status khusus: {{ $pemesanan->status->label() }}. Silakan hubungi admin melalui WhatsApp untuk tindak lanjut.
            </p>
        @endif
    </div>

    <div class="mt-7 grid gap-7 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-6">
            {{-- Detail pemesanan --}}
            <div class="rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_14px_36px_-24px_rgba(35,36,39,.22)] sm:p-8">
                <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Jadwal Anda</p><h2 class="mt-2 font-display text-2xl text-maroon-950">Detail pemesanan</h2>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-maroon-950/50">Paket</dt><dd class="font-medium">{{ $pemesanan->paket->nama }}</dd></div>
                    <div><dt class="text-maroon-950/50">Durasi</dt><dd class="font-medium">{{ $pemesanan->durasi_menit }} menit</dd></div>
                    <div><dt class="text-maroon-950/50">Jumlah orang</dt><dd class="font-medium">{{ $pemesanan->jumlah_orang }} orang</dd></div>
                    <div><dt class="text-maroon-950/50">Lokasi</dt>
                        <dd class="font-medium">{{ $pemesanan->home_service ? 'Layanan di lokasi — ' . $pemesanan->lokasi : 'Studio Nabila Make Up' }}</dd></div>
                    <div><dt class="text-maroon-950/50">Penata rias</dt><dd class="font-medium">{{ $pemesanan->penataRias->nama ?? 'belum ditugaskan' }}</dd></div>
                    <div><dt class="text-maroon-950/50">Kontak</dt><dd class="font-medium">{{ $pemesanan->klien->no_hp }}</dd></div>
                    @if ($pemesanan->catatan)
                        <div class="sm:col-span-2"><dt class="text-maroon-950/50">Catatan</dt><dd class="font-medium">{{ $pemesanan->catatan }}</dd></div>
                    @endif
                </dl>

                <table class="mt-5 w-full text-sm">
                    <tbody class="divide-y divide-krem-200">
                        <tr><td class="py-2 text-maroon-950/60">Harga paket</td><td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->paket->harga, 0, ',', '.') }}</td></tr>
                        @foreach ($pemesanan->layananTambahan as $lt)
                            <tr><td class="py-2 text-maroon-950/60">{{ $lt->layanan->nama }} × {{ $lt->jumlah }}</td>
                                <td class="py-2 text-right">Rp {{ number_format((float) $lt->harga, 0, ',', '.') }}</td></tr>
                        @endforeach
                        @if ((float) $pemesanan->biaya_transport > 0)
                            <tr><td class="py-2 text-maroon-950/60">Transportasi ({{ $pemesanan->zona_transport }})</td>
                                <td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->biaya_transport, 0, ',', '.') }}</td></tr>
                        @endif
                        <tr class="font-semibold"><td class="py-2">Total</td><td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->total, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-2 text-maroon-950/60">DP dibayar</td><td class="py-2 text-right text-emerald-700">Rp {{ number_format((float) $pemesanan->dp_dibayar, 0, ',', '.') }}</td></tr>
                        <tr><td class="py-2 text-maroon-950/60">Sisa pembayaran</td><td class="py-2 text-right font-medium text-maroon-800">Rp {{ number_format($pemesanan->sisaBayar(), 0, ',', '.') }}</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Riwayat --}}
            <div class="kartu rounded-[1.5rem] p-6 shadow-sm sm:p-8">
                <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Aktivitas</p><h2 class="mt-2 font-display text-2xl text-maroon-950">Riwayat perubahan status</h2>
                <ol class="mt-4 space-y-4 border-l border-krem-300 pl-4 text-sm">
                    @foreach ($pemesanan->riwayat->sortByDesc('created_at') as $r)
                        <li class="relative">
                            <span class="absolute -left-[21px] top-1.5 h-2.5 w-2.5 rounded-full bg-gold-400 ring-4 ring-white"></span>
                            <p class="font-medium text-maroon-900">{{ $r->labelStatus() }}</p>
                            <p class="text-xs text-maroon-950/55">
                                {{ $r->created_at->translatedFormat('d M Y, H:i') }} · oleh {{ $r->oleh }}
                                @if ($r->keterangan) — {{ $r->keterangan }} @endif
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            {{-- Petunjuk pembayaran DP --}}
            @if ($bisaUnggah)
                <div class="overflow-hidden rounded-[28px] border border-black/5 bg-white shadow-sm">
                    <div class="bg-[#232427] p-6 text-krem-50">
                        <p class="text-xs uppercase tracking-[0.2em] text-gold-300">Pembayaran DP</p>
                        <p class="mt-1 font-display text-2xl">Rp {{ number_format($jumlahDp, 0, ',', '.') }}</p>
                        <p class="text-xs text-krem-200/75">{{ $pemesanan->persenDp() }}% dari total · sisa dibayar setelah acara</p>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-medium text-maroon-900">Transfer ke rekening</p>
                        <div class="mt-2 space-y-1 rounded-xl bg-[#F4F5F5] p-3 text-sm">
                            <p>{{ \App\Models\Pengaturan::ambil('rekening', 'Bank Mandiri 123-00-4567890-1 a.n. Nabila Make Up') }}</p>
                            <p class="text-xs text-maroon-950/60">Mohon cantumkan kode booking {{ $pemesanan->kode_booking }} pada berita transfer.</p>
                        </div>

                        @if ($pemesanan->slot_dikunci_sampai && $pemesanan->status === \App\Enums\StatusPemesanan::MenungguPembayaran)
                            <p class="mt-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">
                                Bayar sebelum <b>{{ $pemesanan->slot_dikunci_sampai->translatedFormat('d M Y, H:i') }}</b> agar slot tidak dilepas.
                            </p>
                        @endif

                        <form method="POST" action="{{ route('status.bukti', $pemesanan->kode_booking) }}" enctype="multipart/form-data"
                              class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <label class="label-form" for="jenis">Jenis pembayaran</label>
                                <select name="jenis" id="jenis" class="input-form">
                                    <option value="dp">DP (uang muka)</option>
                                    <option value="pelunasan">Pelunasan</option>
                                </select>
                            </div>
                            <div>
                                <label class="label-form" for="jumlah">Nominal transfer (Rp)</label>
                                <input type="number" name="jumlah" id="jumlah" class="input-form" min="1000" value="{{ (int) $jumlahDp }}" required>
                            </div>
                            <div>
                                <label class="label-form" for="bukti">Bukti transfer</label>
                                <input type="file" name="bukti" id="bukti" class="input-form py-2 text-xs" accept="image/*,.pdf" required>
                                <p class="mt-1 text-xs text-maroon-950/50">JPG, PNG, atau PDF maksimal 4 MB.</p>
                            </div>
                            @if ($errors->any())
                                <p class="text-xs text-maroon-700">{{ $errors->first() }}</p>
                            @endif
                            <button type="submit" class="tombol-utama w-full !rounded-full !py-3.5">Unggah bukti pembayaran</button>
                        </form>

                        <a href="{{ $tautanWa }}" target="_blank" rel="noopener"
                           class="mt-3 flex items-center justify-center gap-2 rounded-full border border-emerald-600/30 py-2.5 text-sm font-medium text-emerald-800 hover:bg-emerald-50">
                            Konfirmasi lewat WhatsApp
                        </a>
                    </div>
                </div>
            @endif

            {{-- Bukti terunggah --}}
            @if ($pemesanan->pembayaran->count())
                <div class="rounded-[24px] border border-black/5 bg-white p-5 shadow-sm">
                    <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Riwayat pembayaran</p><h2 class="mt-2 font-display text-xl text-maroon-950">Bukti pembayaran terunggah</h2>
                    <ul class="mt-3 space-y-3 text-xs">
                        @foreach ($pemesanan->pembayaran->sortByDesc('created_at') as $byr)
                            <li class="flex items-center justify-between gap-3 rounded-xl border border-krem-200 p-3">
                                <div>
                                    <p class="font-medium text-maroon-900">{{ ucfirst($byr->jenis) }} · Rp {{ number_format((float) $byr->jumlah, 0, ',', '.') }}</p>
                                    <p class="text-maroon-950/50">{{ $byr->created_at->translatedFormat('d M Y H:i') }}</p>
                                </div>
                                <span class="badge {{ $byr->status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : ($byr->status === 'ditolak' ? 'bg-maroon-100 text-maroon-800 ring-maroon-200' : 'bg-amber-100 text-amber-800 ring-amber-200') }}">
                                    {{ str_replace('_', ' ', $byr->status) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Ulasan --}}
            @if ($bisaUlasan)
                <div class="rounded-[24px] border border-black/5 bg-white p-5 shadow-sm">
                    <p class="text-[9px] font-semibold uppercase tracking-[.2em] text-gold-700">Ulasan Anda</p><h2 class="mt-2 font-display text-xl text-maroon-950">Beri ulasan</h2>
                    @if ($pemesanan->ulasan)
                        <p class="mt-2 text-xs text-maroon-950/60">
                            Anda sudah memberi ulasan {{ $pemesanan->ulasan->rating }}/5.
                            @if (! $pemesanan->ulasan->tampil) Menunggu ditinjau admin. @endif
                        </p>
                    @else
                        <form method="POST" action="{{ route('status.ulasan', $pemesanan->kode_booking) }}" class="mt-3 space-y-3">
                            @csrf
                            <select name="rating" class="input-form" required>
                                @foreach ([5, 4, 3, 2, 1] as $r)
                                    <option value="{{ $r }}">{{ $r }} bintang</option>
                                @endforeach
                            </select>
                            <textarea name="isi" rows="3" class="input-form" placeholder="Ceritakan pengalaman Anda..."></textarea>
                            <button class="tombol-garis w-full">Kirim ulasan</button>
                        </form>
                    @endif
                </div>
            @endif

            <a href="{{ route('status.form') }}" class="block text-center text-sm text-maroon-950/60 hover:text-maroon-800">Cek pesanan lain</a>
        </div>
    </div>
</div>
</x-layout-user>
