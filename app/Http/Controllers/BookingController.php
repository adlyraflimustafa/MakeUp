<?php

namespace App\Http\Controllers;

use App\Enums\StatusPemesanan;
use App\Models\Klien;
use App\Models\LayananTambahan;
use App\Models\PaketLayanan;
use App\Models\Pemesanan;
use App\Models\PenataRias;
use App\Services\KalenderService;
use App\Services\KodeBookingService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Pemesanan mandiri tanpa akun: pilih paket & jadwal -> kunci slot ->
 * isi data -> terima kode booking + tautan WhatsApp.
 */
class BookingController extends Controller
{
    public function __construct(
        protected KalenderService $kalender,
        protected KodeBookingService $kode,
        protected WhatsAppService $wa,
    ) {}

    public function form(Request $request)
    {
        $paketId = $request->integer('paket');
        $paket = $paketId ? PaketLayanan::with('kategori')->where('aktif', true)->find($paketId) : null;
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->input('tanggal')) : now()->addDays(3);
        // Tanggal lampau/terlalu jauh dikoreksi agar form tidak terbuka pada tanggal basi
        if ($tanggal->lt(today()) || $tanggal->gt(today()->addYear())) {
            $tanggal = today()->addDay();
        }

        return view('user.booking.form', [
            'paket' => $paket,
            'semuaPaket' => PaketLayanan::with('kategori')->where('aktif', true)->orderBy('urutan')->get(),
            'tanggal' => $tanggal,
            'sisaKuota' => $this->kalender->sisaKuota($tanggal),
            'kalender' => $this->kalender->ringkasanBulan($tanggal->year, $tanggal->month),
            'layananTambahan' => LayananTambahan::where('aktif', true)->get(),
            'penata' => PenataRias::where('aktif', true)->get(),
            'zona' => $this->kalender->zonaTransport(),
            'persenDp' => $this->kalender->dpPersen(),
            'menitKunci' => $this->kalender->menitKunciSlot(),
        ]);
    }

    /** Daftar jam yang tersedia (dipanggil lewat AJAX saat klien memilih tanggal). */
    public function jam(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'paket' => ['required', 'exists:paket_layanan,id'],
            'penata_rias_id' => ['nullable', 'integer', 'exists:penata_rias,id'],
        ]);

        $paket = PaketLayanan::where('aktif', true)->findOrFail($request->integer('paket'));
        $tanggal = Carbon::parse($request->input('tanggal'));
        $penataRiasId = $request->filled('penata_rias_id') ? $request->integer('penata_rias_id') : null;
        if ($penataRiasId && ! PenataRias::where('aktif', true)->whereKey($penataRiasId)->exists()) {
            return response()->json(['message' => 'Penata rias tidak tersedia.'], 422);
        }
        $jam = $this->kalender->jamTersedia(
            $tanggal,
            $this->kalender->durasiPaket($paket),
            null,
            (int) $paket->kapasitas_per_slot,
            $penataRiasId
        );

        return response()->json([
            'sisa_kuota' => $this->kalender->sisaKuota($tanggal),
            'jam' => $jam,
            'saran_tanggal' => collect($this->kalender->saranTanggal(5))
                ->map(fn ($t) => ['tanggal' => $t->toDateString(), 'label' => $t->translatedFormat('d F Y')]),
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'paket_id' => ['required', 'exists:paket_layanan,id'],
            'tanggal_acara' => ['required', 'date', 'after_or_equal:today'],
            'jam_acara' => ['required', 'date_format:H:i'],
            'penata_rias_id' => ['nullable', 'exists:penata_rias,id'],
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'min:9', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'jumlah_orang' => ['required', 'integer', 'min:1', 'max:10'],
            'home_service' => ['nullable', 'boolean'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'lokasi_nama_jalan' => ['nullable', 'string', 'max:160'],
            'lokasi_nama_area' => ['nullable', 'string', 'max:160'],
            'lokasi_nama_area_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'lokasi_nama_area_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lokasi_nama_desa' => ['nullable', 'string', 'max:160'],
            'lokasi_nama_desa_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'lokasi_nama_desa_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lokasi_nama_kecamatan' => ['nullable', 'string', 'max:160'],
            'lokasi_nama_kabupaten' => ['nullable', 'string', 'max:160'],
            'lokasi_latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lokasi_longitude'],
            'lokasi_longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lokasi_latitude'],
            'lokasi_akurasi' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'zona_transport' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
            'layanan' => ['nullable', 'array'],
            'layanan.*' => ['integer', 'distinct', 'exists:layanan_tambahan,id'],
        ]);

        $paket = PaketLayanan::where('aktif', true)->findOrFail($data['paket_id']);
        if (! empty($data['penata_rias_id']) && ! PenataRias::where('aktif', true)->whereKey($data['penata_rias_id'])->exists()) {
            return back()->withInput()->withErrors(['penata_rias_id' => 'Penata rias yang dipilih sudah tidak tersedia.']);
        }
        $tanggal = Carbon::parse($data['tanggal_acara']);
        $homeService = (bool) ($data['home_service'] ?? false);

        if ($homeService && ! $paket->home_service) {
            return back()->withInput()->withErrors(['home_service' => 'Paket ini hanya tersedia di studio.']);
        }

        if ($homeService && blank($data['lokasi'] ?? null)) {
            return back()->withInput()->withErrors(['lokasi' => 'Alamat lokasi wajib diisi untuk layanan home service.']);
        }

        $zonaPilihan = $data['zona_transport'] ?? 'Banda Aceh';
        if ($homeService && ! array_key_exists($zonaPilihan, $this->kalender->zonaTransport())) {
            return back()->withInput()->withErrors(['zona_transport' => 'Zona transportasi tidak valid.']);
        }

        $idLayanan = $data['layanan'] ?? [];
        $layananAktif = LayananTambahan::where('aktif', true)->whereIn('id', $idLayanan)->count();
        if ($layananAktif !== count(array_unique($idLayanan))) {
            return back()->withInput()->withErrors(['layanan' => 'Salah satu layanan tambahan sudah tidak tersedia. Muat ulang halaman dan pilih kembali.']);
        }

        // Slot diperiksa ulang di dalam transaksi sebelum data pemesanan disimpan.
        $pemesanan = DB::transaction(function () use ($data, $paket, $tanggal, $homeService, $zonaPilihan) {
            $jamTersedia = $this->kalender->jamTersedia(
                $tanggal,
                $this->kalender->durasiPaket($paket),
                null,
                (int) $paket->kapasitas_per_slot,
                isset($data['penata_rias_id']) ? (int) $data['penata_rias_id'] : null
            );

            if (! in_array($data['jam_acara'], $jamTersedia, true)) {
                throw ValidationException::withMessages([
                    'jam_acara' => 'Maaf, slot pada jam tersebut baru saja terisi. Silakan pilih jam lain.',
                ]);
            }

            $nomor = KodeBookingService::normalisasiNomor($data['no_hp']);

            $klien = Klien::firstOrCreate(
                ['no_hp' => $nomor],
                ['nama' => $data['nama'], 'email' => $data['email'] ?? null]
            );
            $klien->update([
                'nama' => $data['nama'],
                'email' => $data['email'] ?? null,
                'catatan_khusus' => $data['catatan_khusus'] ?? null,
            ]);

            $zona = $homeService ? $zonaPilihan : null;
            $biayaTransport = $homeService ? ($this->kalender->zonaTransport()[$zona] ?? 0) : 0;

            $p = Pemesanan::create([
                'kode_booking' => $this->kode->buat(),
                'token_akses' => $this->kode->token(),
                'klien_id' => $klien->id,
                'paket_id' => $paket->id,
                'penata_rias_id' => $data['penata_rias_id'] ?? null,
                'tanggal_acara' => $tanggal->toDateString(),
                'jam_acara' => $data['jam_acara'],
                'durasi_menit' => $paket->durasi_menit,
                'jumlah_orang' => $data['jumlah_orang'],
                'lokasi' => $homeService ? ($data['lokasi'] ?? null) : 'Studio Nabila Make Up',
                'lokasi_nama_jalan' => $homeService ? ($data['lokasi_nama_jalan'] ?? null) : null,
                'lokasi_nama_area' => $homeService ? ($data['lokasi_nama_area'] ?? null) : null,
                'lokasi_nama_area_latitude' => $homeService ? ($data['lokasi_nama_area_latitude'] ?? null) : null,
                'lokasi_nama_area_longitude' => $homeService ? ($data['lokasi_nama_area_longitude'] ?? null) : null,
                'lokasi_nama_desa' => $homeService ? ($data['lokasi_nama_desa'] ?? null) : null,
                'lokasi_nama_desa_latitude' => $homeService ? ($data['lokasi_nama_desa_latitude'] ?? null) : null,
                'lokasi_nama_desa_longitude' => $homeService ? ($data['lokasi_nama_desa_longitude'] ?? null) : null,
                'lokasi_nama_kecamatan' => $homeService ? ($data['lokasi_nama_kecamatan'] ?? null) : null,
                'lokasi_nama_kabupaten' => $homeService ? ($data['lokasi_nama_kabupaten'] ?? null) : null,
                'lokasi_latitude' => $homeService ? ($data['lokasi_latitude'] ?? null) : null,
                'lokasi_longitude' => $homeService ? ($data['lokasi_longitude'] ?? null) : null,
                'lokasi_akurasi' => $homeService ? ($data['lokasi_akurasi'] ?? null) : null,
                'lokasi_diambil_pada' => $homeService && isset($data['lokasi_latitude'], $data['lokasi_longitude']) ? now() : null,
                'home_service' => $homeService,
                'zona_transport' => $zona,
                'biaya_transport' => $biayaTransport,
                'total_layanan' => $paket->harga,
                'total' => (float) $paket->harga + $biayaTransport,
                'status' => StatusPemesanan::MenungguPembayaran,
                'catatan' => $data['catatan'] ?? null,
                'slot_dikunci_sampai' => now()->addMinutes($this->kalender->menitKunciSlot()),
            ]);

            $totalLayanan = (float) $paket->harga;
            foreach (LayananTambahan::where('aktif', true)->whereIn('id', $data['layanan'] ?? [])->get() as $lt) {
                $jumlah = $lt->per_orang ? (int) $data['jumlah_orang'] : 1;
                $subtotal = (float) $lt->harga * $jumlah;
                $p->layananTambahan()->create([
                    'layanan_tambahan_id' => $lt->id,
                    'jumlah' => $jumlah,
                    'harga' => $subtotal,
                ]);
                $totalLayanan += $subtotal;
            }

            $p->update([
                'total_layanan' => $totalLayanan,
                'total' => $totalLayanan + $biayaTransport,
            ]);

            $p->riwayat()->create([
                'status_lama' => null,
                'status_baru' => StatusPemesanan::MenungguPembayaran->value,
                'oleh' => 'klien',
                'keterangan' => 'Pemesanan dibuat dan slot dikunci sementara.',
            ]);

            return $p;
        });

        // Notifikasi: klien + admin
        $this->wa->kirim($pemesanan->klien->no_hp, $this->wa->pesanPemesananDibuat($pemesanan), $pemesanan);

        $request->session()->put('akses_status.'.$pemesanan->kode_booking, true);

        return redirect()->route('booking.selesai', $pemesanan->kode_booking);
    }

    public function selesai(string $kode)
    {
        $kode = KodeBookingService::dinormalisasi($kode);
        abort_unless(session('akses_status.'.$kode) === true, 403, 'Halaman konfirmasi hanya dapat dibuka dari sesi pemesanan Anda.');

        $pemesanan = Pemesanan::with(['paket', 'klien', 'penataRias'])
            ->where('kode_booking', KodeBookingService::dinormalisasi($kode))
            ->firstOrFail();

        $pesanAdmin = implode("\n", [
            'Halo Nabila Make Up, pemesanan baru:',
            'Kode: '.$pemesanan->kode_booking,
            'Nama: '.$pemesanan->klien->nama.' ('.$pemesanan->klien->no_hp.')',
            'Paket: '.$pemesanan->paket->nama,
            'Tanggal: '.$pemesanan->tanggal_acara->translatedFormat('d F Y').' '.substr($pemesanan->jam_acara, 0, 5),
            'Total: Rp '.number_format((float) $pemesanan->total, 0, ',', '.'),
        ]);

        return view('user.booking.selesai', [
            'pemesanan' => $pemesanan,
            'tautanAdmin' => $this->wa->tautan(config('services.nabila.nomor_wa'), $pesanAdmin),
            'modeApi' => $this->wa->terkonfigurasi(),
        ]);
    }
}
