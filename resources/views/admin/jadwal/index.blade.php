<x-layout-admin :title="'Kalender & Kuota Jadwal'">
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.jadwal.index', ['bulan' => $bulanSebelum->month, 'tahun' => $bulanSebelum->year]) }}"
           class="rounded-lg border border-krem-300 bg-white px-3 py-1.5 text-sm hover:bg-krem-100">←</a>
        <p class="font-display text-xl text-maroon-900">{{ $awal->translatedFormat('F Y') }}</p>
        <a href="{{ route('admin.jadwal.index', ['bulan' => $bulanSesudah->month, 'tahun' => $bulanSesudah->year]) }}"
           class="rounded-lg border border-krem-300 bg-white px-3 py-1.5 text-sm hover:bg-krem-100">→</a>
    </div>
    <div class="flex flex-wrap gap-2 text-xs">
        <span class="badge bg-emerald-50 text-emerald-800 ring-emerald-200">Kuota harian: {{ $kuotaHarian }} acara</span>
        <span class="badge bg-amber-50 text-amber-800 ring-amber-200">Kunci slot: {{ $menitKunci }} menit</span>
        <span class="badge bg-maroon-50 text-maroon-800 ring-maroon-200">DP: {{ $dpPersen }}%</span>
    </div>
</div>

<div class="mt-5 grid gap-6 xl:grid-cols-12">
    <div class="xl:col-span-8 rounded-2xl border border-krem-300 bg-white p-4">
        <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-maroon-950/50">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
                <span class="py-1">{{ $h }}</span>
            @endforeach
        </div>
        <div class="mt-1 grid grid-cols-7 gap-1">
            @php $offset = ($awal->dayOfWeekIso - 1); @endphp
            @for ($i = 0; $i < $offset; $i++)
                <div></div>
            @endfor
            @foreach ($kalender as $tgl => $info)
                @php $t = \Carbon\Carbon::parse($tgl); $acara = $pemesanan[$tgl] ?? collect(); @endphp
                <div class="min-h-[92px] rounded-lg border p-1.5 text-[11px]
                    {{ $t->isToday() ? 'border-gold-400 bg-gold-50' : ($info['diblokir'] ? 'border-maroon-200 bg-maroon-50' : ($info['sisa'] > 0 ? 'border-krem-200 bg-white' : 'border-krem-200 bg-krem-100')) }}">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold {{ $t->isPast() && ! $t->isToday() ? 'text-maroon-950/40' : 'text-maroon-900' }}">{{ $t->day }}</span>
                        @if ($info['diblokir'])
                            <span class="text-[9px] text-maroon-700">tutup</span>
                        @elseif ($info['sisa'] <= 0)
                            <span class="text-[9px] text-maroon-950/40">penuh</span>
                        @else
                            <span class="text-[9px] text-emerald-700">{{ $info['sisa'] }} slot</span>
                        @endif
                    </div>
                    <div class="mt-1 space-y-0.5">
                        @foreach ($acara as $p)
                            <a href="{{ route('admin.pemesanan.show', $p) }}"
                               class="block truncate rounded bg-maroon-800 px-1 py-0.5 text-[9px] text-krem-50 hover:bg-maroon-900"
                               title="{{ $p->klien->nama }} — {{ $p->paket->nama }}">
                                {{ substr($p->jam_acara, 0, 5) }} {{ $p->klien->nama }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="xl:col-span-4 space-y-6">
        {{-- Blokir tanggal --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Blokir tanggal / jam</h2>
            <p class="mt-1 text-xs text-maroon-950/55">Tanggal yang diblokir tidak ditawarkan pada formulir pemesanan.</p>
            <form method="POST" action="{{ route('admin.jadwal.blokir') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="label-form text-xs" for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="input-form" required>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="label-form text-xs" for="jam_mulai">Jam mulai (opsional)</label>
                        <input type="time" name="jam_mulai" id="jam_mulai" class="input-form">
                    </div>
                    <div>
                        <label class="label-form text-xs" for="jam_selesai">Jam selesai</label>
                        <input type="time" name="jam_selesai" id="jam_selesai" class="input-form">
                    </div>
                </div>
                <div>
                    <label class="label-form text-xs" for="alasan">Alasan</label>
                    <input type="text" name="alasan" id="alasan" class="input-form" placeholder="Acara pribadi / studio tutup">
                </div>
                <button class="tombol-utama w-full !py-2.5 !text-xs">Simpan blokir</button>
            </form>

            <ul class="mt-4 space-y-2 text-xs">
                @foreach ($blokir as $b)
                    <li class="flex items-center justify-between gap-2 rounded-lg bg-krem-100 px-3 py-2">
                        <span>
                            <b>{{ $b->tanggal->format('d/m/Y') }}</b>
                            {{ $b->jam_mulai ? $b->jam_mulai . '–' . $b->jam_selesai : 'sehari penuh' }}
                            <span class="block text-maroon-950/50">{{ $b->alasan }}</span>
                        </span>
                        <form method="POST" action="{{ route('admin.jadwal.blokir.hapus', $b) }}">
                            @csrf @method('DELETE')
                            <button class="text-maroon-700 hover:underline">Buka</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Pengaturan --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Pengaturan pemesanan</h2>
            <form method="POST" action="{{ route('admin.jadwal.pengaturan') }}" class="mt-4 space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="label-form text-xs" for="kuota_harian">Kuota layanan per hari</label>
                    <input type="number" name="kuota_harian" id="kuota_harian" min="1" max="20" class="input-form" value="{{ $kuotaHarian }}">
                </div>
                <div>
                    <label class="label-form text-xs" for="menit_kunci_slot">Batas waktu kunci slot (menit)</label>
                    <input type="number" name="menit_kunci_slot" id="menit_kunci_slot" min="5" max="1440" class="input-form" value="{{ $menitKunci }}">
                </div>
                <div>
                    <label class="label-form text-xs" for="dp_persen">Persentase DP (%)</label>
                    <input type="number" name="dp_persen" id="dp_persen" min="10" max="100" class="input-form" value="{{ $dpPersen }}">
                </div>
                <div>
                    <label class="label-form text-xs" for="rekening">Rekening pembayaran</label>
                    <input type="text" name="rekening" id="rekening" class="input-form" value="{{ \App\Models\Pengaturan::ambil('rekening') }}">
                </div>
                <button class="tombol-garis w-full !py-2.5 !text-xs">Simpan pengaturan</button>
            </form>
        </div>
    </div>
</div>
</x-layout-admin>

