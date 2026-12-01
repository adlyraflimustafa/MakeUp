<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? "Nabila Make Up - Studio Rias Pengantin dan Kecantikan" }}</title>
    <meta name="description" content="{{ $description ?? "Nabila Make Up - layanan tata rias pengantin dan berbagai acara di Banda Aceh." }}">
    <meta name="theme-color" content="#ECEDEE">
    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --color-maroon-50: #F4F5F5;
            --color-maroon-100: #ECEDEE;
            --color-maroon-200: #D9DADD;
            --color-maroon-300: #BFC1C5;
            --color-maroon-400: #8A8C91;
            --color-maroon-500: #686A70;
            --color-maroon-600: #55575C;
            --color-maroon-700: #414348;
            --color-maroon-800: #2E3034;
            --color-maroon-900: #232427;
            --color-maroon-950: #171719;
            --color-gold-50: #F5E9EC;
            --color-gold-100: #EAD1D7;
            --color-gold-200: #D9AAB5;
            --color-gold-300: #8F3A4D;
            --color-gold-400: #7A263A;
            --color-gold-500: #5C1B2B;
            --color-gold-600: #4A1623;
            --color-gold-700: #83271E;
            --color-gold-800: #67251F;
            --color-gold-900: #4C211D;
            --color-krem-50: #ECEDEE;
            --color-krem-100: #F4F5F5;
            --color-krem-200: #E6E7E8;
            --color-krem-300: #D5D7D9;
            --color-krem-400: #B9BBBE;
            --shadow-lembut: 0 14px 30px -18px rgba(35,36,39,.25);
        }
        @layer base {
            html { scroll-behavior:smooth; }
            body { @apply bg-[#ECEDEE] text-[#232427] font-sans antialiased; }
            h1,h2,h3,h4 { letter-spacing:-.035em; }
            ::selection { background:#7A263A; color:white; }
            a,button { -webkit-tap-highlight-color:transparent; }
        }
        @layer components {
            .tombol-utama { @apply inline-flex items-center justify-center gap-2 rounded-full bg-[#171719] px-7 py-3.5 text-sm font-medium text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#2E3034]; box-shadow:inset 0 1px rgba(255,255,255,.22),0 14px 28px -12px rgba(23,23,25,.75); }
            .tombol-emas { @apply inline-flex items-center justify-center gap-2 rounded-full bg-[#7A263A] px-7 py-3.5 text-sm font-medium text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#5C1B2B]; }
            .tombol-garis { @apply inline-flex items-center justify-center gap-2 rounded-full border border-black/10 bg-white/90 px-7 py-3.5 text-sm font-medium text-[#2E3034] transition-all duration-300 hover:-translate-y-0.5 hover:bg-white; box-shadow:inset 0 1px rgba(255,255,255,.9),0 10px 22px -12px rgba(35,36,39,.3); }
            .kartu { @apply rounded-3xl border border-black/5 bg-white p-7; box-shadow:inset 0 1px rgba(255,255,255,.9),0 14px 30px -18px rgba(35,36,39,.25); }
            .label-form { @apply mb-2 block text-xs font-semibold text-[#55575c]; }
            .input-form { @apply w-full rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm text-[#232427] outline-none transition placeholder:text-[#8a8c91] focus:border-[#7A263A]/50 focus:ring-2 focus:ring-[#7A263A]/20; }
            .badge { @apply inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[11px] font-medium; }
            .tautan-nav { @apply rounded-full px-3.5 py-2 text-sm font-medium text-[#4b4d52] transition hover:bg-black/5 hover:text-[#232427]; }
            .font-serif-accent { font-family:'Instrument Serif',Georgia,serif; font-weight:400; font-style:italic; letter-spacing:-.01em; }
            .kartu-referensi { @apply rounded-3xl border border-black/5 bg-white; box-shadow:inset 0 1px rgba(255,255,255,.9),0 14px 30px -18px rgba(35,36,39,.25); }
        }
        .navbar-fixed { position:fixed !important; top:12px; left:0; right:0; z-index:100; padding-left:16px; padding-right:16px; }
        @media(min-width:640px){.navbar-fixed{top:20px;padding-left:24px;padding-right:24px}}
        .menu-mobile { animation:menuIn .22s ease both; }
        @keyframes menuIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
        [data-rise],[data-reveal] {
            opacity:0;
            transform:translate3d(0,28px,0) scale(.985);
            filter:blur(5px);
            transition:
                opacity .85s cubic-bezier(.22,1,.36,1),
                transform .85s cubic-bezier(.22,1,.36,1),
                filter .85s cubic-bezier(.22,1,.36,1);
            transition-delay:var(--reveal-delay,0ms);
            will-change:opacity,transform,filter;
        }
        [data-rise].is-visible,[data-reveal].is-visible {
            opacity:1;
            transform:translate3d(0,0,0) scale(1);
            filter:blur(0);
        }
        /* Mobile uses CSS sticky; desktop uses GSAP ScrollTrigger pinning. */
        @media(max-width:768px){
            [data-video-stage]{position:sticky;top:0}
        }
        [data-video-card]{transform-origin:50% 50%;will-change:width,height,transform,border-radius}
        [data-scroll-video]{display:block;width:100%;height:100%;object-fit:cover}
        /* GSAP mengambil alih reveal khusus beranda; jangan jalankan transisi CSS bersamaan. */
        [data-gsap-home] [data-rise],
        [data-gsap-home] [data-reveal] { transition: none !important; }
        html:not(.gsap-ready) [data-gsap-home] [data-rise],
        html:not(.gsap-ready) [data-gsap-home] [data-reveal] {
            opacity:1 !important;
            transform:none !important;
            filter:none !important;
        }
        @media(prefers-reduced-motion:reduce){
            html{scroll-behavior:auto!important}
            [data-rise],[data-reveal],[data-rise].is-visible,[data-reveal].is-visible{
                opacity:1!important;transform:none!important;filter:none!important;
                transition:none!important;animation:none!important;
            }
        }

        /* Penyelarasan bersama untuk seluruh halaman pelanggan. */
        body{overflow-x:clip}
        main{min-width:0}
        main img,main video{display:block;max-width:100%}
        main h1,main h2,main h3{ text-wrap:balance }
        main p{overflow-wrap:break-word}
        main :focus-visible{outline:2px solid rgba(122,38,58,.55);outline-offset:3px}
        main button:disabled,main [type=submit]:disabled{cursor:not-allowed;opacity:.55;transform:none}
        main input,main select,main textarea{max-width:100%}
        main input[type=checkbox],main input[type=radio]{accent-color:#7A263A}
        main table{border-collapse:separate;border-spacing:0}
        main a,main button{touch-action:manipulation}
        @media(max-width:639px){
            main .tombol-utama,main .tombol-emas,main .tombol-garis{min-height:42px}
            main [class*="grid-cols-"]{min-width:0}
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#ECEDEE] text-[#232427]">
    @unless (request()->routeIs('beranda'))
        <x-navbar-user />
    @endunless
    <main class="flex-1">
        @if (session('sukses'))
            <div class="mx-auto mt-5 max-w-7xl px-4 sm:px-6 lg:px-10"><div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">{{ session('sukses') }}</div></div>
        @endif
        {{ $slot }}
    </main>

    <footer class="mt-0 w-full border-t border-black/5 bg-[#ECEDEE]">
        <div class="relative w-full px-5 py-10 sm:px-8 sm:py-12 lg:px-12">
            
            <div class="relative mx-auto grid w-full max-w-[1440px] gap-10 md:grid-cols-3">
                <div class="md:col-span-3 text-center">
                    <div class="relative overflow-hidden rounded-[28px] bg-[#F4F5F5] px-6 py-10 shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_20px_60px_-30px_rgba(35,36,39,.25)] sm:rounded-[40px] sm:px-12">
                        <div class="pointer-events-none absolute -left-40 bottom-0 h-[420px] w-[420px] rounded-full opacity-50 blur-3xl" style="background:radial-gradient(circle,rgba(122,38,58,.32),transparent 70%)"></div>
                        <div class="relative">
                            <p class="text-xs font-semibold uppercase tracking-[.22em] text-[#7A263A]">Nabila Make Up · Banda Aceh</p>
                            <h2 class="mt-3 text-2xl font-semibold leading-tight text-[#2E3034] sm:text-4xl">Wujudkan momen istimewa Anda bersama kami.</h2>
                            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-[#55575c]">Pilih layanan, cek jadwal, dan mulai rencanakan penampilan terbaik Anda bersama Nabila Make Up.</p>
                            <a href="{{ route('booking.form') }}" class="mt-7 inline-flex rounded-full bg-[#171719] px-6 py-3 text-sm font-medium text-white shadow-[inset_0_1px_rgba(255,255,255,.25),0_14px_28px_-12px_rgba(23,23,25,.75)] transition hover:-translate-y-0.5 hover:bg-[#2E3034]">Buat Reservasi <span class="ml-2">↗</span></a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-black/5 pt-6 text-center md:col-span-3 md:flex md:items-center md:justify-between md:text-left">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2.5">
                        <span class="relative flex h-5 w-8 items-center"><span class="absolute left-0 h-5 w-5 rounded-full bg-[#171719]"></span><span class="absolute left-3 h-5 w-5 rounded-full bg-[#7A263A]"></span></span>
                        <span class="text-base font-semibold text-[#232427]">Nabila Make Up</span>
                    </a>
                    <div class="mt-4 flex flex-wrap justify-center gap-5 text-sm font-medium text-[#55575c] md:mt-0">
                        <a href="{{ route('katalog') }}" class="hover:text-[#232427]">Layanan</a><a href="{{ route('portofolio') }}" class="hover:text-[#232427]">Portofolio</a><a href="{{ route('tentang') }}" class="hover:text-[#232427]">Tentang</a><a href="{{ route('status.form') }}" class="hover:text-[#232427]">Cek Pesanan</a>
                    </div>
                    <p class="mt-4 text-xs text-[#8a8c91] md:mt-0">© {{ date('Y') }} Nabila Make Up Studio.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const menuButton = document.getElementById('tombol-menu');
        const mobileMenu = document.getElementById('menu-mobile');
        menuButton?.addEventListener('click', () => {
            if (!mobileMenu) return;
            const opened = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            menuButton.setAttribute('aria-expanded', String(!opened));
        });
        // Animasikan hanya elemen yang memang ditandai pada desain halaman.
        // Hindari menyembunyikan seluruh section, form, dan tabel secara otomatis.
        const revealItems = Array.from(document.querySelectorAll('[data-rise],[data-reveal]'))
            .filter(el => !el.closest('header, nav, footer, [data-gsap-home]'));

        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const siblings = Array.from(entry.target.parentElement?.children || []);
                    const position = Math.max(0, siblings.indexOf(entry.target));
                    entry.target.style.setProperty('--reveal-delay', Math.min(position, 5) * 85 + 'ms');
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -55px 0px'
            });
            revealItems.forEach(el => revealObserver.observe(el));
        } else {
            revealItems.forEach(el => el.classList.add('is-visible'));
        }
        if (window.lucide) lucide.createIcons();
    </script>
    @stack('skrip')
</body>
</html>
