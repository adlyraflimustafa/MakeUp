{{-- Shared page hero --}}
@props(['judul', 'sub' => null, 'label' => null, 'terang' => true])
<section {{ $attributes->merge(['class' => 'relative isolate mx-auto mt-2 min-h-[210px] w-full max-w-[1440px] overflow-hidden rounded-[28px] bg-[#F4F5F5] text-[#232427] shadow-[0_1px_0_rgba(255,255,255,.9)_inset,0_20px_60px_-30px_rgba(35,36,39,.25)] sm:rounded-[40px]']) }}>
    <div class="pointer-events-none absolute -right-32 -top-32 h-[520px] w-[520px] rounded-full opacity-60 blur-3xl" style="background:radial-gradient(circle,rgba(122,38,58,.38),transparent 70%)"></div>
    <div class="pointer-events-none absolute -left-40 top-16 h-[420px] w-[420px] rounded-full opacity-40 blur-3xl" style="background:radial-gradient(circle,rgba(46,48,52,.25),transparent 70%)"></div>
    <div class="relative mx-auto flex min-h-[210px] max-w-5xl flex-col justify-center px-6 py-8 sm:px-10 sm:py-10">
        @if ($label)<p class="inline-flex w-fit items-center gap-2 rounded-full border border-white/80 bg-white/80 px-3 py-1.5 text-xs font-medium text-[#7A263A] shadow-[0_6px_16px_-8px_rgba(35,36,39,.25)] backdrop-blur"><span class="h-1.5 w-1.5 rounded-full bg-[#7A263A]"></span>{{ $label }}</p>@endif
        <h1 class="mt-4 max-w-4xl text-2xl font-semibold leading-[1.1] tracking-[-.04em] text-[#2E3034] sm:text-4xl">{{ $judul }}</h1>
        @if ($sub)<p class="mt-3 max-w-2xl text-xs leading-relaxed text-[#55575c] sm:text-sm">{{ $sub }}</p>@endif
        {{ $slot }}
    </div>
</section>