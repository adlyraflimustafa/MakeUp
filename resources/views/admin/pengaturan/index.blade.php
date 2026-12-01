<x-layout-admin :title="'Pengaturan Sistem'">
<div class="grid gap-5 xl:grid-cols-12">
    <form method="POST" action="{{ route('admin.pengaturan.simpan') }}" class="xl:col-span-8 space-y-5 rounded-2xl border border-krem-300 bg-white p-5">
        @csrf @method('PUT')
        <section class="space-y-4">
            <h2 class="font-display text-lg text-maroon-900">Pemesanan &amp; pembayaran</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="label-form" for="kuota_harian">Kuota layanan per hari</label>
                    <input type="number" name="kuota_harian" id="kuota_harian" class="input-form" min="1" max="20" value="{{ old('kuota_harian', $nilai['kuota_harian'] ?? 2) }}" required>
                </div>
                <div>
                    <label class="label-form" for="menit_kunci_slot">Kunci slot (menit)</label>
                    <input type="number" name="menit_kunci_slot" id="menit_kunci_slot" class="input-form" min="5" max="1440" value="{{ old('menit_kunci_slot', $nilai['menit_kunci_slot'] ?? 60) }}" required>
                </div>
                <div>
                    <label class="label-form" for="jam_buka">Jam buka</label>
                    <input type="time" name="jam_buka" id="jam_buka" class="input-form" value="{{ old('jam_buka', $nilai['jam_buka'] ?? '08:00') }}" required>
                </div>
                <div>
                    <label class="label-form" for="jam_tutup">Jam tutup</label>
                    <input type="time" name="jam_tutup" id="jam_tutup" class="input-form" value="{{ old('jam_tutup', $nilai['jam_tutup'] ?? '17:00') }}" required>
                </div>
                <div>
                    <label class="label-form" for="dp_persen">Persentase DP (%)</label>
                    <input type="number" name="dp_persen" id="dp_persen" class="input-form" min="10" max="100" value="{{ old('dp_persen', $nilai['dp_persen'] ?? 30) }}" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="label-form" for="rekening">Rekening pembayaran</label>
                    <input type="text" name="rekening" id="rekening" class="input-form" value="{{ old('rekening', $nilai['rekening'] ?? '') }}">
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="pesan_otomatis" value="1" class="h-4 w-4 accent-maroon-800" @checked(old('pesan_otomatis', $nilai['pesan_otomatis'] ?? 1) == 1)>
                Kirim notifikasi WhatsApp otomatis
            </label>
        </section>


        <button class="tombol-utama !py-2.5 !text-xs">Simpan pengaturan</button>
    </form>

    <div class="xl:col-span-4 space-y-5">
        <div class="rounded-2xl border border-krem-300 bg-white p-5">
            <h2 class="font-display text-lg text-maroon-900">Integrasi WhatsApp</h2>
            <p class="mt-2 text-sm">
                Status:
                <span class="badge {{ $waAktif ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-amber-100 text-amber-800 ring-amber-200' }}">
                    {{ $waAktif ? 'Cloud API aktif' : 'Belum terhubung' }}
                </span>
            </p>
            <p class="mt-2 text-xs leading-relaxed text-maroon-950/60">
                Nomor layanan: <b>+{{ $nomorWa }}</b>. Untuk pengiriman otomatis, isi
                <code>WHATSAPP_PHONE_NUMBER_ID</code> dan <code>WHATSAPP_TOKEN</code>
                pada berkas <code>.env</code>, lalu jalankan <code>php artisan config:clear</code>.
            </p>
            <p class="mt-2 text-xs text-maroon-950/50">URL webhook: <code>{{ url('/webhook/whatsapp') }}</code></p>
        </div>

        <div class="rounded-2xl border border-krem-300 bg-white p-5 text-xs text-maroon-950/65">
            <h2 class="font-display text-sm text-maroon-900">Tentang sistem</h2>
            <p class="mt-2">Sistem informasi pemesanan &amp; portofolio Nabila Make Up. Klien memesan tanpa akun; admin mengelola jadwal, pembayaran, penugasan, dan portofolio melalui panel ini.</p>
        </div>
    </div>
</div>
</x-layout-admin>
