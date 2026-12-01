// Nabila Make Up — skrip sisi klien.

document.addEventListener('DOMContentLoaded', () => {
    // 1. Pilihan tanggal -> muat jam yang tersedia dari kalender master
    const form = document.getElementById('form-jadwal');
    if (form) {
        const tanggal = document.getElementById('input-tanggal');
        const paket = document.getElementById('input-paket');
        const jamWrap = document.getElementById('pilihan-jam');
        const infoKuota = document.getElementById('info-kuota');
        const saran = document.getElementById('saran-tanggal');
        const url = form.dataset.urlJam;

        const muat = async () => {
            if (!tanggal.value || !paket?.value) return;
            jamWrap.innerHTML = '<p class="text-sm text-maroon-900/60">Memuat jam tersedia…</p>';
            try {
                const res = await fetch(`${url}?tanggal=${tanggal.value}&paket=${paket.value}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const data = await res.json();
                infoKuota.textContent = `Sisa kuota tanggal ini: ${data.sisa_kuota} slot`;
                if (!data.jam.length) {
                    jamWrap.innerHTML = '<p class="text-sm text-maroon-700">Jadwal pada tanggal ini sudah penuh atau tutup. Silakan pilih tanggal lain.</p>';
                } else {
                    jamWrap.innerHTML = data.jam
                        .map((j, i) => `
                            <label class="cursor-pointer">
                                <input type="radio" name="jam_acara" value="${j}" class="peer sr-only" ${i === 0 ? 'checked' : ''}>
                                <span class="inline-flex min-w-[76px] justify-center rounded-xl border border-krem-300 bg-white px-3 py-2 text-sm text-maroon-900 peer-checked:border-maroon-700 peer-checked:bg-maroon-800 peer-checked:text-krem-50">${j}</span>
                            </label>`)
                        .join('');
                }
                if (saran && data.saran_tanggal?.length) {
                    saran.innerHTML = data.saran_tanggal
                        .map((t) => `<button type="button" data-tgl="${t.tanggal}" class="js-saran rounded-full border border-gold-300 px-3 py-1 text-xs text-gold-800 hover:bg-gold-100">${t.label}</button>`)
                        .join('');
                }
            } catch (e) {
                jamWrap.innerHTML = '<p class="text-sm text-maroon-700">Gagal memuat jadwal. Coba lagi.</p>';
            }
        };

        tanggal?.addEventListener('change', muat);
        paket?.addEventListener('change', muat);
        if (form.dataset.muat === '1') muat();

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.js-saran');
            if (btn) {
                tanggal.value = btn.dataset.tgl;
                muat();
            }
        });
    }

    // 2. Home service: tampilkan pilihan zona transport & biaya
    const homeService = document.getElementById('input-home-service');
    const zonaWrap = document.getElementById('wrap-zona');
    if (homeService && zonaWrap) {
        const alamatLokasi = document.getElementById('lokasi');
        const toggle = () => {
            const aktif = homeService.checked;
            zonaWrap.classList.toggle('hidden', !aktif);
            if (alamatLokasi) alamatLokasi.required = aktif;

            // Koordinat hanya disimpan saat klien benar-benar memilih home service.
            if (!aktif) {
                ['lokasi-latitude', 'lokasi-longitude', 'lokasi-akurasi', 'lokasi-nama-jalan', 'lokasi-nama-area', 'lokasi-nama-area-latitude', 'lokasi-nama-area-longitude', 'lokasi-nama-desa', 'lokasi-nama-desa-latitude', 'lokasi-nama-desa-longitude', 'lokasi-nama-kecamatan', 'lokasi-nama-kabupaten'].forEach((id) => {
                    const field = document.getElementById(id);
                    if (field) field.value = '';
                });
                const status = document.getElementById('status-gps');
                const tombol = document.getElementById('teks-ambil-lokasi');
                if (status) status.textContent = 'GPS belum diambil. Aktifkan home service untuk menandai titik rumah.';
                if (tombol) tombol.textContent = 'Gunakan lokasi GPS saya';
            }
        };
        homeService.addEventListener('change', toggle);
        toggle();

        const gpsButton = document.getElementById('ambil-lokasi');
        const gpsStatus = document.getElementById('status-gps');
        const latitudeInput = document.getElementById('lokasi-latitude');
        const longitudeInput = document.getElementById('lokasi-longitude');
        const accuracyInput = document.getElementById('lokasi-akurasi');
        const gpsButtonText = document.getElementById('teks-ambil-lokasi');
        const namaJalanInput = document.getElementById('lokasi-nama-jalan');
        const namaAreaInput = document.getElementById('lokasi-nama-area');
        const namaAreaLatitudeInput = document.getElementById('lokasi-nama-area-latitude');
        const namaAreaLongitudeInput = document.getElementById('lokasi-nama-area-longitude');
        const namaDesaInput = document.getElementById('lokasi-nama-desa');
        const namaDesaLatitudeInput = document.getElementById('lokasi-nama-desa-latitude');
        const namaDesaLongitudeInput = document.getElementById('lokasi-nama-desa-longitude');
        const namaKecamatanInput = document.getElementById('lokasi-nama-kecamatan');
        const namaKabupatenInput = document.getElementById('lokasi-nama-kabupaten');

        const gpsTersimpan = () => Boolean(latitudeInput?.value && longitudeInput?.value);
        const areaTersimpan = () => [
            namaAreaInput?.value,
            namaDesaInput?.value,
            namaKecamatanInput?.value,
            namaKabupatenInput?.value,
        ].filter(Boolean).join(' · ');

        // Cari titik tengah dusun/gampong agar nama tempat dapat diletakkan
        // pada posisi geografisnya di dalam peta, bukan hanya di panel alamat.
        const cariTitikNamaTempat = async (nama, wilayah) => {
            if (!nama) return null;
            const query = [nama, wilayah, 'Aceh, Indonesia'].filter(Boolean).join(', ');
            const url = new URL('https://nominatim.openstreetmap.org/search');
            url.search = new URLSearchParams({
                format: 'jsonv2',
                limit: '1',
                q: query,
            }).toString();

            try {
                const response = await fetch(url.toString(), {
                    headers: { Accept: 'application/json', 'Accept-Language': 'id' },
                    cache: 'no-store',
                });
                if (!response.ok) return null;
                const hasil = await response.json();
                if (!hasil.length) return null;
                return {
                    latitude: Number(hasil[0].lat),
                    longitude: Number(hasil[0].lon),
                };
            } catch (error) {
                return null;
            }
        };

        const jeda = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        const simpanTitikLabelPeta = async () => {
            if (namaAreaLatitudeInput) namaAreaLatitudeInput.value = '';
            if (namaAreaLongitudeInput) namaAreaLongitudeInput.value = '';
            if (namaDesaLatitudeInput) namaDesaLatitudeInput.value = '';
            if (namaDesaLongitudeInput) namaDesaLongitudeInput.value = '';

            const wilayahLanjutan = [
                namaDesaInput?.value,
                namaKecamatanInput?.value,
                namaKabupatenInput?.value,
            ].filter(Boolean).join(', ');

            if (namaAreaInput?.value) {
                // Jaga jarak minimal satu detik sejak reverse-geocoding GPS sebelumnya.
                await jeda(1100);
                const titikArea = await cariTitikNamaTempat(namaAreaInput.value, wilayahLanjutan);
                if (titikArea) {
                    namaAreaLatitudeInput.value = titikArea.latitude.toFixed(7);
                    namaAreaLongitudeInput.value = titikArea.longitude.toFixed(7);
                }
            }

            if (namaDesaInput?.value && namaDesaInput.value !== namaAreaInput?.value) {
                // Nominatim publik dibatasi maksimal satu permintaan per detik.
                await jeda(1100);
                const titikDesa = await cariTitikNamaTempat(
                    namaDesaInput.value,
                    [namaKecamatanInput?.value, namaKabupatenInput?.value].filter(Boolean).join(', ')
                );
                if (titikDesa) {
                    namaDesaLatitudeInput.value = titikDesa.latitude.toFixed(7);
                    namaDesaLongitudeInput.value = titikDesa.longitude.toFixed(7);
                }
            }
        };

        if (gpsTersimpan() && gpsStatus) {
            const akurasi = Number(accuracyInput?.value || 0);
            const area = areaTersimpan();
            gpsStatus.textContent = `Titik GPS tersedia${akurasi ? ` · akurasi ±${Math.round(akurasi)} meter` : ''}${area ? ` · ${area}` : ''}. Tekan tombol untuk memperbarui lokasi.`;
            if (gpsButtonText) gpsButtonText.textContent = 'Ambil ulang lokasi GPS';
        }

        // Reverse geocoding hanya dijalankan setelah pengguna meminta GPS.
        // Nama jalan yang belum ada di peta tidak akan direka atau ditebak.
        const cariNamaWilayah = async (latitude, longitude) => {
            const kosongkanLabel = () => {
                [namaJalanInput, namaAreaInput, namaDesaInput, namaKecamatanInput, namaKabupatenInput]
                    .forEach((field) => { if (field) field.value = ''; });
            };

            try {
                if (gpsStatus) gpsStatus.textContent = 'Titik GPS ditemukan. Sedang mencari nama jalan dan wilayah terdekat...';

                const url = new URL('https://nominatim.openstreetmap.org/reverse');
                url.search = new URLSearchParams({
                    format: 'jsonv2',
                    lat: String(latitude),
                    lon: String(longitude),
                    zoom: '18',
                    addressdetails: '1',
                }).toString();

                const response = await fetch(url.toString(), {
                    headers: {
                        Accept: 'application/json',
                        'Accept-Language': 'id',
                    },
                    cache: 'no-store',
                });

                if (!response.ok) throw new Error('Layanan pencarian nama wilayah sedang tidak tersedia.');
                const result = await response.json();
                const address = result.address || {};

                const jalan = address.road || address.residential || address.pedestrian
                    || address.footway || address.path || address.cycleway || '';
                const area = address.hamlet || address.suburb || address.neighbourhood
                    || address.quarter || address.city_district || '';
                const desa = address.village || address.town || address.city
                    || address.locality || '';
                const kecamatan = address.municipality || address.district
                    || address.county || '';
                const kabupaten = address.state_district || address.county
                    || address.state || '';

                if (namaJalanInput) namaJalanInput.value = jalan;
                if (namaAreaInput) namaAreaInput.value = area;
                if (namaDesaInput) namaDesaInput.value = desa;
                if (namaKecamatanInput) namaKecamatanInput.value = kecamatan;
                if (namaKabupatenInput) namaKabupatenInput.value = kabupaten;

                const label = [area, desa, kecamatan, kabupaten].filter(Boolean);
                await simpanTitikLabelPeta();
                if (gpsStatus) {
                    const namaWilayah = label.length ? label.join(' · ') : 'Nama wilayah belum tersedia';
                    const infoJalan = jalan
                        ? `Nama jalan: ${jalan}.`
                        : 'Jalan tepat di titik GPS belum memiliki nama pada data peta; pin rumah tetap disimpan.';
                    gpsStatus.textContent = `GPS berhasil disimpan · akurasi sekitar ±${Math.round(Number(accuracyInput?.value || 0))} meter. ${namaWilayah}. ${infoJalan}`;
                    gpsStatus.classList.remove('text-maroon-950/60');
                    gpsStatus.classList.add('text-emerald-800');
                }
            } catch (error) {
                kosongkanLabel();
                if (gpsStatus) {
                    gpsStatus.textContent = `GPS berhasil diambil, tetapi nama wilayah tidak bisa dimuat saat ini. Koordinat tetap tersimpan dan alamat rumah manual tetap digunakan.`;
                    gpsStatus.classList.remove('text-emerald-800');
                    gpsStatus.classList.add('text-maroon-950/60');
                }
            } finally {
                if (gpsButtonText) gpsButtonText.textContent = 'Perbarui lokasi GPS';
                gpsButton.disabled = false;
            }
        };

        gpsButton?.addEventListener('click', () => {
            if (!homeService.checked) return;
            if (!navigator.geolocation) {
                if (gpsStatus) gpsStatus.textContent = 'Browser atau perangkat ini tidak mendukung GPS. Anda masih dapat mengisi alamat rumah secara manual.';
                return;
            }

            gpsButton.disabled = true;
            if (gpsButtonText) gpsButtonText.textContent = 'Mencari lokasi...';
            if (gpsStatus) gpsStatus.textContent = 'Menghubungkan ke GPS perangkat. Pastikan layanan lokasi aktif dan izinkan permintaan akses yang muncul.';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const coords = position.coords;
                    latitudeInput.value = Number(coords.latitude).toFixed(7);
                    longitudeInput.value = Number(coords.longitude).toFixed(7);
                    accuracyInput.value = Number(coords.accuracy || 0).toFixed(2);

                    // Cari nama jalan/kampung dari koordinat yang baru saja disetujui pengguna.
                    // Tombol tetap nonaktif sampai pencarian nama selesai atau gagal.
                    cariNamaWilayah(coords.latitude, coords.longitude);
                },
                (error) => {
                    const pesan = {
                        1: 'Izin lokasi ditolak. Aktifkan izin lokasi untuk website ini di pengaturan browser, lalu coba lagi.',
                        2: 'Perangkat belum dapat menentukan lokasi. Aktifkan GPS dan pastikan sinyal lokasi tersedia.',
                        3: 'GPS membutuhkan waktu terlalu lama. Coba lagi di area dengan sinyal yang lebih baik.',
                    };
                    if (gpsStatus) {
                        gpsStatus.textContent = `${pesan[error.code] || 'Lokasi tidak dapat diambil.'} Alamat manual tetap dapat digunakan.`;
                        gpsStatus.classList.remove('text-emerald-800');
                        gpsStatus.classList.add('text-maroon-950/60');
                    }
                    if (gpsButtonText) gpsButtonText.textContent = gpsTersimpan() ? 'Perbarui lokasi GPS' : 'Coba ambil GPS lagi';
                    gpsButton.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
            );
        });
    }

    // 3. Estimasi biaya sederhana di sisi klien
    const estimasi = document.getElementById('estimasi-total');
    const hitung = () => {
        if (!estimasi) return;
        let dasar = Number(estimasi.dataset.hargaPaket || 0);
        let tambahan = 0;
        document.querySelectorAll('.js-layanan:checked').forEach((el) => {
            const harga = Number(el.dataset.harga || 0);
            const perOrang = el.dataset.perOrang === '1';
            const orang = Number(document.getElementById('input-orang')?.value || 1);
            tambahan += perOrang ? harga * orang : harga;
        });
        const zona = document.getElementById('input-zona');
        const transport = homeService?.checked && zona ? Number(zona.selectedOptions[0]?.dataset.biaya || 0) : 0;
        const semua = dasar + tambahan + transport;
        const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
        estimasi.textContent = rupiah(semua);
        const dp = document.getElementById('estimasi-dp');
        if (dp) dp.textContent = rupiah(Math.round(semua * Number(dp.dataset.persen || 30) / 100));
    };

    // Harga dasar mengikuti paket yang dipilih (data-harga pada <option>)
    document.getElementById('input-paket')?.addEventListener('change', (e) => {
        const opsi = e.target.selectedOptions[0];
        if (opsi && estimasi) {
            estimasi.dataset.hargaPaket = opsi.dataset.harga || 0;
            const label = document.getElementById('label-harga-paket');
            if (label) label.textContent = 'Rp ' + Number(opsi.dataset.harga || 0).toLocaleString('id-ID');
        }
        hitung();
    });

    document.querySelectorAll('.js-layanan, #input-zona, #input-orang, #input-home-service').forEach((el) => {
        el.addEventListener('change', hitung);
        el.addEventListener('input', hitung);
    });
    hitung();

    // 4. Galeri portofolio: penyaring ringan tanpa reload
    const tombolFilter = document.querySelectorAll('.js-filter');
    tombolFilter.forEach((btn) => {
        btn.addEventListener('click', () => {
            const kat = btn.dataset.kategori;
            tombolFilter.forEach((b) => b.classList.remove('bg-maroon-800', 'text-krem-50'));
            btn.classList.add('bg-maroon-800', 'text-krem-50');
            document.querySelectorAll('[data-kartu-kategori]').forEach((kartu) => {
                kartu.style.display = (!kat || kartu.dataset.kartuKategori === kat) ? '' : 'none';
            });
        });
    });

    // 5. Salin kode booking
    document.querySelectorAll('.js-salin').forEach((btn) => {
        btn.addEventListener('click', async () => {
            await navigator.clipboard.writeText(btn.dataset.kode || '');
            const asal = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => (btn.textContent = asal), 1800);
        });
    });
});
