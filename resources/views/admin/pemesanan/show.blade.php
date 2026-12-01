<x-layout-admin :title="'Pemesanan ' . $pemesanan->kode_booking">
<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <a href="{{ route('admin.pemesanan.index') }}" class="text-xs text-maroon-800 hover:underline">← Daftar pemesanan</a>
        <p class="mt-1 font-display text-2xl tracking-widest text-maroon-900">{{ $pemesanan->kode_booking }}</p>
        <p class="text-xs text-maroon-950/55">Dibuat {{ $pemesanan->created_at->translatedFormat('d F Y, H:i') }}</p>
    </div>
    <x-badge-status :status="$pemesanan->status" class="!px-4 !py-2 !text-sm" />
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-12">
    <div class="xl:col-span-8 space-y-5">
        {{-- Detail --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Data acara &amp; klien</h2>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-maroon-950/50">Nama klien</dt><dd class="font-medium">{{ $pemesanan->klien->nama }}</dd></div>
                <div><dt class="text-xs text-maroon-950/50">WhatsApp</dt>
                    <dd class="font-medium"><a href="https://wa.me/{{ $pemesanan->klien->no_hp }}" target="_blank" class="text-emerald-700 hover:underline">{{ $pemesanan->klien->no_hp }}</a></dd></div>
                <div><dt class="text-xs text-maroon-950/50">Email</dt><dd>{{ $pemesanan->klien->email ?? '—' }}</dd></div>
                <div><dt class="text-xs text-maroon-950/50">Kondisi khusus</dt><dd>{{ $pemesanan->klien->catatan_khusus ?? '—' }}</dd></div>
                <div><dt class="text-xs text-maroon-950/50">Paket</dt><dd class="font-medium">{{ $pemesanan->paket->nama }}</dd></div>
                <div><dt class="text-xs text-maroon-950/50">Durasi</dt><dd>{{ $pemesanan->durasi_menit }} menit · {{ $pemesanan->jumlah_orang }} orang</dd></div>
                <div><dt class="text-xs text-maroon-950/50">Tanggal &amp; jam</dt>
                    <dd class="font-medium">{{ $pemesanan->tanggal_acara->translatedFormat('l, d F Y') }} · {{ substr($pemesanan->jam_acara, 0, 5) }} WIB</dd></div>
                <div><dt class="text-xs text-maroon-950/50">Lokasi</dt>
                    <dd>{{ $pemesanan->home_service ? 'Layanan di lokasi — ' . $pemesanan->lokasi . ' (' . $pemesanan->zona_transport . ')' : 'Studio Nabila Make Up' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-maroon-950/50">Catatan klien</dt><dd>{{ $pemesanan->catatan ?? '—' }}</dd></div>
            </dl>

            <table class="mt-5 w-full text-sm">
                <tbody class="divide-y divide-krem-200">
                    <tr><td class="py-2 text-maroon-950/60">Paket</td><td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->paket->harga, 0, ',', '.') }}</td></tr>
                    @foreach ($pemesanan->layananTambahan as $lt)
                        <tr><td class="py-2 text-maroon-950/60">{{ $lt->layanan->nama }} × {{ $lt->jumlah }}</td>
                            <td class="py-2 text-right">Rp {{ number_format((float) $lt->harga, 0, ',', '.') }}</td></tr>
                    @endforeach
                    @if ((float) $pemesanan->biaya_transport > 0)
                        <tr><td class="py-2 text-maroon-950/60">Transportasi</td>
                            <td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->biaya_transport, 0, ',', '.') }}</td></tr>
                    @endif
                    <tr class="font-semibold"><td class="py-2">Total</td><td class="py-2 text-right">Rp {{ number_format((float) $pemesanan->total, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2 text-maroon-950/60">Sudah dibayar</td><td class="py-2 text-right text-emerald-700">Rp {{ number_format((float) $pemesanan->dp_dibayar, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2 text-maroon-950/60">Sisa</td><td class="py-2 text-right font-medium">Rp {{ number_format($pemesanan->sisaBayar(), 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
        </div>

        @if ($pemesanan->home_service)
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
            <div class="overflow-hidden rounded-2xl border border-krem-300 bg-white">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-krem-200 p-5">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[.18em] text-gold-700">Home service</p>
                        <h2 class="mt-1 font-display text-lg text-maroon-900">Lokasi pelanggan &amp; navigasi</h2>
                        <p class="mt-1 text-xs text-maroon-950/50">Titik tujuan penata rias berdasarkan lokasi yang dibagikan pelanggan.</p>
                    </div>
                    @if ($pemesanan->lokasi_latitude !== null && $pemesanan->lokasi_longitude !== null)
                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Koordinat GPS tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-[10px] font-semibold text-amber-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> GPS belum dibagikan
                        </span>
                    @endif
                </div>

                <div class="p-5">
                    <div class="mb-4 rounded-xl bg-krem-100 p-4">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-maroon-950/45">Alamat tujuan</p>
                        <p class="mt-1 text-sm font-semibold text-maroon-900">{{ $pemesanan->lokasi ?: 'Alamat tidak dicantumkan' }}</p>
                        @if ($pemesanan->lokasi_nama_jalan || $pemesanan->lokasi_nama_area || $pemesanan->lokasi_nama_desa || $pemesanan->lokasi_nama_kecamatan || $pemesanan->lokasi_nama_kabupaten)
                            <div class="mt-3 rounded-xl border border-gold-200 bg-white px-3.5 py-3">
                                <p class="text-[9px] font-bold uppercase tracking-[.14em] text-gold-700">Nama wilayah dari data peta</p>
                                @if ($pemesanan->lokasi_nama_jalan)
                                    <p class="mt-1 text-xs font-semibold text-maroon-900">{{ $pemesanan->lokasi_nama_jalan }}</p>
                                @else
                                    <p class="mt-1 text-[11px] font-medium text-maroon-900">Nama jalan belum tersedia pada data peta di titik ini</p>
                                @endif
                                <p class="mt-1 text-[11px] leading-5 text-maroon-950/65">
                                    {{ collect([$pemesanan->lokasi_nama_area, $pemesanan->lokasi_nama_desa, $pemesanan->lokasi_nama_kecamatan, $pemesanan->lokasi_nama_kabupaten])->filter()->unique()->join(' · ') }}
                                </p>
                            </div>
                        @endif
                        @if ($pemesanan->lokasi_akurasi)
                            <p class="mt-2 text-[10px] text-maroon-950/50">Akurasi GPS saat dibagikan: sekitar ±{{ number_format((float) $pemesanan->lokasi_akurasi, 0, ',', '.') }} meter</p>
                        @endif
                        @if ($pemesanan->lokasi_diambil_pada)
                            <p class="mt-1 text-[10px] text-maroon-950/50">Lokasi diambil pada {{ $pemesanan->lokasi_diambil_pada->translatedFormat('d M Y, H:i') }}</p>
                        @endif
                    </div>

                    @if ($pemesanan->lokasi_latitude !== null && $pemesanan->lokasi_longitude !== null)
                        <div
                            id="peta-lokasi-pelanggan"
                            class="z-0 h-[330px] w-full overflow-hidden rounded-2xl border border-krem-300 sm:h-[420px]"
                            data-lat="{{ $pemesanan->lokasi_latitude }}"
                            data-lng="{{ $pemesanan->lokasi_longitude }}"
                            data-nama-jalan="{{ $pemesanan->lokasi_nama_jalan }}"
                            data-nama-area="{{ $pemesanan->lokasi_nama_area }}"
                            data-nama-area-lat="{{ $pemesanan->lokasi_nama_area_latitude }}"
                            data-nama-area-lng="{{ $pemesanan->lokasi_nama_area_longitude }}"
                            data-nama-desa="{{ $pemesanan->lokasi_nama_desa }}"
                            data-nama-desa-lat="{{ $pemesanan->lokasi_nama_desa_latitude }}"
                            data-nama-desa-lng="{{ $pemesanan->lokasi_nama_desa_longitude }}" 
                            data-nama-kecamatan="{{ $pemesanan->lokasi_nama_kecamatan }}"
                            data-nama-kabupaten="{{ $pemesanan->lokasi_nama_kabupaten }}" 
                        ></div>


                        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                            <button type="button" id="hitung-rute-gps" class="tombol-utama w-full !rounded-xl sm:flex-1">
                                <span id="label-hitung-rute">Cari rute tercepat dari lokasi saya</span>
                            </button>
                            <a
                                id="tautan-google-maps"
                                href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($pemesanan->lokasi_latitude . ',' . $pemesanan->lokasi_longitude) }}&travelmode=driving"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="tombol-garis w-full !rounded-xl sm:w-auto"
                            >Buka di Google Maps ↗</a>
                        </div>
                        <p id="status-rute-gps" role="status" aria-live="polite" class="mt-3 rounded-xl bg-krem-100 px-4 py-3 text-xs leading-5 text-maroon-950/65">
                            Peta menampilkan titik rumah pelanggan. Tekan tombol rute untuk membagikan lokasi perangkat penata rias sebagai titik awal dan menghitung perjalanan tercepat.
                        </p>
                        <div id="ringkasan-rute-gps" class="mt-3 hidden grid-cols-2 gap-3 sm:grid-cols-3">
                            <div class="rounded-xl border border-krem-200 p-3"><p class="text-[9px] uppercase tracking-wide text-maroon-950/45">Jarak rute</p><p id="jarak-rute-gps" class="mt-1 text-lg font-bold text-maroon-900">—</p></div>
                            <div class="rounded-xl border border-krem-200 p-3"><p class="text-[9px] uppercase tracking-wide text-maroon-950/45">Estimasi waktu</p><p id="waktu-rute-gps" class="mt-1 text-lg font-bold text-maroon-900">—</p></div>
                            <div class="col-span-2 rounded-xl border border-krem-200 p-3 sm:col-span-1"><p class="text-[9px] uppercase tracking-wide text-maroon-950/45">Metode</p><p class="mt-1 text-sm font-bold text-maroon-900">Rute tercepat · mobil</p></div>
                        </div>
                        <p class="mt-3 text-[10px] leading-5 text-maroon-950/45">Rute dan waktu tempuh merupakan estimasi dari jaringan jalan OpenStreetMap. Kondisi lalu lintas langsung dapat berbeda; gunakan Google Maps untuk navigasi saat perjalanan.</p>
                    @else
                        <div class="rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-5 text-sm text-amber-900">
                            <p class="font-semibold">Pelanggan belum membagikan titik GPS.</p>
                            <p class="mt-1 text-xs leading-5 text-amber-900/75">Gunakan alamat tertulis untuk mencari lokasi tujuan. Rute otomatis pada peta akan tersedia setelah pelanggan membagikan koordinat GPS pada pemesanan berikutnya.</p>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($pemesanan->lokasi ?? '') }}&travelmode=driving" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex rounded-full bg-white px-4 py-2 text-xs font-semibold text-amber-900 shadow-sm hover:bg-amber-100">Cari alamat di Google Maps ↗</a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Bukti pembayaran --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Bukti pembayaran</h2>
            @forelse ($pemesanan->pembayaran as $byr)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-krem-200 p-3 text-sm">
                    <div>
                        <p class="font-medium">{{ ucfirst($byr->jenis) }} · Rp {{ number_format((float) $byr->jumlah, 0, ',', '.') }}</p>
                        <p class="text-xs text-maroon-950/50">{{ $byr->created_at->translatedFormat('d M Y H:i') }} · {{ $byr->status }}</p>
                        @if ($byr->catatan_admin)<p class="text-xs text-maroon-700">{{ $byr->catatan_admin }}</p>@endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($byr->bukti)
                            <a href="{{ url_gambar($byr->bukti) }}" target="_blank"
                               class="rounded-full border border-krem-300 px-3 py-1 text-xs hover:bg-krem-100">Lihat bukti</a>
                        @endif
                        @if ($byr->status === 'menunggu_verifikasi')
                            <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $byr) }}">
                                @csrf @method('PUT')
                                <button class="rounded-full bg-emerald-600 px-3 py-1 text-xs text-white hover:bg-emerald-700">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.pembayaran.tolak', $byr) }}" class="flex items-center gap-1">
                                @csrf @method('PUT')
                                <input type="text" name="catatan_admin" placeholder="Alasan tolak" class="input-form !w-32 !py-1 !text-xs" required>
                                <button class="rounded-full bg-maroon-700 px-3 py-1 text-xs text-white hover:bg-maroon-800">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="mt-3 text-sm text-maroon-950/50">Belum ada bukti pembayaran diunggah.</p>
            @endforelse
        </div>

        {{-- Riwayat --}}
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Riwayat status</h2>
            <ol class="mt-4 space-y-3 border-l border-krem-300 pl-4 text-sm">
                @foreach ($pemesanan->riwayat->sortByDesc('created_at') as $r)
                    <li class="relative">
                        <span class="absolute -left-[21px] top-1.5 h-2.5 w-2.5 rounded-full bg-gold-400 ring-4 ring-white"></span>
                        <p class="font-medium">{{ $r->labelStatus() }}</p>
                        <p class="text-xs text-maroon-950/50">{{ $r->created_at->translatedFormat('d M Y H:i') }} · {{ $r->oleh }}
                            @if ($r->keterangan) — {{ $r->keterangan }} @endif</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    {{-- Aksi --}}
    <div class="xl:col-span-4 space-y-5">
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Ubah status</h2>
            @if ($pilihanStatus->isEmpty())
                <p class="mt-2 text-sm text-maroon-950/50">Status ini sudah final.</p>
            @else
                <form method="POST" action="{{ route('admin.pemesanan.status', $pemesanan) }}" class="mt-3 space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="label-form text-xs" for="status">Status baru</label>
                        <select name="status" id="status" class="input-form">
                            @foreach ($pilihanStatus as $s)
                                <option value="{{ $s->value }}">{{ $s->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-form text-xs" for="keterangan">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="input-form" placeholder="opsional">
                    </div>
                    <button class="tombol-utama w-full !py-2.5 !text-xs">Simpan perubahan</button>
                </form>
            @endif
        </div>

        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Penugasan penata rias</h2>
            <form method="POST" action="{{ route('admin.penugasan.tugaskan', $pemesanan) }}" class="mt-3 space-y-3">
                @csrf
                <select name="penata_rias_id" class="input-form">
                    <option value="">— belum ditugaskan —</option>
                    @foreach ($penata as $m)
                        <option value="{{ $m->id }}" @selected($pemesanan->penata_rias_id === $m->id)>{{ $m->nama }} — {{ $m->spesialisasi }}</option>
                    @endforeach
                </select>
                <button class="tombol-garis w-full !py-2.5 !text-xs">Simpan penugasan</button>
            </form>
        </div>

        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Pindah jadwal</h2>
            <form method="POST" action="{{ route('admin.pemesanan.jadwal', $pemesanan) }}" class="mt-3 space-y-3">
                @csrf @method('PUT')
                <input type="date" name="tanggal_acara" class="input-form" value="{{ $pemesanan->tanggal_acara->toDateString() }}" required>
                <input type="time" name="jam_acara" class="input-form" value="{{ substr($pemesanan->jam_acara, 0, 5) }}" required>
                <input type="text" name="alasan" class="input-form" placeholder="Alasan pemindahan">
                <button class="tombol-garis w-full !py-2.5 !text-xs">Pindahkan &amp; beri tahu klien</button>
            </form>
        </div>

        @if ($pemesanan->ulasan)
            <div class="rounded-2xl border border-gold-300 bg-gold-50 p-5 text-sm">
                <p class="font-medium text-maroon-900">Ulasan klien</p>
                <p class="mt-1">{{ str_repeat('★', $pemesanan->ulasan->rating) }} ({{ $pemesanan->ulasan->rating }}/5)</p>
                <p class="mt-1 text-xs text-maroon-950/70">{{ $pemesanan->ulasan->isi }}</p>
            </div>
        @endif
    </div>
</div>

@if ($pemesanan->home_service && $pemesanan->lokasi_latitude !== null && $pemesanan->lokasi_longitude !== null)
    @push('skrip')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapElement = document.getElementById('peta-lokasi-pelanggan');
                const routeButton = document.getElementById('hitung-rute-gps');
                if (!mapElement || !routeButton || !window.L) return;

                const destinationLat = Number(mapElement.dataset.lat);
                const destinationLng = Number(mapElement.dataset.lng);
                const destination = [destinationLat, destinationLng];

                const map = L.map(mapElement, {
                    scrollWheelZoom: false,
                    zoomControl: true,
                    zoomSnap: 0.5,
                }).setView(destination, 16);

                // CARTO Voyager mempunyai hierarki label jalan, kawasan, dan POI.
                // Kuncinya disimpan di .env agar tidak ditanam langsung ke source code.
                const cartoKey = @json(config('services.carto.basemap_key'));
                const memakaiCarto = Boolean(cartoKey);
                const tileUrl = memakaiCarto
                    ? 'https://basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}.png'
                        + '?key=' + encodeURIComponent(cartoKey)
                    : 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';

                const tileAttribution = memakaiCarto
                    ? '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors, &copy; <a href="https://carto.com/attribution/" target="_blank" rel="noopener">CARTO</a>'
                    : '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors';

                L.tileLayer(tileUrl, {
                    minZoom: 0,
                    maxZoom: 20,
                    maxNativeZoom: 20,
                    attribution: tileAttribution,
                    updateWhenIdle: true,
                    keepBuffer: 2,
                }).addTo(map);

                const namaJalan = mapElement.dataset.namaJalan || '';
                const namaArea = mapElement.dataset.namaArea || '';
                const namaDesa = mapElement.dataset.namaDesa || '';
                const namaKecamatan = mapElement.dataset.namaKecamatan || '';
                const namaKabupaten = mapElement.dataset.namaKabupaten || '';
                const labelUtama = namaJalan || [namaArea, namaDesa].filter(Boolean).join(' · ') || 'Titik rumah pelanggan';
                const labelWilayah = [namaKecamatan, namaKabupaten].filter(Boolean).join(' · ');

                const markerRumah = L.marker(destination).addTo(map)
                    .bindPopup('<strong>Lokasi rumah pelanggan</strong>')
                    .bindTooltip('Rumah pelanggan', {
                        permanent: true,
                        direction: 'bottom',
                        offset: [0, 10],
                        opacity: 1,
                        className: 'label-rumah-pelanggan',
                    });

                // Nama dusun dan gampong ditempatkan di titik geografis wilayahnya.
                const styleLabelPeta = document.createElement('style');
                styleLabelPeta.textContent = `
                    .leaflet-tooltip.label-peta-dusun,
                    .leaflet-tooltip.label-peta-desa {
                        border: 1px solid rgba(122,38,58,.22);
                        border-radius: 8px;
                        padding: 5px 9px;
                        color: #5C1B2B;
                        background: rgba(255,255,255,.96);
                        box-shadow: 0 3px 12px rgba(35,36,39,.16);
                        font: 700 11px/1.25 Inter,Arial,sans-serif;
                        white-space: nowrap;
                    }
                    .leaflet-tooltip.label-peta-desa {
                        border-color: rgba(80,112,83,.28);
                        color: #355D3B;
                        background: rgba(248,253,247,.97);
                    }
                    .leaflet-tooltip.label-rumah-pelanggan {
                        border: 0;
                        border-radius: 6px;
                        padding: 4px 7px;
                        color: white;
                        background: #7A263A;
                        box-shadow: 0 2px 8px rgba(0,0,0,.18);
                        font: 700 10px/1.2 Inter,Arial,sans-serif;
                        white-space: nowrap;
                    }
                    .leaflet-tooltip.label-rumah-pelanggan:before,
                    .leaflet-tooltip.label-peta-dusun:before,
                    .leaflet-tooltip.label-peta-desa:before { display:none; }
                `;
                document.head.appendChild(styleLabelPeta);

                const titikNamaTempat = [];
                const tambahLabelWilayah = (nama, latitude, longitude, jenis) => {
                    if (!nama || latitude === '' || longitude === '' || latitude === null || longitude === null) return;
                    const lat = Number(latitude);
                    const lng = Number(longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

                    const titik = [lat, lng];
                    // Hindari hasil geocoding yang salah wilayah atau terlalu jauh dari pin.
                    if (map.distance(destination, titik) > 10000) return;

                    L.tooltip({
                        permanent: true,
                        direction: 'center',
                        opacity: 1,
                        className: jenis === 'desa' ? 'label-peta-desa' : 'label-peta-dusun',
                    })
                        .setContent(L.Util.escapeHTML(nama))
                        .setLatLng(titik)
                        .addTo(map);

                    titikNamaTempat.push(titik);
                };

                tambahLabelWilayah(
                    namaArea,
                    mapElement.dataset.namaAreaLat,
                    mapElement.dataset.namaAreaLng,
                    'dusun'
                );
                tambahLabelWilayah(
                    namaDesa,
                    mapElement.dataset.namaDesaLat,
                    mapElement.dataset.namaDesaLng,
                    'desa'
                );

                // Bingkai otomatis memastikan label wilayah dan pin rumah terlihat bersamaan.
                if (titikNamaTempat.length) {
                    const semuaTitikPeta = [destination, ...titikNamaTempat];
                    map.fitBounds(L.latLngBounds(semuaTitikPeta), {
                        padding: [75, 90],
                        maxZoom: 16,
                    });
                }

                // Ringkasan nama gampong dan kecamatan selalu terlihat di sudut peta.
                if (namaArea || namaDesa || labelWilayah) {
                    const labelControl = L.control({ position: 'topright' });
                    labelControl.onAdd = () => {
                        const panel = L.DomUtil.create('div', 'label-peta-wilayah');
                        panel.style.cssText = 'max-width:230px;padding:10px 12px;border:1px solid rgba(35,36,39,.10);border-radius:12px;background:rgba(255,255,255,.96);box-shadow:0 5px 18px rgba(35,36,39,.14);font:12px/1.45 Inter,Arial,sans-serif;color:#232427;';
                        const title = L.DomUtil.create('div', '', panel);
                        title.style.cssText = 'font-weight:700;color:#7A263A;';
                        title.textContent = [namaArea, namaDesa].filter(Boolean).join(' · ') || 'Wilayah pelanggan';
                        if (labelWilayah) {
                            const detail = L.DomUtil.create('div', '', panel);
                            detail.style.cssText = 'margin-top:3px;font-size:10px;color:#686A70;';
                            detail.textContent = labelWilayah;
                        }
                        L.DomEvent.disableClickPropagation(panel);
                        L.DomEvent.disableScrollPropagation(panel);
                        return panel;
                    };
                    labelControl.addTo(map);
                }

                let originMarker = null;
                let routeLayer = null;
                const status = document.getElementById('status-rute-gps');
                const label = document.getElementById('label-hitung-rute');
                const summary = document.getElementById('ringkasan-rute-gps');
                const mapLink = document.getElementById('tautan-google-maps');

                const setStatus = (message) => {
                    if (status) status.textContent = message;
                };

                routeButton.addEventListener('click', () => {
                    if (!navigator.geolocation) {
                        setStatus('Browser ini tidak mendukung GPS. Gunakan tombol Google Maps untuk navigasi ke alamat pelanggan.');
                        return;
                    }

                    routeButton.disabled = true;
                    if (label) label.textContent = 'Mengambil lokasi penata rias...';
                    setStatus('Meminta izin lokasi perangkat penata rias untuk menentukan titik awal rute.');

                    navigator.geolocation.getCurrentPosition(async (position) => {
                        const originLat = position.coords.latitude;
                        const originLng = position.coords.longitude;

                        if (originMarker) map.removeLayer(originMarker);
                        originMarker = L.marker([originLat, originLng]).addTo(map)
                            .bindPopup('<strong>Lokasi awal</strong><br>Perangkat penata rias');

                        if (routeLayer) {
                            map.removeLayer(routeLayer);
                            routeLayer = null;
                        }

                        if (label) label.textContent = 'Menghitung rute tercepat...';
                        setStatus('Lokasi awal ditemukan. Sedang menghitung rute berkendara tercepat melalui jaringan jalan.');

                        if (mapLink) {
                            mapLink.href = 'https://www.google.com/maps/dir/?api=1'
                                + '&origin=' + encodeURIComponent(originLat + ',' + originLng)
                                + '&destination=' + encodeURIComponent(destinationLat + ',' + destinationLng)
                                + '&travelmode=driving';
                        }

                        try {
                            const coordinates = originLng + ',' + originLat + ';' + destinationLng + ',' + destinationLat;
                            const routeUrl = 'https://router.project-osrm.org/route/v1/driving/' + coordinates
                                + '?overview=full&geometries=geojson&steps=true&alternatives=false';

                            const response = await fetch(routeUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) throw new Error('Layanan rute tidak dapat dihubungi.');
                            const result = await response.json();
                            if (result.code !== 'Ok' || !result.routes?.length) {
                                throw new Error('Rute jalan untuk kedua titik tersebut tidak ditemukan.');
                            }

                            const route = result.routes[0];
                            routeLayer = L.geoJSON(route.geometry, {
                                style: { color: '#7A263A', weight: 5, opacity: 0.88 },
                            }).addTo(map);

                            const batasRute = routeLayer.getBounds();
                            titikNamaTempat.forEach((titik) => batasRute.extend(titik));
                            map.fitBounds(batasRute, { padding: [55, 55], maxZoom: 16 });

                            const kilometer = route.distance / 1000;
                            const menit = Math.max(1, Math.round(route.duration / 60));
                            const formatWaktu = menit >= 60
                                ? Math.floor(menit / 60) + ' jam ' + (menit % 60) + ' menit'
                                : menit + ' menit';

                            document.getElementById('jarak-rute-gps').textContent = kilometer.toFixed(1) + ' km';
                            document.getElementById('waktu-rute-gps').textContent = formatWaktu;
                            summary?.classList.remove('hidden');
                            summary?.classList.add('grid');
                            setStatus('Rute tercepat berhasil dihitung dari lokasi perangkat penata rias menuju rumah pelanggan. Ikuti garis merah pada peta.');
                        } catch (error) {
                            setStatus((error.message || 'Rute otomatis gagal dihitung.') + ' Anda masih dapat membuka Google Maps untuk navigasi.');
                        } finally {
                            routeButton.disabled = false;
                            if (label) label.textContent = 'Hitung ulang rute dari lokasi saya';
                        }
                    }, (error) => {
                        const pesan = {
                            1: 'Izin lokasi ditolak. Aktifkan izin lokasi pada browser agar rute dapat dimulai dari posisi penata rias.',
                            2: 'Posisi perangkat belum dapat ditemukan. Aktifkan layanan lokasi dan coba lagi.',
                            3: 'Permintaan GPS terlalu lama. Coba lagi.',
                        };
                        setStatus((pesan[error.code] || 'Lokasi perangkat tidak dapat diambil.') + ' Google Maps tetap dapat dibuka sebagai alternatif.');
                        routeButton.disabled = false;
                        if (label) label.textContent = 'Coba ambil lokasi & hitung rute';
                    }, { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 });
                });

                setTimeout(() => map.invalidateSize(), 150);
            });
        </script>
    @endpush
@endif
</x-layout-admin>

