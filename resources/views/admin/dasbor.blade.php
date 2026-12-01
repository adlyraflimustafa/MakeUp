<x-layout-admin :title="'Dasbor'">
@php
    $namaDepan = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ')->title();
    $selisih = $statistik['bulan_ini'] - $statistik['bulan_lalu'];
    $jumlahTindakan = array_sum($perluTindakan);
    $sisaTren = collect($tren)->sum('jumlah');
    $nilaiTren = collect($tren)->sum('nilai');
@endphp

{{-- SAMBUTAN --}}
<div class="relative overflow-hidden rounded-2xl bg-maroon-950 px-6 py-5 text-krem-50">
    <div class="absolute inset-0 bg-ornamen opacity-40"></div>
    <div class="relative flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-[11px] uppercase tracking-[0.2em] text-gold-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h2 class="mt-1 font-display text-2xl">Selamat datang, {{ $namaDepan }}</h2>
            <p class="mt-1 text-sm text-krem-200/75">
                @if ($acaraHariIni->count())
                    {{ $acaraHariIni->count() }} acara hari ini · {{ $statistik['sisa_kuota'] }} slot lain masih tersedia
                @else
                    Tidak ada acara hari ini · {{ $statistik['sisa_kuota'] }} dari {{ $statistik['kuota'] }} slot tersedia
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($perluTindakan['verifikasi'])
                <a href="{{ route('admin.pembayaran.index') }}" class="inline-flex items-center gap-2 rounded-full bg-gold-400 px-4 py-2 text-xs font-semibold text-maroon-950 hover:bg-gold-300">
                    <span class="grid h-5 w-5 place-items-center rounded-full bg-maroon-950/15 text-[10px]">{{ $perluTindakan['verifikasi'] }}</span>
                    Verifikasi bukti DP
                </a>
            @else
                <span class="inline-flex items-center gap-2 rounded-full border border-krem-100/20 px-4 py-2 text-xs text-krem-200/80">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13l4 4L19 7" stroke-linecap="round"/></svg>
                    Semua bukti sudah diverifikasi
                </span>
            @endif
            <a href="{{ route('admin.jadwal.index') }}" class="rounded-full border border-krem-100/25 px-4 py-2 text-xs hover:bg-white/10">Kalender jadwal</a>
        </div>
    </div>
</div>

