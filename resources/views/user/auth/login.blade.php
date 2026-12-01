<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#ECEDEE">
    <title>Masuk — Nabila Make Up</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        @layer base {
            html { scroll-behavior: smooth; }
            body { @apply bg-[#ECEDEE] text-[#232427] font-sans antialiased; }
            ::selection { background: #7A263A; color: white; }
            button, a { -webkit-tap-highlight-color: transparent; }
        }
        .font-serif-accent { font-family: 'Instrument Serif', Georgia, serif; font-weight: 400; font-style: italic; letter-spacing: -.01em; }
        .tombol-utama { display:inline-flex; align-items:center; justify-content:center; gap:.55rem; border-radius:9999px; background:#171719; padding:.95rem 1.8rem; color:white; font-size:.875rem; font-weight:600; box-shadow:inset 0 1px rgba(255,255,255,.22),0 14px 28px -12px rgba(23,23,25,.75); transition:all .3s ease; }
        .tombol-utama:hover { transform:translateY(-2px); background:#2E3034; }
        .input-login { width:100%; border:1px solid rgba(35,36,39,.11); border-radius:1rem; background:rgba(255,255,255,.82); padding:.95rem 1rem .95rem 2.9rem; color:#232427; font-size:.875rem; outline:none; transition:border-color .2s,box-shadow .2s,background .2s; }
        .input-login:focus { border-color:rgba(122,38,58,.55); background:white; box-shadow:0 0 0 4px rgba(122,38,58,.09); }
        .input-login::placeholder { color:#a0a1a5; }
        .field-icon { position:absolute; left:1rem; top:50%; width:1.1rem; height:1.1rem; color:#929399; transform:translateY(-50%); pointer-events:none; }
        .login-link:focus-visible,.tombol-utama:focus-visible,.toggle-password:focus-visible { outline:3px solid rgba(122,38,58,.3); outline-offset:3px; }
        @keyframes login-rise { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
        .login-animate { animation:login-rise .75s cubic-bezier(.22,1,.36,1) both; }
        .login-delay { animation-delay:.12s; }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after { animation:none!important; transition:none!important; scroll-behavior:auto!important; } }
    </style>
</head>
<body class="min-h-full">
    <main class="mx-auto min-h-screen w-full max-w-[1600px] p-2 sm:p-4">
        <section class="relative flex min-h-[calc(100svh-1rem)] flex-col overflow-hidden rounded-[28px] bg-[#F4F5F5] shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_20px_60px_-30px_rgba(35,36,39,.25)] sm:min-h-[calc(100svh-2rem)] sm:rounded-[40px]">
            <div class="pointer-events-none absolute -right-44 -top-24 h-[620px] w-[620px] rounded-full opacity-70 blur-3xl" style="background:radial-gradient(circle at 55% 45%,rgba(122,38,58,.38),rgba(240,120,70,.16) 42%,rgba(244,245,245,0) 72%)"></div>
            <div class="pointer-events-none absolute -bottom-56 -left-40 h-[560px] w-[560px] rounded-full opacity-45 blur-3xl" style="background:radial-gradient(circle,rgba(46,48,52,.22),rgba(122,38,58,.12) 45%,rgba(244,245,245,0) 72%)"></div>

            <header class="relative z-10 flex items-center justify-between gap-4 px-5 py-5 sm:px-8 sm:py-7 lg:px-12">
                <a href="{{ route('beranda') }}" class="login-link flex shrink-0 items-center gap-2.5 rounded-full" aria-label="Kembali ke beranda Nabila Make Up">
                    <span class="relative flex h-6 w-9 items-center">
                        <span class="absolute left-0 h-6 w-6 rounded-full bg-[#171719]"></span>
                        <span class="absolute left-3.5 h-6 w-6 rounded-full bg-[#7A263A]"></span>
                    </span>
                    <span class="text-sm font-semibold tracking-tight text-[#232427] sm:text-base">Nabila Make Up</span>
                </a>
                <a href="{{ route('beranda') }}" class="login-link inline-flex items-center gap-2 rounded-full border border-black/10 bg-white/75 px-4 py-2.5 text-[11px] font-semibold text-[#55575c] shadow-[inset_0_1px_rgba(255,255,255,.9),0_8px_20px_-14px_rgba(35,36,39,.35)] backdrop-blur transition hover:-translate-y-0.5 hover:bg-white sm:px-5 sm:text-xs">
                    <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12.5 4.5 7 10l5.5 5.5M7.5 10H17"/></svg>
                    <span>Kembali ke website</span>
                </a>
            </header>

            <div class="relative z-10 mx-auto grid w-full max-w-6xl flex-1 items-center gap-12 px-6 pb-10 pt-7 sm:px-10 md:grid-cols-2 md:gap-10 md:px-12 lg:gap-20 lg:px-16 lg:pb-16">
                <div class="login-animate flex flex-col justify-center md:py-10">
                    <div class="inline-flex w-fit items-center gap-2 rounded-full border border-white/80 bg-white/75 px-4 py-2 text-[10px] font-semibold uppercase tracking-[.18em] text-[#7A263A] shadow-[0_6px_16px_-8px_rgba(35,36,39,.2)] backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#7A263A]"></span>
                        Ruang pengelola
                    </div>
                    <h1 class="mt-7 max-w-xl text-[clamp(2.8rem,5.5vw,5.5rem)] font-semibold leading-[.99] tracking-[-.055em] text-[#2E3034]">
                        Kelola setiap<br><span class="font-serif-accent font-normal text-[#7A263A]">momen istimewa.</span>
                    </h1>
                    <p class="mt-7 max-w-md text-sm leading-8 text-[#55575c] sm:text-base">
                        Selamat datang di ruang pengelola Nabila Make Up. Atur pemesanan, jadwal, layanan, dan kebutuhan studio dalam satu tempat.
                    </p>
                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/65 px-4 py-2.5 text-[10px] font-medium text-[#686A70]">
                            <svg viewBox="0 0 20 20" class="h-4 w-4 text-[#7A263A]" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M10 2.5 16 5v4.5c0 3.7-2.5 6.3-6 8-3.5-1.7-6-4.3-6-8V5l6-2.5Z"/><path d="m7.5 9.8 1.7 1.7 3.5-3.7"/></svg>
                            Akses khusus pengelola
                        </span>
                        <span class="text-[10px] tracking-wide text-[#929399]">Nabila Make Up · Banda Aceh</span>
                    </div>
                </div>

                <div class="login-animate login-delay mx-auto w-full max-w-[440px] md:ml-auto">
                    <div class="mb-8">
                        <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#7A263A]">Selamat datang kembali</p>
                        <h2 class="mt-3 text-4xl font-semibold tracking-[-.045em] text-[#232427] sm:text-5xl">Masuk ke akun<span class="text-[#7A263A]">.</span></h2>
                        <p class="mt-3 text-sm leading-7 text-[#686A70]">Masukkan email dan kata sandi untuk melanjutkan.</p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" aria-live="polite" class="mb-6 flex gap-3 rounded-2xl border border-[#D9AAB5]/70 bg-[#F5E9EC] px-4 py-3.5 text-xs leading-6 text-[#5C1B2B]">
                            <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path d="M10 6v4.5M10 13.5v.1"/></svg>
                            <div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.proses') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-2.5 block text-xs font-semibold text-[#414348]">Alamat email</label>
                            <div class="relative">
                                <svg class="field-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2.5" y="4" width="15" height="12" rx="2"/><path d="m3.5 5 6.5 5 6.5-5"/></svg>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus placeholder="nama@email.com" class="input-login">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-2.5 block text-xs font-semibold text-[#414348]">Kata sandi</label>
                            <div class="relative">
                                <svg class="field-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3.5" y="8.5" width="13" height="9" rx="2"/><path d="M6.5 8.5V6a3.5 3.5 0 0 1 7 0v2.5M10 12v2"/></svg>
                                <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi" class="input-login pr-12">
                                <button type="button" id="lihat-sandi" class="toggle-password absolute right-2 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full text-[#8A8C91] transition hover:bg-black/5 hover:text-[#232427]" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                    <svg id="ikon-mata" viewBox="0 0 20 20" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 10s2.8-5 8-5 8 5 8 5-2.8 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2.2"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <label for="ingat" class="inline-flex cursor-pointer items-center gap-2.5 text-xs text-[#686A70]">
                                <input id="ingat" type="checkbox" name="ingat" value="1" class="h-4 w-4 rounded border-black/20 accent-[#7A263A]">
                                Ingat saya
                            </label>
                            <span class="text-[10px] text-[#929399]">Akses internal studio</span>
                        </div>

                        <button type="submit" class="tombol-utama mt-2 w-full !py-4">
                            Masuk ke panel
                            <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3.5 10h12M10.5 5l5 5-5 5"/></svg>
                        </button>
                    </form>

                    <div class="mt-7 flex items-start gap-3 border-t border-black/10 pt-5">
                        <svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 text-[#7A263A]" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M10 2.5 16 5v4.5c0 3.7-2.5 6.3-6 8-3.5-1.7-6-4.3-6-8V5l6-2.5Z"/><path d="m7.5 9.8 1.7 1.7 3.5-3.7"/></svg>
                        <p class="text-[10px] leading-6 text-[#85868B]">Halaman ini hanya digunakan oleh tim pengelola. Klien tetap dapat melakukan reservasi tanpa perlu masuk ke akun.</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex flex-col items-center justify-between gap-2 border-t border-black/5 px-6 py-4 text-[10px] text-[#929399] sm:flex-row sm:px-10 lg:px-12">
                <span>© {{ date('Y') }} Nabila Make Up Studio.</span>
                <span class="tracking-[.12em]">PESONA ANDA, SENTUHAN KHAS KAMI.</span>
            </div>
        </section>
    </main>

    <script>
        (() => {
            const toggle = document.getElementById('lihat-sandi');
            const password = document.getElementById('password');
            const eye = document.getElementById('ikon-mata');
            if (!toggle || !password || !eye) return;

            toggle.addEventListener('click', () => {
                const visible = password.type === 'password';
                password.type = visible ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(visible));
                toggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                eye.innerHTML = visible
                    ? '<path d="m3 3 14 14M8.6 5.2A8.7 8.7 0 0 1 10 5c5.2 0 8 5 8 5a12 12 0 0 1-2.2 2.8M6.2 6.2C3.5 7.5 2 10 2 10s2.8 5 8 5c.8 0 1.5-.1 2.2-.3"/><path d="M8.6 8.6a2 2 0 0 0 2.8 2.8"/>'
                    : '<path d="M2 10s2.8-5 8-5 8 5 8 5-2.8 5-8 5-8-5-8-5Z"/><circle cx="10" cy="10" r="2.2"/>';
            });
        })();
    </script>
</body>
</html>
