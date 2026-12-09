{{-- Pengganti foto sementara: blok gelap bermotif dengan ikon gambar. Ganti dengan <img> bila foto tersedia. --}}
@props(['label' => 'Foto placeholder'])
<div role="img" aria-label="{{ $label }}" {{ $attributes->class('relative isolate flex items-center justify-center overflow-hidden bg-black-soft text-white/25') }}>
    <x-ui.icon name="image" class="size-10" />
</div>
