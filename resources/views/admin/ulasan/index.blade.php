<x-layout-admin :title="'Ulasan Klien'">
<div class="flex flex-wrap items-center gap-3">
    @foreach (['menunggu' => 'Menunggu tinjauan', 'tampil' => 'Tampil di website', 'semua' => 'Semua'] as $nilai => $label)
        <a href="{{ route('admin.ulasan.index', ['tampil' => $nilai]) }}"
           class="rounded-full px-4 py-1.5 text-sm {{ $filter === $nilai ? 'bg-maroon-800 text-krem-50' : 'border border-krem-300 bg-white text-maroon-900' }}">
            {{ $label }}
        </a>
    @endforeach
    <span class="ml-auto text-sm text-maroon-950/60">Rata-rata ulasan tampil: <b class="text-maroon-900">{{ $rata ?: '-' }}</b> / 5</span>
</div>

<div class="mt-5 space-y-3">
    @forelse ($daftar as $u)
        <div class="rounded-2xl border border-krem-300 bg-white p-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-maroon-900">{{ $u->pemesanan->klien->nama ?? 'Klien' }}
                        <span class="text-gold-600">{{ str_repeat('★', $u->rating) }}</span></p>
                    <p class="text-xs text-maroon-950/50">{{ $u->pemesanan->paket->nama ?? '' }} · {{ $u->pemesanan?->tanggal_acara?->translatedFormat('d F Y') ?? '' }}</p>
                    <p class="mt-2 text-sm text-maroon-950/75">{{ $u->isi ?: 'Klien tidak menambahkan komentar.' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="badge {{ $u->tampil ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-amber-100 text-amber-800 ring-amber-200' }}">
                        {{ $u->tampil ? 'tampil' : 'menunggu' }}
                    </span>
                    <form method="POST" action="{{ route('admin.ulasan.moderasi', $u) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="tampil" value="{{ $u->tampil ? 0 : 1 }}">
                        <button class="rounded-full border border-krem-300 px-3 py-1 hover:bg-krem-100">
                            {{ $u->tampil ? 'Sembunyikan' : 'Tampilkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.ulasan.destroy', $u) }}" onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
                        @csrf @method('DELETE')
                        <button class="rounded-full border border-rose-200 px-3 py-1 text-rose-700 hover:bg-rose-50">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="rounded-2xl border border-krem-300 bg-white p-6 text-sm text-maroon-950/50">Belum ada ulasan pada kategori ini.</p>
    @endforelse
</div>
<div class="mt-5">{{ $daftar->links() }}</div>
</x-layout-admin>
