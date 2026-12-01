@props(['insideHero' => false])
    <div class="sticky top-0 z-50 w-full bg-[#ECEDEE]">
        <header id="site-header" class="w-full border-b border-[#DCD3CC]">
            <div class="mx-auto flex w-full max-w-[1440px] items-center justify-between px-4 py-4 sm:px-8 lg:px-12">
                <a href="{{ route('beranda') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="relative flex h-6 w-9 shrink-0 items-center"><span class="absolute left-0 h-6 w-6 rounded-full bg-[#171719]"></span><span class="absolute left-3.5 h-6 w-6 rounded-full bg-[#7A263A]"></span></span>
                    <span class="text-base font-semibold tracking-tight text-[#232427]">Nabila Make Up</span>
                </a>
                @php
                    $menu = [
                        ['route' => 'beranda', 'label' => 'Beranda'],
                        ['route' => 'katalog', 'label' => 'Layanan'],
                        ['route' => 'portofolio', 'label' => 'Portofolio'],
                        ['route' => 'tentang', 'label' => 'Tentang'],
                    ];
                @endphp
                <nav class="hidden items-center gap-1 md:flex">
                    @foreach ($menu as $m)
                        <a href="{{ route($m['route']) }}" class="tautan-nav {{ request()->routeIs($m['route']) ? '!bg-black/5 !text-[#232427]' : '' }}">{{ $m['label'] }}</a>
                    @endforeach
                    <a href="{{ route('status.form') }}" class="tautan-nav {{ request()->routeIs('status.*') ? '!bg-black/5 !text-[#232427]' : '' }}">Cek Pesanan</a>
                </nav>
                <div class="flex items-center gap-2">
                    <a href="{{ route('booking.form') }}" class="hidden rounded-full bg-[#171719] px-5 py-2.5 text-sm font-medium text-white shadow-[inset_0_1px_rgba(255,255,255,.25),0_10px_22px_-10px_rgba(23,23,25,.7)] transition hover:-translate-y-0.5 sm:inline-flex">Buat Reservasi <span class="ml-1">↗</span></a>
                    <button type="button" id="tombol-menu" class="grid h-10 w-10 place-items-center rounded-full border border-black/5 bg-white text-[#232427] shadow-sm md:hidden" aria-label="Buka menu" aria-expanded="false"><i data-lucide="menu" class="h-5 w-5"></i></button>
                </div>
            </div>
        </header>
        <div id="menu-mobile" class="menu-mobile hidden w-full border-b border-black/5 bg-white px-4 py-4 md:hidden">
            <nav class="grid gap-1">
                @foreach ($menu as $m)
                    <a href="{{ route($m['route']) }}" class="rounded-xl px-4 py-3 text-sm font-medium text-[#55575c] transition hover:bg-black/5 hover:text-[#232427]">{{ $m['label'] }}</a>
                @endforeach
                <a href="{{ route('status.form') }}" class="rounded-xl px-4 py-3 text-sm font-medium text-[#55575c] transition hover:bg-black/5 hover:text-[#232427]">Cek Pesanan</a>
                <a href="{{ route('booking.form') }}" class="mt-2 rounded-full bg-[#171719] px-5 py-3 text-center text-sm font-medium text-white">Buat Reservasi</a>
            </nav>
        </div>
    </div>
