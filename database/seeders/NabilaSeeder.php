<?php

namespace Database\Seeders;

use App\Enums\StatusPemesanan as S;
use App\Models\BlokirJadwal;
use App\Models\KategoriLayanan;
use App\Models\Klien;
use App\Models\LayananTambahan;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Models\Pengaturan;
use App\Models\Portofolio;
use App\Models\User;
use App\Services\KodeBookingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NabilaSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'nabila@nabilamakeup.id'], [
            'name' => 'Nabila (Pemilik)',
            'password' => bcrypt('admin12345'),
            'role' => 'super_admin',
            'no_hp' => '6285360868689',
            'aktif' => true,
        ]);

        User::updateOrCreate(['email' => 'admin@nabilamakeup.id'], [
            'name' => 'Admin Operasional',
            'password' => bcrypt('admin12345'),
            'role' => 'admin',
            'no_hp' => '6285360868689',
            'aktif' => true,
        ]);

        foreach ([
            'kuota_harian' => 2,
            'menit_kunci_slot' => 60,
            'dp_persen' => 30,
            'jam_buka' => '08:00',
            'jam_tutup' => '17:00',
            'rekening' => 'Bank Mandiri 123-00-4567890-1 a.n. Nabila Make Up',
        ] as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai);
        }

        $kategori = [
            ['Pengantin', 'Riasan akad, resepsi, dan prosesi adat Aceh lengkap dengan hair do.', 1],
            ['Wisuda', 'Riasan natural dan tahan lama untuk upacara wisuda serta foto bersama.', 2],
            ['Acara Formal', 'Riasan untuk mengisi acara, panggung, dan pertemuan resmi.', 3],
            ['Sesi Foto', 'Make up khusus kamera untuk prewedding dan foto studio.', 4],
            ['Acara Keluarga', 'Riasan ibu, saudara, dan pendamping pada acara keluarga.', 5],
            ['Acara Adat', 'Riasan untuk pengajian, bainai, siraman, dan acara budaya.', 6],
            ['Acara Khusus', 'Lamaran, pelantikan, pesta, dan pemotretan.', 7],
        ];

        $kat = [];
        foreach ($kategori as [$nama, $deskripsi, $urutan]) {
            $kat[$nama] = KategoriLayanan::updateOrCreate(
                ['slug' => Str::slug($nama)],
                ['nama' => $nama, 'deskripsi' => $deskripsi, 'urutan' => $urutan]
            );
        }

        $penata = [
            ['Nabila', 'Pengantin & adat Aceh', 'img/mua/penata-01.jpg'],
            ['Rahmi', 'Wisuda & riasan natural', 'img/mua/penata-02.jpg'],
            ['Cut Sari', 'Sesi foto & editorial', 'img/mua/penata-03.jpg'],
        ];
        foreach ($penata as $i => [$nama, $spek, $foto]) {
            PenataRias::updateOrCreate(['nama' => $nama], [
                'no_hp' => '62853608686'.(90 + $i),
                'spesialisasi' => $spek,
                'bio' => 'Penata rias Nabila Make Up dengan pengalaman menangani acara di Banda Aceh dan sekitarnya.',
                'foto' => $foto,
                'aktif' => true,
            ]);
        }

        // Sumber harga: PRICELIST NABILA MAKEUP 2026 (D:\SMSTR 5\TA\FINAL)
        $paket = [
            // WEDDING PACKAGE
            ['Pengantin', 'Akad Ceremony (Makeup Only)', 1500000, 120, 1, 'Paket akad nikah riasan saja, sudah termasuk hijabdo dan softlens.', 'img/portfolio/pengantin-01.jpg'],
            ['Pengantin', 'Akad Ceremony (Makeup + Attire Set)', 3000000, 150, 1, 'Paket akad nikah lengkap dengan attire set, hijabdo, dan softlens.', 'img/portfolio/pengantin-03.jpg'],
            ['Pengantin', 'Resepsi / Reception (Makeup Only)', 1500000, 150, 1, 'Riasan resepsi saja, sudah termasuk hijabdo dan softlens.', 'img/portfolio/pengantin-04.jpg'],
            ['Pengantin', 'Resepsi / Reception (Makeup + Attire Set)', 4000000, 180, 1, 'Riasan resepsi lengkap dengan attire set, sunting Aceh, dan softlens.', 'img/portfolio/pengantin-02.jpg'],
            ['Pengantin', 'Wedding Package Same Day (Akad + Reception)', 2500000, 240, 1, 'Makeup akad dan resepsi dalam satu hari, sudah termasuk touch up.', 'img/brand/hero-01.jpg'],
            ['Pengantin', 'Makeup + Attire Set Akad & Reception', 6000000, 300, 1, 'Paket terlengkap: makeup dan attire set akad serta resepsi, termasuk hijabdo, sunting Aceh, retouch, dan softlens.', 'img/brand/hero-02.jpg'],
            // REGULAR PACKAGE
            ['Acara Adat', 'Pengajian | Bainai | Siraman', 400000, 90, 1, 'Riasan untuk rangkaian acara adat pengajian, bainai, atau siraman.', 'img/portfolio/formal-01.jpg'],
            ['Acara Khusus', 'Special Occasion (Acara Spesial)', 400000, 90, 1, 'Riasan untuk acara spesial yang membutuhkan tampilan lebih menonjol.', 'img/portfolio/formal-02.jpg'],
            ['Acara Khusus', 'Engagement', 400000, 90, 1, 'Riasan untuk acara lamaran atau pertunangan.', 'img/portfolio/foto-02.jpg'],
            ['Sesi Foto', 'Prewedding / Postwedding', 400000, 120, 1, 'Riasan untuk sesi foto prewedding maupun postwedding.', 'img/portfolio/foto-02.jpg'],
            ['Acara Khusus', 'Inauguration / Pelantikan', 400000, 90, 1, 'Riasan untuk acara pelantikan atau serah terima jabatan.', 'img/portfolio/formal-01.jpg'],
            ['Acara Khusus', 'Party / Photoshoot', 400000, 90, 1, 'Riasan pesta atau sesi pemotretan.', 'img/portfolio/foto-01.jpg'],
            ['Wisuda', 'Wisuda / Sumdok', 350000, 90, 1, 'Riasan wisuda untuk upacara dan sesi foto bersama.', 'img/portfolio/wisuda-01.jpg'],
            ['Wisuda', 'Yudisium', 350000, 90, 1, 'Riasan untuk acara yudisium fakultas.', 'img/portfolio/wisuda-01.jpg'],
            ['Acara Keluarga', 'Tasyakuran (7 Bulanan & Aqiqah)', 350000, 75, 1, 'Riasan untuk acara tasyakuran tujuh bulanan atau aqiqah.', 'img/portfolio/keluarga-01.jpg'],
            ['Acara Keluarga', 'Bridesmaid', 300000, 75, 1, 'Riasan untuk pendamping pengantin (per orang).', 'img/portfolio/formal-02.jpg'],
            ['Acara Keluarga', 'Family Bride / Groom', 300000, 75, 1, 'Riasan untuk keluarga pengantin (per orang).', 'img/portfolio/keluarga-01.jpg'],
            ['Acara Khusus', 'Attending Event', 300000, 75, 1, 'Riasan untuk menghadiri acara penting.', 'img/mua/penata-01.jpg'],
            ['Acara Adat', 'Cultural Events (Acara Adat)', 300000, 90, 1, 'Riasan untuk acara budaya dan adat.', 'img/mua/penata-03.jpg'],
        ];

        foreach ($paket as $i => [$kategoriNama, $nama, $harga, $durasi, $kapasitas, $deskripsi, $gambar]) {
            PaketLayanan::updateOrCreate(['slug' => Str::slug($nama)], [
                'kategori_id' => $kat[$kategoriNama]->id,
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'harga' => $harga,
                'durasi_menit' => $durasi,
                'kapasitas_per_slot' => $kapasitas,
                'home_service' => true,
                'aktif' => true,
                'gambar' => str_contains($gambar, '/') ? $gambar : 'img/paket/'.$gambar.'.jpg',
                'urutan' => $i + 1,
            ]);
        }

        // Layanan tambahan sesuai pricelist 2026
        foreach ([
            ['Sunting Melayu', 300000, false],
            ['Hairdo', 200000, false],
            ['Soflens by MUA', 50000, true],
            ['Hijabdo (Regular Package)', 0, false],
            ['Transport fee', 0, false],
        ] as [$nama, $harga, $perOrang]) {
            LayananTambahan::updateOrCreate(['nama' => $nama], [
                'harga' => $harga, 'per_orang' => $perOrang, 'aktif' => true,
            ]);
        }

        $galeri = [
            ['Riasan Akad Adat Aceh', 'Pengantin', 'pengantin-01', 1],
            ['Pengantin Resepsi Modern', 'Pengantin', 'pengantin-02', 0],
            ['Sanggul & Aksesori Emas', 'Pengantin', 'pengantin-03', 1],
            ['Riasan Pengantin Natural', 'Pengantin', 'pengantin-04', 0],
            ['Wisuda Fakultas MIPA', 'Wisuda', 'wisuda-01', 1],
            ['Wisuda dengan Hijab', 'Wisuda', 'foto-01', 0],
            ['Special Occasion (Acara Spesial)', 'Acara Formal', 'formal-01', 0],
            ['Riasan Panggung', 'Acara Formal', 'formal-02', 0],
            ['Make Up Sesi Foto', 'Sesi Foto', 'foto-02', 1],
            ['Foto Keluarga', 'Sesi Foto', 'keluarga-01', 0],
        ];
        foreach ($galeri as $i => [$judul, $kategoriNama, $file, $unggulan]) {
            Portofolio::updateOrCreate(['judul' => $judul], [
                'kategori_id' => $kat[$kategoriNama]->id,
                'penata_rias_id' => PenataRias::inRandomOrder()->first()?->id,
                'tema' => 'Hasil dokumentasi Nabila Make Up',
                'deskripsi' => 'Dokumentasi hasil riasan pada acara klien Nabila Make Up.',
                'gambar' => 'img/portfolio/'.$file.'.jpg',
                'tampil' => true,
                'unggulan' => (bool) $unggulan,
            ]);
        }

        // ------- Data pemesanan contoh agar dasbor terlihat hidup -------
        $contoh = [
            ['Siti Rahmani', '628117700011', 'Resepsi / Reception (Makeup Only)', 12, '09:00', S::Terverifikasi, 1, 1],
            ['Intan Permata', '628117700012', 'Wisuda / Sumdok', 5, '10:00', S::MenungguVerifikasi, 0, 0],
            ['Nurul Huda', '628117700013', 'Special Occasion (Acara Spesial)', 3, '13:00', S::MenungguPembayaran, 0, 0],
            ['Cut Maulida', '628117700014', 'Prewedding / Postwedding', -8, '08:00', S::Selesai, 1, 1],
            ['Fajriah', '628117700015', 'Akad Ceremony (Makeup Only)', -20, '07:30', S::Lunas, 1, 1],
            ['Dara Aulia', '628117700016', 'Yudisium', 20, '11:00', S::PenataRiasDitugaskan, 0, 0],
        ];

        $kode = app(KodeBookingService::class);
        foreach ($contoh as [$nama, $hp, $paketNama, $offsetHari, $jam, $status, $dp, $transport]) {
            $p = PaketLayanan::where('slug', Str::slug($paketNama))->first();
            if (! $p) {
                continue;
            }

            $klien = Klien::updateOrCreate(['no_hp' => $hp], ['nama' => $nama, 'email' => null]);
            $biayaTransport = $transport ? 100000 : 0;
            $totalLayanan = (float) $p->harga;
            $pemesanan = Pemesanan::where('klien_id', $klien->id)->where('paket_id', $p->id)->first()
                ?? new Pemesanan(['kode_booking' => $kode->buat(), 'token_akses' => $kode->token()]);

            $pemesanan->fill([
                'klien_id' => $klien->id,
                'paket_id' => $p->id,
                'penata_rias_id' => in_array($status, [S::Terverifikasi, S::PenataRiasDitugaskan, S::Selesai, S::Lunas], true)
                    ? PenataRias::inRandomOrder()->first()?->id : null,
                'tanggal_acara' => now()->addDays($offsetHari)->toDateString(),
                'jam_acara' => $jam,
                'durasi_menit' => $p->durasi_menit,
                'jumlah_orang' => 1,
                'lokasi' => $transport ? 'Gedung AAC Dayan Dawood, Banda Aceh' : 'Studio Nabila Make Up',
                'home_service' => (bool) $transport,
                'zona_transport' => $transport ? 'Banda Aceh' : null,
                'biaya_transport' => $biayaTransport,
                'total_layanan' => $totalLayanan,
                'total' => $totalLayanan + $biayaTransport,
                'dp_dibayar' => $dp ? round(($totalLayanan + $biayaTransport) * 0.3) : 0,
                'status' => $status,
                'catatan' => 'Data contoh untuk demonstrasi sistem.',
                'slot_dikunci_sampai' => $status === S::MenungguPembayaran ? now()->addMinutes(45) : null,
            ])->save();

            if (! $pemesanan->riwayat()->exists()) {
                $pemesanan->riwayat()->create([
                    'status_lama' => null,
                    'status_baru' => S::MenungguPembayaran->value,
                    'oleh' => 'klien',
                    'keterangan' => 'Pemesanan dibuat melalui website.',
                ]);
                $pemesanan->riwayat()->create([
                    'status_lama' => S::MenungguPembayaran->value,
                    'status_baru' => $status->value,
                    'oleh' => 'admin',
                    'keterangan' => 'Diperbarui oleh admin untuk data contoh.',
                ]);
            }

            if ($dp) {
                $pemesanan->pembayaran()->firstOrCreate(['jenis' => 'dp'], [
                    'jumlah' => $pemesanan->dp_dibayar,
                    'bukti' => null,
                    'status' => 'terverifikasi',
                    'diverifikasi_pada' => now()->subDays(1),
                ]);
            }
        }

        BlokirJadwal::firstOrCreate(
            ['tanggal' => now()->addDays(9)->toDateString()],
            ['alasan' => 'Acara keluarga — studio tutup']
        );

        $this->command?->info('Seeder Nabila Make Up selesai: akun admin nabila@nabilamakeup.id / admin12345');
    }
}
