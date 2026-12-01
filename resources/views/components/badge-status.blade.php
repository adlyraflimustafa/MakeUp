@props(['status'])

@php
    /** @var \App\Enums\StatusPemesanan $status */
    $label = $status instanceof \App\Enums\StatusPemesanan ? $status->label() : (string) $status;
    $warna = $status instanceof \App\Enums\StatusPemesanan ? $status->warna() : 'bg-stone-100 text-stone-700 ring-stone-200';
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $warna]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $label }}
</span>
