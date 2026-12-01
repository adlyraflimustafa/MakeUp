<x-layout-user :title="'Nabila Make Up — Studio Rias Pengantin dan Kecantikan Banda Aceh'" :description="'Temukan layanan tata rias, portofolio, paket riasan, dan jadwal reservasi Nabila Make Up Banda Aceh.'">
@push('skrip')
    @vite(['resources/js/home-motion.ts'])
@endpush
<x-navbar-user />

<div data-gsap-home>
<div class="mx-auto max-w-[1440px] px-2 sm:px-4">
    {{-- HERO: mengikuti komposisi dan visual referensi --}}
    <section data-gsap-hero class="home-hero relative mt-5 flex min-h-[440px] flex-col overflow-hidden rounded-[28px] bg-[#F4F5F5] shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_20px_60px_-30px_rgba(35,36,39,.25)] sm:mt-6 sm:rounded-[40px]">
        <div data-gsap-orb class="pointer-events-none absolute -right-40 top-0 h-[720px] w-[720px] rounded-full opacity-70 blur-3xl" style="background:radial-gradient(circle at 55% 45%,rgba(122,38,58,.55),rgba(240,120,70,.28) 40%,rgba(244,245,245,0) 70%)"></div>
        <div data-gsap-orb class="pointer-events-none absolute -left-52 top-24 h-[640px] w-[640px] rounded-full opacity-60 blur-3xl" style="background:radial-gradient(circle,rgba(46,48,52,.35),rgba(120,124,130,.15) 45%,rgba(244,245,245,0) 72%)"></div>
        <div data-gsap-orb class="pointer-events-none absolute right-1/4 -bottom-40 h-[420px] w-[560px] rounded-full opacity-40 blur-3xl" style="background:radial-gradient(circle,rgba(122,38,58,.25),rgba(244,245,245,0) 70%)"></div>
        <div class="relative z-10 mx-auto flex w-full max-w-5xl flex-1 flex-col items-center justify-center px-6 pb-10 pt-10 text-center sm:pt-12 lg:pb-12">
            <div data-rise data-gsap-badge class="inline-flex items-center gap-2 rounded-full border border-white/80 bg-white/80 px-4 py-2 text-sm font-medium text-[#7A263A] shadow-[0_6px_16px_-8px_rgba(35,36,39,.25)] backdrop-blur">
                <i data-lucide="sparkles" class="h-4 w-4"></i>
                Studio Rias Pengantin dan Kecantikan · Banda Aceh
            </div>
            <div class="relative mt-7">
                <h1 data-rise data-gsap-title class="text-3xl font-semibold leading-[1.08] tracking-[-.04em] text-[#2E3034] sm:text-5xl lg:text-6xl">
                    <span class="home-title-line block overflow-hidden pb-1"><span class="home-title-inner block">Pesona Anda,</span></span>
                    <span class="home-title-line block overflow-hidden pb-1"><span class="home-title-inner font-serif-accent block text-[#7A263A]">sentuhan khas kami.</span></span>
                </h1>
                <div data-rise data-gsap-float class="absolute -right-10 -top-12 hidden h-16 w-16 rotate-6 items-center justify-center rounded-2xl border border-black/5 bg-white shadow-[0_18px_35px_-14px_rgba(35,36,39,.35)] md:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#7A263A] text-white"><i data-lucide="heart" class="h-5 w-5"></i></span>
                </div>
                <div data-rise data-gsap-float class="absolute -right-28 top-20 hidden h-16 w-16 -rotate-6 items-center justify-center rounded-2xl border border-black/5 bg-white shadow-[0_18px_35px_-14px_rgba(35,36,39,.35)] lg:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2E3034] text-white"><i data-lucide="flower-2" class="h-5 w-5"></i></span>
                </div>
                <div data-rise data-gsap-float class="absolute -bottom-16 -right-28 hidden h-16 w-16 rotate-3 items-center justify-center rounded-2xl border border-black/5 bg-white shadow-[0_18px_35px_-14px_rgba(35,36,39,.35)] md:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-black/10 bg-[#F7F7F5] text-[#7A263A]"><i data-lucide="sparkles" class="h-5 w-5"></i></span>
                </div>
            </div>
            <p data-rise class="mt-4 max-w-xl text-sm leading-relaxed text-[#55575c]">
                Setiap momen punya cerita. Kami hadirkan riasan yang mempertegas pesona alami Anda, dengan sentuhan personal, detail yang teliti, dan hasil yang terasa istimewa.
            </p>
            <div data-rise class="mt-6 flex flex-col items-center gap-2 sm:flex-row">
                <a data-gsap-hover href="{{ route('katalog') }}" class="group inline-flex items-center gap-2 rounded-full bg-[#171719] px-6 py-3 text-sm font-medium text-white shadow-[inset_0_1px_rgba(255,255,255,.25),0_14px_28px_-12px_rgba(23,23,25,.75)] transition hover:-translate-y-0.5">
                    Jelajahi layanan <i data-lucide="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5"></i>
                </a>
                <a data-gsap-hover href="{{ route('booking.form') }}" class="inline-flex items-center gap-2 rounded-full border border-black/10 bg-white/90 px-6 py-3 text-sm font-medium text-[#2E3034] shadow-[inset_0_1px_rgba(255,255,255,.9),0_10px_22px_-12px_rgba(35,36,39,.3)] transition hover:-translate-y-0.5">Buat reservasi</a>
            </div>
            <div data-rise class="mt-12">
                <p class="text-xs font-medium uppercase tracking-widest text-[#8a8c91]">Momen istimewa dengan sentuhan personal</p>
                <div class="mt-5 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-[#55575c]">
                    <span class="text-base font-semibold opacity-60">Pengantin</span>
                    <span class="text-base font-semibold opacity-60">Wisuda</span>
                    <span class="text-base font-semibold opacity-60">Pesta</span>
                    <span class="text-base font-semibold opacity-60">Layanan di lokasi</span>
                </div>
            </div>
        </div>
        <div data-rise data-gsap-float class="absolute bottom-6 right-6 z-20 hidden items-center gap-3 rounded-2xl border border-white/70 bg-white/85 p-2.5 pr-4 shadow-[0_14px_30px_-14px_rgba(35,36,39,.35)] backdrop-blur lg:flex">
            <span class="flex h-10 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-[#2E3034] to-[#55575c] text-white"><i data-lucide="calendar-check" class="h-4 w-4"></i></span>
            <div class="text-left"><p class="text-sm font-semibold leading-tight">Jadwal reservasi</p><p class="text-xs text-[#8a8c91]">{{ $sisaKuotaHariIni }} slot tersedia hari ini</p></div>
        </div>
    </section>