{{-- DUA KOLOM: kiri (acara hari ini + kalender), kanan (angka + tindakan + jadwal + status) --}}
<div class="mt-5 grid gap-5 lg:grid-cols-12">

    {{-- ===== KOLOM KIRI ===== --}}
    <div class="space-y-5 lg:col-span-7">

        {{-- Acara hari ini --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg text-maroon-900">Acara hari ini</h2>
                <span class="text-xs text-maroon-950/45">{{ $statistik['sisa_kuota'] }}/{{ $statistik['kuota'] }} slot sisa</span>
            </div>
            @if ($acaraHariIni->isEmpty())
                <div class="mt-3 rounded-xl border border-dashed border-krem-300 bg-krem-50 px-4 py-6 text-center">
                    <p class="text-sm text-maroon-950/60">Belum ada acara yang dijadwalkan hari ini.</p>
                    <a href="{{ route('admin.jadwal.index') }}" class="mt-1 inline-block text-xs font-medium text-maroon-800 hover:underline">Lihat kalender jadwal →</a>
                </div>
            @else
                <ul class="mt-3 space-y-3">
                    @foreach ($acaraHariIni as $p)
                        <li class="flex items-start gap-3">
                            <span class="w-12 shrink-0 rounded-lg bg-maroon-800 py-1.5 text-center text-xs font-semibold text-krem-50">{{ substr($p->jam_acara, 0, 5) }}</span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.pemesanan.show', $p) }}" class="font-medium text-maroon-900 hover:underline">{{ $p->klien->nama }}</a>
                                <p class="truncate text-xs text-maroon-950/55">
                                    {{ $p->paket->nama }} · {{ $p->home_service ? 'Layanan di lokasi' : 'Studio' }}@if ($p->penataRias) · {{ $p->penataRias->nama }}@endif
                                </p>
                            </div>
                            <x-badge-status :status="$p->status" class="!text-[10px]" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Kalender bulan ini --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-lg text-maroon-900">{{ now()->translatedFormat('F Y') }}</h2>
                    <p class="text-xs text-maroon-950/50">Titik = acara terjadwal · Klik untuk membuka kalender</p>
                </div>
                <a href="{{ route('admin.jadwal.index') }}" class="rounded-full border border-krem-300 px-3 py-1.5 text-xs text-maroon-800 hover:bg-krem-100">Kelola</a>
            </div>

            <div class="mt-3 grid grid-cols-7 gap-1 text-center text-[9px] font-medium uppercase tracking-wide text-maroon-950/40">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
                    <span class="pb-1">{{ $h }}</span>
                @endforeach
            </div>
            <div class="grid grid-cols-7 gap-1">
                @php $awal = \Carbon\Carbon::parse(array_key_first($bulan)); @endphp
                @for ($i = 0; $i < $awal->dayOfWeekIso - 1; $i++)
                    <span></span>
                @endfor
                @foreach ($bulan as $tgl => $info)
                    @php
                        $t = \Carbon\Carbon::parse($tgl);
                        $acara = $pemesananBulan[$tgl] ?? collect();
                        $lewat = $t->lt(today());
                        $dasar = $t->isToday()
                            ? 'bg-maroon-800 text-krem-50 ring-2 ring-gold-400'
                            : ($info['diblokir']
                                ? 'bg-maroon-100 text-maroon-700'
                                : ($lewat ? 'text-maroon-950/25' : ($info['sisa'] > 0 ? 'border border-krem-300 bg-white hover:border-maroon-400' : 'bg-krem-100 text-maroon-950/35')));
                    @endphp
                    <a href="{{ route('admin.jadwal.index') }}"
                       title="{{ $acara->count() }} acara · {{ $info['diblokir'] ? 'studio tutup' : $info['sisa'] . ' slot tersedia' }}"
                       class="relative flex h-11 flex-col items-center justify-center rounded-lg text-[11px] transition {{ $dasar }}">
                        <span class="font-medium">{{ $t->day }}</span>
                        @if ($acara->count())
                            <span class="mt-0.5 flex gap-0.5">
                                @foreach ($acara->take(3) as $a)
                                    <span class="h-1 w-1 rounded-full {{ $t->isToday() ? 'bg-gold-300' : 'bg-maroon-700' }}"></span>
                                @endforeach
                            </span>
                        @elseif (! $lewat && ! $info['diblokir'] && $info['sisa'] > 0)
                            <span class="mt-0.5 h-1 w-1 rounded-full bg-emerald-400"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-[10px] text-maroon-950/50">
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-maroon-700"></span> Ada acara</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-400"></span> Tersedia</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-krem-400"></span> Penuh</span>
                <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-maroon-300"></span> Tutup</span>
            </div>
        </div>
    </div>

    {{-- ===== KOLOM KANAN ===== --}}
    <div class="space-y-5 lg:col-span-5">

        {{-- Angka utama --}}
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-krem-300 bg-white p-4">
                <p class="text-[11px] text-maroon-950/50">Pemesanan bulan ini</p>
                <p class="mt-0.5 font-display text-2xl font-bold text-maroon-900">{{ $statistik['bulan_ini'] }}</p>
                <p class="text-[10px] {{ $selisih >= 0 ? 'text-emerald-700' : 'text-maroon-600' }}">
                    {{ $selisih >= 0 ? '+' : '' }}{{ $selisih }} dari bulan lalu
                </p>
            </div>
            <div class="rounded-2xl border border-gold-300/70 bg-gold-50 p-4">
                <p class="text-[11px] text-gold-900/60">DP terverifikasi</p>
                <p class="mt-0.5 font-display text-lg font-bold text-maroon-900">Rp {{ number_format($statistik['pendapatan_bulan'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-gold-900/60">{{ now()->translatedFormat('F Y') }}</p>
            </div>
            <a href="{{ route('admin.penugasan.index') }}" class="rounded-2xl border border-krem-300 bg-white p-4 transition hover:border-maroon-300">
                <p class="text-[11px] text-maroon-950/50">Penata rias aktif</p>
                <p class="mt-0.5 font-display text-2xl font-bold text-maroon-900">{{ $jumlahPenata }}</p>
                <p class="text-[10px] text-maroon-800">Atur penugasan →</p>
            </a>
            <div class="rounded-2xl border {{ $jumlahTindakan ? 'border-maroon-200 bg-maroon-50' : 'border-krem-300 bg-white' }} p-4">
                <p class="text-[11px] {{ $jumlahTindakan ? 'text-maroon-800/70' : 'text-maroon-950/50' }}">Perlu tindakan</p>
                <p class="mt-0.5 font-display text-2xl font-bold {{ $jumlahTindakan ? 'text-maroon-800' : 'text-maroon-950/30' }}">{{ $jumlahTindakan }}</p>
                <p class="text-[10px] {{ $jumlahTindakan ? 'text-maroon-800' : 'text-maroon-950/30' }}">{{ $jumlahTindakan ? 'Lihat di bawah' : 'Tidak ada antrean' }}</p>
            </div>
        </div>

        {{-- Perlu tindakan --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <h2 class="font-display text-base text-maroon-900">Menunggu tindakan</h2>
            <ul class="mt-2 space-y-1.5">
                @foreach ([
                    ['verifikasi', 'Bukti DP belum diverifikasi', route('admin.pembayaran.index')],
                    ['tanpa_penata', 'Acara tanpa penata rias', route('admin.penugasan.index')],
                    ['segera_kedaluwarsa', 'Slot kedaluwarsa hari ini', route('admin.pemesanan.index', ['status' => 'menunggu_pembayaran'])],
                ] as [$kunci, $judul, $rute])
                    @php $ada = $perluTindakan[$kunci] > 0; @endphp
                    <li>
                        <a href="{{ $rute }}" class="flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 text-xs transition {{ $ada ? 'bg-amber-50 text-maroon-900 hover:bg-amber-100' : 'text-maroon-950/35 hover:bg-krem-50' }}">
                            <span>{{ $judul }}</span>
                            <span class="shrink-0 rounded-full px-2 py-0.5 font-medium {{ $ada ? 'bg-white text-maroon-800' : 'bg-krem-100 text-maroon-950/30' }}">{{ $perluTindakan[$kunci] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Jadwal berikutnya --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-base text-maroon-900">Jadwal berikutnya</h2>
                <a href="{{ route('admin.pemesanan.index') }}" class="text-[11px] text-maroon-800 hover:underline">Semua →</a>
            </div>
            <ul class="mt-1 divide-y divide-krem-200">
                @forelse ($mendatang as $p)
                    <li class="flex items-center gap-3 py-2">
                        <div class="w-9 shrink-0 text-center">
                            <p class="font-display text-sm font-bold leading-none text-maroon-900">{{ $p->tanggal_acara->format('d') }}</p>
                            <p class="text-[9px] uppercase text-maroon-950/45">{{ $p->tanggal_acara->translatedFormat('M') }}</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.pemesanan.show', $p) }}" class="block truncate text-xs font-medium text-maroon-900 hover:underline">{{ $p->klien->nama }}</a>
                            <p class="truncate text-[10px] text-maroon-950/50">{{ substr($p->jam_acara, 0, 5) }} · {{ $p->paket->nama }}</p>
                        </div>
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $p->penataRias ? 'bg-emerald-400' : 'bg-amber-400' }}"
                              title="{{ $p->penataRias ? 'Penata rias: ' . $p->penataRias->nama : 'Belum ada penata rias' }}"></span>
                    </li>
                @empty
                    <li class="py-4 text-center text-xs text-maroon-950/50">Belum ada jadwal berikutnya.</li>
                @endforelse
            </ul>
        </div>

        {{-- Status pemesanan --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <h2 class="font-display text-base text-maroon-900">Status pemesanan</h2>
            @if ($perStatus->isEmpty())
                <p class="mt-2 text-xs text-maroon-950/50">Belum ada pemesanan.</p>
            @else
                <div class="mt-2 flex h-2 overflow-hidden rounded-full bg-krem-200">
                    @foreach ($perStatus as $status => $jumlah)
                        @php $enum = \App\Enums\StatusPemesanan::from($status); @endphp
                        <span class="h-full {{ explode(' ', $enum->warna())[0] }}"
                              style="width: {{ round($jumlah / max(1, $totalPemesanan) * 100, 1) }}%"
                              title="{{ $enum->label() }}: {{ $jumlah }}"></span>
                    @endforeach
                </div>
                <ul class="mt-2 grid gap-x-3 gap-y-1 text-[11px]">
                    @foreach ($perStatus as $status => $jumlah)
                        @php $enum = \App\Enums\StatusPemesanan::from($status); @endphp
                        <li class="flex items-center gap-2">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ explode(' ', $enum->warna())[0] }}"></span>
                            <span class="truncate text-maroon-950/60">{{ $enum->label() }}</span>
                            <span class="ml-auto font-medium text-maroon-900">{{ $jumlah }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Tren 14 hari --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <div class="flex items-baseline justify-between gap-2">
                <h2 class="font-display text-base text-maroon-900">14 hari terakhir</h2>
                <p class="text-[10px] text-maroon-950/50">{{ $sisaTren }} pesanan · Rp {{ number_format($nilaiTren, 0, ',', '.') }}</p>
            </div>
            <div class="mt-3 flex items-end gap-1">
                @foreach ($tren as $t)
                    <div class="group flex flex-1 flex-col items-center gap-1">
                        <div class="flex w-full items-end justify-center" style="height: 48px">
                            <div class="w-full rounded-sm transition group-hover:bg-gold-400 {{ $t['jumlah'] ? 'bg-maroon-800/85' : 'bg-krem-200' }}"
                                 style="height: {{ $t['jumlah'] ? max(6, (int) round($t['jumlah'] / $maks * 48)) : 2 }}px"
                                 title="{{ $t['tanggal'] }} · {{ $t['jumlah'] }} pemesanan · Rp {{ number_format($t['nilai'], 0, ',', '.') }}"></div>
                        </div>
                        <span class="text-[8px] uppercase text-maroon-950/35">{{ $t['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</x-layout-admin>
