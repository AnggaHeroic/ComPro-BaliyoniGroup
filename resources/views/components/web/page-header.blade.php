{{-- Header halaman dalam (non-beranda). Props: eyebrow, title, image (URL foto latar, opsional; tanpa foto = hitam polos). Slot = deskripsi. Slot opsional "logo" = area logo di kanan (desktop), di bawah teks pada mobile. --}}
@props(['eyebrow' => null, 'title', 'logo' => null, 'image' => null, 'compact' => false])
<section @class(['relative isolate overflow-hidden bg-black-deep text-white', 'pb-10 pt-24 sm:pb-12 sm:pt-28' => $compact, 'pb-16 pt-32 sm:pb-20 sm:pt-40' => ! $compact])>
    {{-- SEMENTARA (uji hero): semua header memakai foto placeholder. Hapus baris @php di bawah beserta file public/images/placeholder-hero.svg setelah pengujian; tanpa foto hero kembali hitam polos. --}}
    @php($image ??= asset('images/placeholder-hero.svg'))
    @if ($image)
        {{-- Foto latar digelapkan: merata di mobile, di desktop pekat di sisi teks dan memudar ke kanan. --}}
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-20 size-full object-cover" loading="eager" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-black-deep/65 lg:bg-gradient-to-r lg:from-black-deep/85 lg:via-black-deep/55 lg:to-black-deep/20" aria-hidden="true"></div>
    @endif
    <div @class(['container-site', 'lg:grid lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:gap-16' => $logo])>
        <div data-hero class="max-w-3xl">
            @if ($eyebrow)
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-bright">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-4 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl">{{ $title }}</h1>
            @if (trim($slot))
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">{{ $slot }}</p>
            @endif
        </div>
        @if ($logo)
            <div data-hero class="mt-10 lg:mt-0 lg:flex lg:justify-end">{{ $logo }}</div>
        @endif
    </div>
</section>
