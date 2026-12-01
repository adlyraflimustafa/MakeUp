<x-layout-user :title="'Portofolio — Nabila Make Up'">
<x-kepala-halaman label="Portofolio · Nabila Make Up" judul="Keindahan dalam setiap detail." sub="Kumpulan hasil riasan dan momen spesial yang dipercayakan kepada Nabila Make Up. Temukan inspirasi untuk tampilan Anda berikutnya." />
<section class="mx-auto max-w-[1440px] px-5 py-12 sm:px-10 lg:px-16 lg:py-16"><div class="flex flex-wrap items-end justify-between gap-5"><div><p class="text-sm font-semibold text-[#7A263A]">Karya pilihan</p><h2 class="mt-3 text-3xl font-semibold tracking-tight text-[#2E3034] sm:text-4xl">Cerita keindahan kami</h2></div><div class="flex flex-wrap gap-2"><button type="button" class="js-filter rounded-full bg-[#171719] px-4 py-2.5 text-sm font-medium text-white" data-kategori="">Semua karya</button>@foreach ($kategori as $kat)<button type="button" class="js-filter rounded-full border border-black/10 bg-white px-4 py-2.5 text-sm font-medium text-[#55575c] transition hover:border-[#7A263A]/40 hover:text-[#7A263A]" data-kategori="{{ $kat->id }}">{{ $kat->nama }}</button>@endforeach</div></div>
<div class="mt-10 grid grid-cols-2 items-start gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
    @foreach ($daftar as $item)
        <figure
            class="group relative isolate min-w-0 overflow-hidden rounded-[24px] bg-[#ECEDEE] shadow-[0_14px_30px_-18px_rgba(35,36,39,.25)]"
            data-kartu-kategori="{{ $item->kategori_id }}"
        >
            <img
                src="{{ url_gambar($item->gambar) }}"
                alt="{{ $item->judul }}"
                loading="lazy"
                class="block aspect-[4/5] h-auto w-full object-cover transition-transform duration-700 group-hover:scale-105"
            >
            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent px-4 pb-4 pt-20 sm:px-5 sm:pb-5">
                <p class="text-base font-semibold text-white sm:text-lg">{{ $item->judul }}</p>
                <p class="mt-1 text-[10px] font-medium uppercase tracking-widest text-white/70">
                    {{ $item->kategori->nama ?? '' }}@if ($item->penataRias) · {{ $item->penataRias->nama }} @endif
                </p>
            </figcaption>
        </figure>
    @endforeach
</div>
<div class="mt-14">{{ $daftar->links() }}</div>
<div class="mt-16 rounded-[24px] border border-black/5 bg-[#F4F5F5] p-7 sm:p-10"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-semibold text-[#7A263A]">Kenali para penata rias</p><h2 class="mt-3 text-3xl font-semibold text-[#2E3034]">Penata rias kami</h2></div><p class="max-w-sm text-sm leading-relaxed text-[#55575c]">Tim penata rias yang menghadirkan detail dan sentuhan personal pada setiap tampilan.</p></div><div class="mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">@foreach ($penata as $p)<div class="flex items-center gap-4 rounded-2xl border border-black/5 bg-white p-4 shadow-sm"><img src="{{ $p->foto ? url_gambar($p->foto) : asset('img/mua/penata-01.jpg') }}" alt="{{ $p->nama }}" class="h-20 w-20 shrink-0 rounded-2xl object-cover"><div><p class="text-lg font-semibold text-[#232427]">{{ $p->nama }}</p><p class="mt-1 text-xs font-medium text-[#7A263A]">{{ $p->spesialisasi }}</p></div></div>@endforeach</div></div>
</section>
</x-layout-user>
