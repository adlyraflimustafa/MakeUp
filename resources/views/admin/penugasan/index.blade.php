<x-layout-admin :title="'Penugasan Penata Rias'">
<div class="grid gap-4 sm:grid-cols-3">
    @foreach ($penata as $m)
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <p class="font-medium text-maroon-900">{{ $m->nama }}</p>
            <p class="text-xs text-maroon-950/55">{{ $m->spesialisasi }}</p>
            <p class="mt-2 text-xs"><span class="badge bg-maroon-50 text-maroon-800 ring-maroon-200">{{ $m->pemesanan_count }} acara aktif</span></p>
        </div>
    @endforeach
</div>

<form method="GET" class="mt-5 flex items-end gap-2">
    <div>
        <label class="label-form text-xs" for="tanggal">Saring tanggal</label>
        <input type="date" name="tanggal" id="tanggal" class="input-form !py-2" value="{{ $tanggal }}">
    </div>
    <button class="tombol-garis !py-2 !text-xs">Saring</button>
</form>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Belum ditugaskan</h2>
        <p class="text-xs text-maroon-950/50">Sudah diverifikasi tetapi belum ada penata rias.</p>
        <ul class="mt-4 space-y-3">
            @forelse ($belumDitugaskan as $p)
                <li class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-medium">{{ $p->klien->nama }} · {{ $p->kode_booking }}</p>
                            <p class="text-xs text-maroon-950/60">{{ $p->tanggal_acara->format('d/m/Y') }} {{ substr($p->jam_acara, 0, 5) }} · {{ $p->paket->nama }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.penugasan.tugaskan', $p) }}" class="flex items-center gap-2">
                            @csrf
                            <select name="penata_rias_id" class="input-form !w-36 !py-1.5 !text-xs" required>
                                <option value="">Pilih penata</option>
                                @foreach ($penata as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                @endforeach
                            </select>
                            <button class="rounded-lg bg-maroon-800 px-3 py-1.5 text-xs text-krem-50">Tugaskan</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="text-sm text-maroon-950/50">Semua pemesanan terverifikasi sudah ditugaskan.</li>
            @endforelse
        </ul>
    </div>

    <div class="rounded-2xl border border-krem-300 bg-white p-5">
        <h2 class="font-display text-lg text-maroon-900">Sudah ditugaskan</h2>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($sudahDitugaskan as $p)
                <li class="flex items-center justify-between gap-2 rounded-lg bg-krem-100 px-3 py-2">
                    <span>
                        <b>{{ $p->klien->nama }}</b>
                        <span class="block text-xs text-maroon-950/55">{{ $p->tanggal_acara->format('d/m/Y') }} · {{ $p->paket->nama }}</span>
                    </span>
                    <form method="POST" action="{{ route('admin.penugasan.tugaskan', $p) }}" class="flex items-center gap-1">
                        @csrf
                        <select name="penata_rias_id" class="input-form !w-32 !py-1 !text-xs">
                            @foreach ($penata as $m)
                                <option value="{{ $m->id }}" @selected($p->penata_rias_id === $m->id)>{{ $m->nama }}</option>
                            @endforeach
                        </select>
                        <button class="text-xs text-maroon-800 hover:underline">Ubah</button>
                    </form>
                </li>
            @empty
                <li class="text-maroon-950/50">Belum ada penugasan.</li>
            @endforelse
        </ul>
    </div>
</div>
</x-layout-admin>
