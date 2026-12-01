@props(['paket'])
<a href="{{ route('katalog.detail', $paket) }}" class="group flex h-full flex-col overflow-hidden rounded-[22px] border border-black/5 bg-white p-2.5 shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_14px_30px_-18px_rgba(35,36,39,.25)] transition-all duration-500 hover:-translate-y-1 hover:shadow-[0_24px_44px_-18px_rgba(35,36,39,.3)]">
    <div class="relative aspect-[4/3] overflow-hidden rounded-[16px] bg-[#ECEDEE]">
        @if ($paket->gambar)<img src="{{ url_gambar($paket->gambar) }}" alt="{{ $paket->nama }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">@else<img src="{{ asset('img/paket/paket-pengantin.jpg') }}" alt="{{ $paket->nama }}" loading="lazy" class="h-full w-full object-cover">@endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-black/10"></div>
        <span class="absolute left-4 top-4 rounded-full border border-white/30 bg-black/30 px-3 py-1.5 text-[10px] font-medium uppercase tracking-widest text-white backdrop-blur">{{ $paket->kategori->nama ?? 'Layanan' }}</span>
        <span class="absolute bottom-4 right-4 grid h-10 w-10 translate-y-2 place-items-center rounded-full bg-white text-[#171719] opacity-0 shadow-lg transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">↗</span>
    </div>
    <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
        <div class="flex items-center justify-between gap-3"><p class="text-[10px] font-semibold uppercase tracking-widest text-[#7A263A]">Nabila Make Up</p><span class="rounded-full bg-[#F4F5F5] px-3 py-1 text-[10px] text-[#55575c]">{{ $paket->durasiLabel() }}</span></div>
        <h3 class="mt-2 text-base font-semibold tracking-tight text-[#232427]">{{ $paket->nama }}</h3>
        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#55575c]">{{ $paket->deskripsi }}</p>
        <div class="mt-auto flex items-end justify-between gap-3 border-t border-black/5 pt-5 mt-5"><div><p class="text-xs text-[#8a8c91]">Mulai dari</p><p class="mt-1 text-lg font-semibold text-[#2E3034]">{{ $paket->hargaRupiah() }}</p></div><span class="text-xs font-medium text-[#55575c] transition group-hover:text-[#7A263A]">Lihat detail ↗</span></div>
    </div>
</a>