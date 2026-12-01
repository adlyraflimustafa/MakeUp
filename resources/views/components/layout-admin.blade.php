<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ECEDEE">
    <title>{{ $title ?? 'Dasbor' }} — Nabila Make Up</title>
    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --font-sans:'Inter',ui-sans-serif,system-ui,sans-serif;
            --font-display:'Inter',ui-sans-serif,system-ui,sans-serif;
            --color-maroon-50:#F4F5F5;--color-maroon-100:#ECEDEE;--color-maroon-200:#D9DADD;
            --color-maroon-300:#BFC1C5;--color-maroon-400:#8A8C91;--color-maroon-500:#686A70;
            --color-maroon-600:#55575C;--color-maroon-700:#414348;--color-maroon-800:#2E3034;
            --color-maroon-900:#232427;--color-maroon-950:#171719;
            --color-gold-50:#F5E9EC;--color-gold-100:#EAD1D7;--color-gold-200:#D9AAB5;
            --color-gold-300:#8F3A4D;--color-gold-400:#7A263A;--color-gold-500:#5C1B2B;
            --color-gold-600:#4A1623;--color-gold-700:#83271E;--color-gold-800:#67251F;--color-gold-900:#4C211D;
            --color-krem-50:#ECEDEE;--color-krem-100:#F4F5F5;--color-krem-200:#E6E7E8;
            --color-krem-300:#D5D7D9;--color-krem-400:#B9BBBE;
        }
        @layer base {
            html{scroll-behavior:smooth}
            body{@apply bg-[#ECEDEE] text-[#232427] font-sans antialiased}
            h1,h2,h3,h4{letter-spacing:-.035em}
            ::selection{background:#7A263A;color:white}
            a,button{-webkit-tap-highlight-color:transparent}
        }
        @layer components {
            .tombol-utama{@apply inline-flex items-center justify-center gap-2 rounded-full bg-[#171719] px-5 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#2E3034] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-black/10;box-shadow:0 8px 18px -12px rgba(23,23,25,.65)}
            .tombol-emas{@apply inline-flex items-center justify-center gap-2 rounded-full bg-[#7A263A] px-5 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#5C1B2B] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#7A263A]/15}
            .tombol-garis{@apply inline-flex items-center justify-center gap-2 rounded-full border border-black/10 bg-white px-4 py-2.5 text-sm font-medium text-[#414348] transition hover:border-[#7A263A]/25 hover:bg-[#F5E9EC] hover:text-[#7A263A]}
            .kartu{@apply rounded-3xl border border-black/5 bg-white;box-shadow:0 12px 32px -25px rgba(35,36,39,.28)}
            .label-form{@apply mb-2 block text-xs font-semibold text-[#55575c]}
            .input-form{@apply w-full rounded-xl border border-black/10 bg-white px-3.5 py-2.5 text-sm text-[#232427] outline-none transition placeholder:text-[#8a8c91] focus:border-[#7A263A]/50 focus:ring-4 focus:ring-[#7A263A]/10}
            .badge{@apply inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-semibold}
        }
        body{background-image:radial-gradient(circle at 82% 0%,rgba(122,38,58,.055),transparent 28%),linear-gradient(180deg,#ECEDEE 0%,#F1F1F2 48%,#ECEDEE 100%)}
        .admin-sidebar{background:linear-gradient(180deg,#F8F8F8 0%,#F1F1F2 100%);box-shadow:10px 0 35px -32px rgba(23,23,25,.35)}
        .admin-nav-link{position:relative;isolation:isolate}
        .admin-nav-link::before{content:"";position:absolute;left:0;top:50%;width:3px;height:0;border-radius:0 5px 5px 0;background:#D9AAB5;transform:translateY(-50%);transition:height .2s ease}
        .admin-nav-link[aria-current="page"]::before{height:22px}
        .admin-scroll::-webkit-scrollbar,main::-webkit-scrollbar{width:6px;height:6px}
        .admin-scroll::-webkit-scrollbar-thumb,main::-webkit-scrollbar-thumb{background:#C7C8CB;border-radius:20px}
        main{min-width:0}
        main .overflow-hidden:has(>table){overflow-x:auto}
        main table{width:100%;border-collapse:separate;border-spacing:0;min-width:680px}
        main table thead th{font-size:10px;letter-spacing:.09em;font-weight:700;white-space:nowrap}
        main table tbody tr{transition:background .16s ease}
        main table tbody td{vertical-align:middle}
        main .rounded-2xl.border{box-shadow:0 10px 28px -25px rgba(35,36,39,.3)}
        main input:not([type=checkbox]):not([type=radio]),main select,main textarea{transition:border-color .18s ease,box-shadow .18s ease}
        main input:not([type=checkbox]):not([type=radio]):focus,main select:focus,main textarea:focus{outline:none;border-color:rgba(122,38,58,.48);box-shadow:0 0 0 4px rgba(122,38,58,.09)}
        main button,main a{ -webkit-tap-highlight-color:transparent }
        @media(max-width:639px){
            main{padding-top:1.1rem}
            main table{min-width:720px}
            .admin-topbar{border-radius:20px}
        }
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition-duration:.01ms!important;animation-duration:.01ms!important}}

        /* Penyelarasan komponen pada seluruh halaman administrasi. */
        body{overflow-x:clip}
        main{min-width:0}
        main img{display:block;max-width:100%}
        main h2,main h3{ text-wrap:balance }
        main :focus-visible{outline:2px solid rgba(122,38,58,.52);outline-offset:3px}
        main button:disabled{cursor:not-allowed;opacity:.55;transform:none}
        main input:not([type=checkbox]):not([type=radio]),
        main select,main textarea{max-width:100%;min-width:0}
        main input[type=checkbox],main input[type=radio]{accent-color:#7A263A}
        main .overflow-x-auto,main .overflow-hidden:has(>table){
            max-width:100%;overscroll-behavior-x:contain;
            scrollbar-width:thin;scrollbar-color:#C7C8CB transparent;
        }
        main table thead th{
            padding:13px 14px;background:#F7F7F7;color:#686A70;
            border-bottom:1px solid rgba(35,36,39,.07);
        }
        main table tbody td{padding:13px 14px;border-bottom:1px solid rgba(35,36,39,.055)}
        main table tbody tr:last-child td{border-bottom:0}
        main table tbody tr:hover{background:rgba(244,245,245,.72)}
        main .rounded-2xl.border.border-krem-300.bg-white{
            border-color:rgba(35,36,39,.075);
            box-shadow:inset 0 1px rgba(255,255,255,.92),0 12px 30px -25px rgba(35,36,39,.3);
        }
        main form{min-width:0}
        main label{line-height:1.45}
        @media(max-width:639px){
            main .rounded-2xl.border.border-krem-300.bg-white{border-radius:18px}
            main form button{max-width:100%}
        }
    </style>
</head>
<body class="min-h-screen text-[#232427]">
<div class="min-h-screen lg:flex">
    <aside id="sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-40 flex w-[286px] -translate-x-full flex-col border-r border-black/[.055] transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="px-5 pb-5 pt-6">
            <a href="{{ route('admin.dasbor') }}" class="flex items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-white/70">
                <span class="relative grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#171719] shadow-lg shadow-black/10">
                    <span class="absolute left-[9px] h-5 w-5 rounded-full bg-white/90"></span>
                    <span class="absolute left-[19px] h-5 w-5 rounded-full bg-[#7A263A] ring-2 ring-[#171719]"></span>
                </span>
                <span class="min-w-0">
                    <span class="block text-[14px] font-extrabold tracking-tight text-[#232427]">Nabila Make Up</span>
                    <span class="mt-1 block text-[9px] font-bold uppercase tracking-[.22em] text-[#7A263A]">Management Studio</span>
                </span>
            </a>
            <div class="mt-5 flex items-center justify-between rounded-2xl border border-[#7A263A]/10 bg-[#F5E9EC]/70 px-3.5 py-3">
                <div>
                    <p class="text-[9px] font-bold uppercase tracking-[.18em] text-[#8A8C91]">Ruang kerja</p>
                    <p class="mt-1 text-xs font-semibold text-[#5C1B2B]">Panel Administrasi</p>
                </div>
                <span class="grid h-8 w-8 place-items-center rounded-xl bg-white text-[#7A263A] shadow-sm">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </span>
            </div>
        </div>
        <div class="mx-5 border-t border-black/[.06]"></div>
        @php
            $menuAdmin = [
                ['admin.dasbor', 'Dasbor', 'M4 13h6V4H4v9zm10 7h6V11h-6v9zM4 20h6v-5H4v5zm10-11h6V4h-6v5z'],
                ['admin.pemesanan.index', 'Pemesanan', 'M7 3h10a2 2 0 012 2v16l-7-3-7 3V5a2 2 0 012-2z'],
                ['admin.pembayaran.index', 'Verifikasi Pembayaran', 'M3 7h18v10H3zM3 11h18'],
                ['admin.jadwal.index', 'Kalender & Kuota', 'M4 5h16v16H4zM4 9h16M9 3v4M15 3v4'],
                ['admin.penugasan.index', 'Penugasan Penata Rias', 'M16 19v-1a4 4 0 00-8 0v1M12 12a4 4 0 100-8 4 4 0 000 8'],
                ['admin.paket.index', 'Paket Layanan', 'M3 8l9-5 9 5v8l-9 5-9-5z M3 8l9 5 9-5'],
                ['admin.layanan-tambahan.index', 'Layanan Tambahan', 'M4 7h16M4 12h16M4 17h16M7 4v16M17 4v16'],
                ['admin.kategori.index', 'Kategori', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
                ['admin.penata-rias.index', 'Penata Rias', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
                ['admin.portfolio.index', 'Portofolio', 'M3 5h18v14H3zM3 15l5-5 4 4 3-3 6 6'],
                ['admin.galeri.index', 'Galeri dari Pemesanan', 'M4 6h16v12H4zM9 12l3 3 4-5'],
                ['admin.ulasan.index', 'Ulasan Klien', 'M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z'],
                ['admin.laporan.index', 'Laporan', 'M5 19V9M12 19V5M19 19v-7'],
                ['admin.pendapatan.index', 'Pendapatan', 'M12 3v18M17 7H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6'],
                ['admin.pengaturan.index', 'Pengaturan', 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.7 1.7 0 00.3 1.9l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-2.9 1.2v.2a2 2 0 11-4 0v-.1a1.7 1.7 0 00-2.9-1.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1A1.7 1.7 0 003 15.4H3a2 2 0 110-4h.1a1.7 1.7 0 001.3-2.9l-.1-.1a2 2 0 112.8-2.8l.1.1A1.7 1.7 0 0010 4.6V4a2 2 0 114 0v.1a1.7 1.7 0 002.9 1.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 001.3 2.9h.2a2 2 0 110 4h-.1a1.7 1.7 0 00-1.7 1z'],
            ];
        @endphp
        <nav class="admin-scroll min-h-0 flex-1 space-y-1 overflow-y-auto px-4 py-5 text-sm">
            <p class="px-3 pb-2 text-[9px] font-extrabold uppercase tracking-[.2em] text-[#9A9BA0]">Menu utama</p>
            @foreach ($menuAdmin as [$rute, $label, $ikon])
                <a href="{{ route($rute) }}" @if(request()->routeIs($rute) || request()->routeIs(str_replace('.index', '.*', $rute)) || request()->routeIs($rute . '.*')) aria-current="page" @endif
                   class="admin-nav-link group flex items-center gap-3 rounded-xl px-3.5 py-3 text-[12px] font-medium transition-all duration-200 {{ request()->routeIs($rute) || request()->routeIs(str_replace('.index', '.*', $rute)) || request()->routeIs($rute . '.*') ? 'bg-[#171719] text-white shadow-lg shadow-black/10' : 'text-[#62646A] hover:bg-white hover:text-[#232427] hover:shadow-sm' }}">
                    <svg viewBox="0 0 24 24" class="h-[17px] w-[17px] shrink-0 opacity-85 transition group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ikon }}"/></svg>
                    <span class="leading-tight">{{ $label }}</span>
                    @if(request()->routeIs($rute) || request()->routeIs(str_replace('.index', '.*', $rute)) || request()->routeIs($rute . '.*'))
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#D9AAB5]"></span>
                    @endif
                </a>
            @endforeach
            @if (auth()->user()?->isSuperAdmin())
                <a href="{{ route('admin.pengguna.index') }}" @if(request()->routeIs('admin.pengguna.*')) aria-current="page" @endif class="admin-nav-link group flex items-center gap-3 rounded-xl px-3.5 py-3 text-[12px] font-medium transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#171719] text-white shadow-lg' : 'text-[#62646A] hover:bg-white hover:text-[#232427]' }}">
                    <svg viewBox="0 0 24 24" class="h-[17px] w-[17px]" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 19v-1a4 4 0 00-8 0v1M12 12a4 4 0 100-8 4 4 0 000 8M17 11h5M19.5 8.5v5"/></svg>
                    <span>Pengguna Sistem</span>
                </a>
            @endif
        </nav>
        <div class="border-t border-black/[.06] p-4">
            <a href="{{ route('beranda') }}" target="_blank" class="mb-3 flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-medium text-[#62646A] transition hover:bg-white hover:text-[#7A263A]">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M14 3v4h4M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2v-9l-6-7z"/></svg>
                Lihat Website <span class="ml-auto text-sm">↗</span>
            </a>
            <div class="rounded-2xl border border-black/[.045] bg-white p-3.5 shadow-[0_8px_24px_-20px_rgba(0,0,0,.3)]">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-[#F5E9EC] text-xs font-bold text-[#7A263A]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-[#232427]">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 text-[10px] text-[#8A8C91]">{{ auth()->user()->role === 'super_admin' ? 'Administrator Utama' : 'Pengelola Operasional' }}</p>
                    </div>
                    <span class="h-2 w-2 rounded-full bg-emerald-400 ring-4 ring-emerald-50"></span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full rounded-xl border border-black/[.07] px-3 py-2 text-[11px] font-semibold text-[#62646A] transition hover:border-[#7A263A]/20 hover:bg-[#F5E9EC] hover:text-[#7A263A]">Keluar dari panel</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 px-3 pt-3 sm:px-5 lg:px-8 lg:pt-5">
            <div class="admin-topbar flex min-h-[76px] items-center justify-between gap-3 rounded-[24px] border border-white/80 bg-white/85 px-4 py-3 shadow-[0_14px_38px_-28px_rgba(35,36,39,.38)] backdrop-blur-2xl sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="buka-sidebar" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-black/[.07] bg-white text-[#232427] transition hover:border-[#7A263A]/20 hover:bg-[#F5E9EC] lg:hidden" aria-label="Buka menu">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[9px] font-bold uppercase tracking-[.19em] text-[#9A9BA0]">{{ now()->translatedFormat('l, d F Y') }}</p>
                        <h1 class="mt-1 truncate text-[17px] font-bold tracking-tight text-[#232427] sm:text-lg">{{ $title ?? 'Dasbor' }}</h1>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                    @php $belumVerifikasi = \App\Models\Pembayaran::where('status', 'menunggu_verifikasi')->count(); @endphp
                    @if ($belumVerifikasi)
                        <a href="{{ route('admin.pembayaran.index') }}" class="inline-flex items-center gap-2 rounded-full border border-[#7A263A]/15 bg-[#F5E9EC] px-3 py-2 text-[10px] font-bold text-[#7A263A] transition hover:bg-[#EAD1D7] sm:text-xs">
                            <span class="grid h-5 min-w-5 place-items-center rounded-full bg-[#7A263A] px-1 text-[9px] text-white">{{ $belumVerifikasi }}</span>
                            <span class="hidden sm:inline">Menunggu verifikasi</span>
                        </a>
                    @endif
                    <div class="hidden items-center gap-2.5 border-l border-black/[.07] pl-4 sm:flex">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#171719] text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="text-right">
                            <p class="max-w-[150px] truncate text-xs font-bold text-[#232427]">{{ auth()->user()->name }}</p>
                            <p class="mt-0.5 text-[9px] font-medium text-[#8A8C91]">{{ auth()->user()->role === 'super_admin' ? 'Administrator Utama' : 'Pengelola Operasional' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="mx-auto min-h-[calc(100vh-100px)] max-w-[1700px] px-3 pb-10 pt-5 sm:px-5 lg:px-8 lg:pt-7">
            @if (session('sukses'))
                <div class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50 px-5 py-4 text-sm text-emerald-800 shadow-sm">
                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-100">✓</span>
                    <p class="pt-0.5">{{ session('sukses') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-[#7A263A]/15 bg-[#F5E9EC] px-5 py-4 text-sm text-[#5C1B2B]">
                    <p class="mb-1 font-semibold">Ada hal yang perlu diperiksa:</p>
                    @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
<div id="tirai" class="fixed inset-0 z-30 hidden bg-[#171719]/40 backdrop-blur-sm lg:hidden"></div>
<script>
    const sb=document.getElementById('sidebar');
    const tirai=document.getElementById('tirai');
    const bukaSidebar=document.getElementById('buka-sidebar');
    const tutupSidebar=()=>{sb?.classList.add('-translate-x-full');tirai?.classList.add('hidden');document.body.classList.remove('overflow-hidden');};
    bukaSidebar?.addEventListener('click',()=>{sb?.classList.remove('-translate-x-full');tirai?.classList.remove('hidden');document.body.classList.add('overflow-hidden');});
    tirai?.addEventListener('click',tutupSidebar);
    document.addEventListener('keydown',e=>{if(e.key==='Escape')tutupSidebar();});
    if(window.lucide)lucide.createIcons();
</script>
@stack('skrip')
</body>
</html>