</div>

{{-- SERVICES --}}
<section id="services" class="home-section mx-auto max-w-[1440px] px-5 py-14 sm:px-10 lg:px-16 lg:py-18">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold text-[#7A263A]">Layanan</p>
        <h2 data-gsap-heading class="mt-3 text-3xl font-semibold leading-tight text-[#2E3034] sm:text-4xl">Tampil menawan di setiap kesempatan.</h2>
        <p class="mt-4 text-lg leading-relaxed text-[#55575c]">Temukan pilihan layanan tata rias untuk menemani setiap momen penting Anda.</p>
    </div>
    <div data-gsap-grid class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($kategori as $i => $kat)
            <a data-reveal data-gsap-card href="{{ route('katalog', ['kategori' => $kat->id]) }}" class="group rounded-2xl border border-black/5 bg-white p-4 shadow-[inset_0_1px_rgba(255,255,255,.9),0_14px_30px_-18px_rgba(35,36,39,.25)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_44px_-18px_rgba(35,36,39,.3)]">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-black/5 bg-[#F4F5F5] text-[#7A263A]"><i data-lucide="{{ ['sparkles','flower-2','heart','camera','gem','brush'][($i % 6)] }}" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-base font-semibold text-[#232427]">{{ $kat->nama }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-[#55575c]">{{ $kat->deskripsi ?: 'Pilihan riasan dengan sentuhan personal untuk momen spesial Anda.' }}</p>
                <p class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-[#F4F5F5] px-3 py-1.5 text-xs font-medium text-[#55575c]">Lihat layanan <span>↗</span></p>
            </a>
        @endforeach
    </div>
</section>

{{-- CINEMATIC SCROLL VIDEO SHOWCASE --}}
<section
    id="video-showcase"
    data-video-pin
    class="video-pin-section relative isolate mx-2 mb-16 min-h-[220vh] rounded-[28px] border border-white/[.06] bg-[#101012] text-white shadow-[0_30px_90px_-50px_rgba(0,0,0,.8)] sm:mx-4 sm:mb-20 sm:rounded-[36px] lg:mb-24 lg:min-h-[280vh]"
>
    {{-- Atmospheric background --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit]">
        <div class="absolute -left-[18%] top-[4%] h-[34rem] w-[34rem] rounded-full bg-[#7A263A]/20 blur-[130px]"></div>
        <div class="absolute -right-[16%] top-[34%] h-[38rem] w-[38rem] rounded-full bg-[#D9AAB5]/10 blur-[150px]"></div>
        <div class="absolute inset-0 opacity-[.045]" style="background-image:linear-gradient(rgba(255,255,255,.2) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.2) 1px,transparent 1px);background-size:76px 76px;"></div>
        <div class="absolute -bottom-[.14em] left-1/2 -translate-x-1/2 select-none whitespace-nowrap text-[24vw] font-semibold leading-none tracking-[-.11em] text-white/[.025]">NABILA</div>
    </div>

    <div data-video-stage class="relative z-10 flex h-screen w-full items-center justify-center px-0">
        {{-- Editorial heading --}}
        <div data-video-intro class="absolute inset-x-5 top-[7vh] z-20 mx-auto flex max-w-[1280px] flex-col gap-4 sm:inset-x-10 sm:top-[8vh] md:flex-row md:items-end md:justify-between lg:inset-x-16">
            <div class="max-w-3xl text-left">
                <p class="inline-flex items-center gap-3 text-[9px] font-semibold uppercase tracking-[.32em] text-[#D9AAB5] sm:text-[10px]">
                    <span class="h-px w-8 bg-[#D9AAB5]"></span>
                    Nabila Make Up · Beauty Film 001
                </p>
                <h2 class="mt-4 max-w-3xl text-[2.45rem] font-semibold leading-[.98] tracking-[-.065em] text-white sm:text-5xl lg:text-[4.5rem]">
                    Keindahan, <span class="font-serif-accent font-normal text-[#D9AAB5]">dalam setiap detail.</span>
                </h2>
            </div>
            <p class="max-w-sm pb-1 text-xs leading-[1.8] text-white/50 sm:text-sm md:max-w-[310px]">
                Di balik setiap tampilan istimewa, ada proses, ketelitian, dan sentuhan personal yang menjadikannya tak terlupakan.
            </p>
        </div>

        {{-- Main video frame --}}
        <div
            data-video-card
            class="group relative mt-[17vh] h-[46vh] w-[92vw] max-w-[1120px] overflow-hidden rounded-[24px] border border-white/15 bg-[#242326] shadow-[0_40px_120px_-35px_rgba(0,0,0,.85)] sm:mt-[16vh] sm:h-[52vh] sm:w-[84vw] sm:rounded-[32px] lg:w-[78vw]"
        >
            <video
                data-scroll-video
                src="{{ asset('videos/beauty-showreel.mp4') }}"
                poster="{{ asset('img/brand/hero-01.jpg') }}"
                class="h-full w-full object-cover"
                muted
                loop
                playsinline
                preload="metadata"
                disablepictureinpicture
            ></video>

            <div data-video-overlay class="pointer-events-none absolute inset-0 flex flex-col justify-between bg-[linear-gradient(180deg,rgba(8,8,10,.48)_0%,transparent_30%,rgba(8,8,10,.08)_48%,rgba(8,8,10,.82)_100%)] p-4 sm:p-7 lg:p-10">
                <div class="flex items-start justify-between gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/25 px-3 py-2 text-[8px] font-semibold uppercase tracking-[.2em] text-white/85 backdrop-blur-md sm:text-[9px]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#D9AAB5]"></span>
                        Nabila Make Up Studio
                    </span>
                    <span class="rounded-full border border-white/15 bg-black/20 px-3 py-2 text-[8px] font-medium uppercase tracking-[.2em] text-white/65 backdrop-blur-md sm:text-[9px]">
                        Banda Aceh · Indonesia
                    </span>
                </div>

                <div class="flex items-end justify-between gap-5">
                    <div class="max-w-2xl">
                        <p class="text-[9px] font-semibold uppercase tracking-[.3em] text-[#E7C3CB] sm:text-[10px]">
                            Behind the beauty
                        </p>
                        <h3 class="mt-3 text-[1.75rem] font-semibold leading-[1.02] tracking-[-.05em] text-white sm:text-4xl lg:text-5xl">
                            Bukan sekadar riasan.<br class="hidden sm:block"> Sebuah karya.
                        </h3>
                        <p class="mt-3 max-w-md text-[10px] leading-relaxed text-white/65 sm:text-xs">
                            Detail kecil yang menghadirkan rasa percaya diri di momen terbesar.
                        </p>
                    </div>
                    <span class="mb-1 hidden h-12 w-12 shrink-0 items-center justify-center rounded-full border border-white/30 text-lg text-white/80 md:flex">↗</span>
                </div>
            </div>
        </div>

        {{-- Scroll cue --}}
        <div data-video-scroll-hint class="absolute bottom-7 left-1/2 z-20 flex -translate-x-1/2 items-center gap-3 whitespace-nowrap text-[8px] font-semibold uppercase tracking-[.28em] text-white/45 sm:bottom-8 sm:text-[9px]">
            <span class="h-px w-7 bg-white/35"></span>
            Gulir untuk melihat
            <span class="flex h-7 w-7 items-center justify-center rounded-full border border-white/20 text-xs text-white/70">↓</span>
            <span class="h-px w-7 bg-white/35"></span>
        </div>

        <div aria-hidden="true" class="absolute bottom-[4.8rem] right-7 hidden items-center gap-3 text-[8px] font-medium uppercase tracking-[.24em] text-white/30 lg:flex">
            <span>Est. with care</span>
            <span class="h-px w-10 bg-white/20"></span>
            <span>01 / 01</span>
        </div>
    </div>

    {{-- Film credits and section signature --}}
    <div class="absolute inset-x-0 bottom-0 z-0 mx-auto flex max-w-[1440px] flex-col gap-3 border-t border-white/[.08] px-5 py-5 text-[9px] text-white/35 sm:flex-row sm:items-center sm:justify-between sm:px-10 sm:py-6 lg:px-16">
        <span class="font-semibold uppercase tracking-[.22em] text-white/50">Nabila Make Up Studio <span class="mx-2 text-[#D9AAB5]">/</span> Banda Aceh</span>
        <span class="uppercase tracking-[.16em]">A closer look at every detail</span>
        <span>Film by <a href="https://www.pexels.com/video/a-person-applying-makeup-on-a-woman-7509472/" target="_blank" rel="noopener noreferrer" class="text-white/60 underline decoration-white/20 underline-offset-4 transition hover:text-white">Pexels · Antoni Shkraba</a></span>
    </div>
</section>

{{-- PORTFOLIO: HORIZONTAL SCROLL CARD THROW --}}
<section id="work" data-portfolio-rail-section class="home-section relative overflow-hidden bg-transparent text-[#171719]">
    <div class="relative z-10 flex min-h-[100vh] flex-col justify-center py-10 sm:py-14">
        <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-10 lg:px-16">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div><p class="text-sm font-semibold uppercase tracking-[.24em] text-[#7A263A]">Portofolio / Selected work</p><h2 data-gsap-heading class="mt-3 text-3xl font-semibold leading-tight text-[#242326] sm:text-4xl lg:text-5xl">Momen indah bersama kami.</h2></div>
                <a href="{{ route('portofolio') }}" class="inline-flex items-center gap-2 rounded-full border border-black/15 px-5 py-2.5 text-sm font-medium text-[#242326] transition hover:bg-black/5">Lihat semua <span>↗</span></a>
            </div>
        </div>
        <div data-portfolio-rail-viewport class="mt-8 w-full overflow-hidden sm:mt-12">
            <div data-portfolio-rail class="flex w-max items-stretch gap-0 px-5 perspective-[1600px] sm:px-10 lg:px-16">
                @foreach ($portofolio->take(8) as $item)
                    <a data-portfolio-card href="{{ route('portofolio', ['kategori' => $item->kategori_id]) }}" class="portfolio-overlap-card group relative block h-[54vh] w-[82vw] max-w-[560px] shrink-0 overflow-hidden rounded-[24px] border border-white/20 bg-[#2E3034] shadow-[0_35px_90px_-28px_rgba(0,0,0,.8)] ring-1 ring-inset ring-white/10 sm:h-[62vh] sm:w-[48vw] sm:rounded-[30px]">
                        <img src="{{ url_gambar($item->gambar) }}" alt="{{ $item->judul }}" loading="lazy" class="absolute inset-0 h-full w-full scale-[1.06] object-cover transition-transform duration-1000 ease-out group-hover:scale-[1.12]">
                        <div class="absolute inset-0 bg-[linear-gradient(115deg,rgba(0,0,0,.28),transparent_45%),linear-gradient(to_top,rgba(0,0,0,.92),rgba(0,0,0,.12)_58%,rgba(0,0,0,.28))]"></div>
                        <div class="pointer-events-none absolute inset-[12px] rounded-[18px] border border-white/20 sm:inset-[15px] sm:rounded-[22px]"></div>
                        <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-white/15 blur-3xl opacity-0 transition-opacity duration-700 group-hover:opacity-100"></div>
                        <div class="absolute inset-x-0 top-0 flex items-start justify-between p-5 sm:p-7"><span class="rounded-full border border-white/35 bg-black/25 px-3 py-1.5 text-[10px] font-medium uppercase tracking-[.18em] text-white backdrop-blur-md">{{ $item->kategori->nama ?? 'Tata rias' }}</span><span class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-white/10 backdrop-blur"><i data-lucide="arrow-up-right" class="h-4 w-4"></i></span></div>
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 text-white"><span class="mb-3 block text-[10px] uppercase tracking-[.24em] text-white/75">Nabila Make Up · Banda Aceh</span><h3 class="text-2xl font-semibold tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,.65)] sm:text-3xl">{{ $item->judul }}</h3><div class="mt-5 h-px w-full bg-white/35"></div><div class="mt-3 flex items-center justify-between text-xs text-white/80"><span>Selected bridal look</span><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($loop->count, 2, '0', STR_PAD_LEFT) }}</span></div></div>
                    </a>
                    @if (\Illuminate\Support\Str::contains(strtolower($item->judul), 'wisuda'))
                        @break
                    @endif
                @endforeach
            </div>
        </div>
        <div class="mx-auto mt-5 flex w-full max-w-[1440px] items-center justify-between px-5 text-[10px] uppercase tracking-[.2em] text-black/40 sm:px-10 lg:px-16"><span>Scroll untuk melihat koleksi</span><span class="hidden sm:inline">Drag the story from right to left</span></div>
    </div>
</section>

{{-- PACKAGES --}}
<section id="packages" class="home-section mx-auto max-w-[1440px] px-5 py-14 sm:px-10 lg:px-16 lg:py-18">
    <div class="mx-auto max-w-2xl text-center">
        <p class="text-sm font-semibold text-[#7A263A]">Pilihan paket</p>
        <h2 data-gsap-heading class="mt-3 text-3xl font-semibold leading-tight text-[#2E3034] sm:text-4xl">Riasan istimewa untuk momen Anda.</h2>
        <p class="mt-4 text-lg leading-relaxed text-[#55575c]">Paket riasan pilihan dengan detail layanan dan harga yang jelas.</p>
    </div>
    <div data-gsap-grid class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($paketUnggulan as $paket)
            <a data-reveal data-gsap-card href="{{ route('katalog.detail', $paket) }}" class="group flex h-full flex-col rounded-[26px] border border-black/5 bg-white p-4 shadow-[0_16px_36px_-20px_rgba(35,36,39,.3)] transition hover:-translate-y-1 hover:shadow-[0_24px_44px_-18px_rgba(35,36,39,.3)]">
                @if ($paket->gambar)
                    <div class="mb-6 overflow-hidden rounded-2xl bg-[#F4F5F5]"><img data-gsap-parallax src="{{ url_gambar($paket->gambar) }}" alt="{{ $paket->nama }}" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105"></div>
                @else
                    <div class="mb-6 flex aspect-[16/10] items-center justify-center rounded-2xl bg-[#F4F5F5] text-[#7A263A]"><i data-lucide="sparkles" class="h-8 w-8"></i></div>
                @endif
                <div class="flex items-center justify-between gap-3"><span class="text-xs font-semibold uppercase tracking-widest text-[#7A263A]">{{ $paket->kategori->nama ?? 'Layanan' }}</span><span class="rounded-full bg-[#F4F5F5] px-3 py-1 text-xs font-medium text-[#55575c]">{{ $paket->durasiLabel() }}</span></div>
                <h3 class="mt-4 text-xl font-semibold text-[#232427]">{{ $paket->nama }}</h3>
                <p class="mt-2 flex-1 text-sm leading-relaxed text-[#55575c]">{{ $paket->deskripsi }}</p>
                <div class="mt-6 flex items-end justify-between border-t border-black/5 pt-5"><div><p class="text-xs text-[#8a8c91]">Mulai dari</p><p class="mt-1 text-2xl font-semibold text-[#2E3034]">{{ $paket->hargaRupiah() }}</p></div><span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#171719] text-white transition group-hover:bg-[#7A263A]"><i data-lucide="arrow-up-right" class="h-4 w-4"></i></span></div>
            </a>
        @endforeach
    </div>
    <div class="mt-10 text-center"><a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 rounded-full border border-black/10 bg-white px-6 py-3 text-sm font-medium text-[#2E3034] shadow-sm transition hover:-translate-y-0.5">Lihat semua paket <span>↗</span></a></div>
</section>

{{-- ABOUT / STUDIO --}}
<section id="studio" class="home-section mx-auto max-w-[1440px] px-5 pb-20 sm:px-10 lg:px-16 lg:pb-28">
    <div data-gsap-grid class="grid gap-8 md:grid-cols-3">
        <div data-reveal data-gsap-card class="flex min-h-[280px] flex-col justify-between overflow-hidden rounded-[26px] bg-[#171719] p-5 text-white shadow-[0_20px_44px_-24px_rgba(35,36,39,.5)]">
            <div><p class="text-[10px] font-medium uppercase tracking-widest text-white/50">Pendekatan kami</p><p class="mt-5 text-xl font-semibold leading-relaxed">Riasan yang menonjolkan karakter, bukan mengubah siapa diri Anda.</p></div>
            <p class="text-sm leading-relaxed text-white/60">Setiap detail disiapkan dengan perhatian, dari konsultasi hingga sentuhan akhir.</p>
        </div>
        <div data-reveal data-gsap-card class="relative flex min-h-[280px] flex-col items-center justify-center overflow-hidden rounded-[26px] bg-[#F4F5F5] p-7 text-center shadow-[0_20px_44px_-24px_rgba(35,36,39,.25)]">
            <div class="pointer-events-none absolute -right-12 -top-12 h-52 w-52 rounded-full bg-[#7A263A]/20 blur-3xl"></div>
            <div class="relative flex h-20 w-20 items-center justify-center rounded-3xl bg-white text-[#7A263A] shadow-lg"><i data-lucide="heart-handshake" class="h-8 w-8"></i></div>
            <p class="relative mt-6 text-xl font-semibold text-[#2E3034]">Konsultasi pribadi</p><p class="relative mt-2 max-w-xs text-sm leading-relaxed text-[#55575c]">Kami dengarkan kebutuhan dan referensi Anda untuk menemukan tampilan yang tepat.</p>
        </div>
        <div data-reveal data-gsap-card class="flex min-h-[280px] flex-col justify-between rounded-[26px] bg-[#2E3034] p-5 text-white shadow-[0_20px_44px_-24px_rgba(35,36,39,.5)]">
            <div><p class="text-[10px] font-medium uppercase tracking-widest text-white/50">Ciptakan momen berkesan</p><p class="mt-5 text-xl font-semibold leading-relaxed">Hari Anda. Riasan Anda. Momen Anda.</p></div>
            <div class="text-sm leading-relaxed text-white/60"><p>{{ config('services.nabila.alamat') }}</p><a href="https://wa.me/{{ config('services.nabila.nomor_wa') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-white hover:text-[#8F3A4D]">Hubungi kami <span>↗</span></a></div>
        </div>
    </div>
</section>

{{-- REVIEWS --}}
@if ($ulasan->count())
<section class="home-section mx-auto max-w-[1440px] px-5 pb-20 sm:px-10 lg:px-16 lg:pb-28">
    <div class="max-w-2xl"><p class="text-sm font-semibold text-[#7A263A]">Cerita pelanggan</p><h2 data-gsap-heading class="mt-3 text-4xl font-semibold text-[#2E3034] sm:text-5xl">Kesan baik dari para pelanggan kami.</h2></div>
    <div data-gsap-grid class="mt-10 grid gap-5 md:grid-cols-3">
        @foreach ($ulasan as $u)
            <figure data-reveal data-gsap-card class="rounded-3xl border border-black/5 bg-white p-7 shadow-[0_14px_30px_-18px_rgba(35,36,39,.25)]">
                <div class="flex gap-1 text-[#7A263A]">@for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= $u->rating ? '' : 'opacity-25' }}">★</span>@endfor</div>
                <blockquote class="mt-5 text-base leading-relaxed text-[#414348]">“{{ $u->isi }}”</blockquote>
                <figcaption class="mt-7 border-t border-black/5 pt-4"><p class="text-sm font-semibold text-[#232427]">{{ $u->pemesanan->klien->nama ?? 'Klien Nabila Make Up' }}</p><p class="mt-1 text-xs text-[#8a8c91]">{{ $u->pemesanan->paket->nama ?? '' }}</p></figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

{{-- FINAL CTA --}}
<div class="mx-auto max-w-[1440px] px-2 pb-2 sm:px-4 sm:pb-4">
    <section data-gsap-cta class="relative overflow-hidden rounded-[28px] bg-[#F4F5F5] px-5 py-10 shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_20px_60px_-30px_rgba(35,36,39,.25)] sm:rounded-[40px] sm:px-12 lg:py-14">
        <div class="pointer-events-none absolute -left-40 bottom-0 h-[520px] w-[520px] rounded-full opacity-60 blur-3xl" style="background:radial-gradient(circle,rgba(122,38,58,.4),transparent 70%)"></div>
        <div class="pointer-events-none absolute -right-40 -top-20 h-[420px] w-[420px] rounded-full opacity-40 blur-3xl" style="background:radial-gradient(circle,rgba(46,48,52,.3),transparent 70%)"></div>
        <div class="relative mx-auto max-w-3xl text-center">
            <h2 data-gsap-heading class="text-3xl font-semibold leading-tight text-[#2E3034] sm:text-4xl">Jadikan momen istimewa Anda tak terlupakan.</h2>
            <p class="mt-6 text-lg leading-relaxed text-[#55575c]">Ceritakan acara dan kebutuhan tata rias Anda. Kami bantu siapkan tampilan yang sesuai untuk hari spesial Anda.</p>
            <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="https://wa.me/{{ config('services.nabila.nomor_wa') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-full border border-black/10 bg-white px-6 py-3 text-sm font-medium text-[#2E3034] shadow-[inset_0_1px_rgba(255,255,255,.9),0_10px_22px_-12px_rgba(35,36,39,.3)] transition hover:-translate-y-0.5">Konsultasi WhatsApp</a>
            </div>
            <p class="mt-4 text-sm text-[#8a8c91]">Banda Aceh · Pengantin, kecantikan & acara tata rias</p>
        </div>
    </section>
</div>
</div>
</x-layout-user>
