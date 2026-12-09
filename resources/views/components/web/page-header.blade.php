{{-- Header halaman dalam (non-beranda). Props: eyebrow, title. Slot = deskripsi. --}}
@props(['eyebrow' => null, 'title'])
<section class="relative isolate overflow-hidden bg-black-deep pb-16 pt-32 text-white sm:pb-20 sm:pt-40">
    <div class="container-site">
        <div data-hero class="max-w-3xl">
            @if ($eyebrow)
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-bright">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-4 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl">{{ $title }}</h1>
            @if (trim($slot))
                <p class="mt-6 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">{{ $slot }}</p>
            @endif
        </div>
    </div>
</section>
