@extends('layouts.public', ['title' => 'Tentang'])

@section('content')
<x-web.page-header eyebrow="Tentang Kami" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

{{-- Profil --}}
<section class="py-20 sm:py-24">
    <div class="container-site grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal>
            <x-web.placeholder class="aspect-[4/3] rounded-sm" label="Foto profil perusahaan" />
        </div>
        <x-web.section-title eyebrow="Profil" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.section-title>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site grid gap-6 md:grid-cols-2">
        @foreach (['Visi', 'Misi'] as $heading)
            <div data-reveal class="rounded-sm border border-black-soft/10 bg-white p-8 shadow-sm sm:p-10">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand">{{ $heading }}</p>
                <h3 class="mt-3 text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit amet</h3>
                <p class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Perusahaan holding --}}
<section class="py-20 sm:py-24">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal>
            <x-web.placeholder class="aspect-[4/3] rounded-sm" label="Logo {{ $brand['name'] }}" />
        </div>
        <div>
            <x-web.section-title eyebrow="Perusahaan Holding" :title="$brand['name']">{{ $lorem }}</x-web.section-title>
        </div>
    </div>
</section>

{{-- Unit usaha --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Unit Usaha" title="Lorem ipsum dolor sit" center>{{ $lorem }}</x-web.section-title>
        <div data-reveal-stagger class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-3">
            @foreach ($companies as $company)
                <div class="border border-black-soft/10 border-t-4 border-t-black-soft bg-white p-5 text-center">
                    {{-- Ganti isi kotak ini dengan <img src="..." alt="Logo {{ $company['name'] }}" class="size-full object-contain"> bila logo tersedia. --}}
                    <div role="img" aria-label="Logo {{ $company['name'] }}" class="mx-auto mb-4 flex size-16 items-center justify-center border border-dashed border-black-soft/20 bg-gray-tint text-black-soft/30">
                        <x-ui.icon name="image" class="size-6" />
                    </div>
                    <p class="text-sm font-bold text-black-soft">{{ $company['name'] }}</p>
                    <p class="mt-1 text-xs text-muted">{{ $company['sector'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Sejarah --}}
<section class="py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Sejarah" title="Lorem ipsum dolor sit" center />
        <ol data-reveal-stagger class="mx-auto mt-12 max-w-3xl border-l-2 border-black-soft/15">
            @foreach (['0000', '0000', '0000', '0000'] as $year)
                <li class="relative pb-10 pl-8 last:pb-0">
                    <span class="absolute -left-[7px] top-1.5 size-3 bg-brand-bright" aria-hidden="true"></span>
                    <p class="font-display text-xl font-black text-black-soft">{{ $year }}</p>
                    <p class="mt-2 text-sm leading-7 text-muted">{{ $lorem }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Nilai --}}
<section class="relative isolate overflow-hidden bg-black-soft py-20 text-white sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Nilai Kami" title="Lorem ipsum dolor sit" invert center />
        <div data-reveal-stagger class="mt-12 grid gap-px bg-white/10 sm:grid-cols-3">
            @foreach ($values as $value)
                <div class="bg-black-soft p-8 text-center">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-full border border-brand-bright/50 text-brand-bright"><x-ui.icon :name="$value['icon']" class="size-6" /></span>
                    <h3 class="mt-6 text-lg font-bold">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-white/65">{{ \Illuminate\Support\Str::limit($lorem, 70) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Struktur grup. Garis memakai border (bukan bg + translate) agar tajam dan seragam di semua zoom layar. --}}
<section id="manajemen" class="py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Struktur Grup" title="Lorem ipsum dolor sit" center>{{ $lorem }}</x-web.section-title>
        <div data-reveal class="mx-auto mt-12 max-w-4xl">
            <div class="mx-auto w-fit rounded-sm border border-black-soft/10 bg-white px-8 py-4 text-center shadow-sm">
                <p class="font-display text-lg font-black text-black-soft">{{ $brand['name'] }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">Holding</p>
            </div>
            <span class="mx-auto block h-8 w-0 border-l border-black-soft/25" aria-hidden="true"></span>
            <div class="hidden h-0 border-t border-black-soft/25 md:mx-[calc((100%-2.5rem)/12)] md:block" aria-hidden="true"></div>
            <div class="grid grid-cols-2 gap-3 md:mt-5 md:grid-cols-6 md:gap-2">
                @foreach ($companies as $company)
                    <div class="relative border border-black-soft/10 bg-gray-tint px-2 py-4 text-center md:mt-0">
                        <span class="absolute -top-[21px] left-1/2 hidden h-5 w-0 border-l border-black-soft/25 md:block" aria-hidden="true"></span>
                        <p class="text-xs font-bold leading-snug text-black-soft">{{ $company['name'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Profil pimpinan --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Pimpinan" title="Lorem ipsum dolor" />
        <div data-reveal-stagger class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($people as $person)
                <div class="group overflow-hidden rounded-sm border border-black-soft/10 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-brand/40 hover:shadow-[0_16px_32px_rgb(0_0_0/0.10)]">
                    <x-web.placeholder class="aspect-[4/5]" :label="'Foto '.$person['name']" />
                    <div class="p-6">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">{{ $person['position'] }}</p>
                        <h3 class="mt-2 text-xl font-black tracking-tight text-black-soft">{{ $person['name'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-muted">{{ \Illuminate\Support\Str::limit($lorem, 80) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
