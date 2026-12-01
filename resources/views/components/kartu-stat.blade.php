@props(['label', 'nilai', 'keterangan' => null, 'warna' => 'maroon'])

@php
    $gaya = [
        'maroon' => 'bg-maroon-800 text-krem-50',
        'emas' => 'bg-gold-400 text-maroon-950',
        'hijau' => 'bg-emerald-600 text-white',
        'putih' => 'bg-white text-maroon-950 border border-krem-300',
    ][$warna] ?? 'bg-white text-maroon-950';
@endphp

<div class="rounded-2xl p-5 shadow-lembut {{ $gaya }}">
    <p class="text-xs uppercase tracking-wide opacity-70">{{ $label }}</p>
    <p class="mt-2 font-display text-3xl font-bold">{{ $nilai }}</p>
    @if ($keterangan)
        <p class="mt-1 text-xs opacity-70">{{ $keterangan }}</p>
    @endif
</div>
