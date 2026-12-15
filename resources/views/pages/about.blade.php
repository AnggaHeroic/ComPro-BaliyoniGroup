@extends('layouts.public', ['title' => 'Tentang'])

@section('content')
<x-web.page-header eyebrow="Tentang Kami" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

{{-- Profil --}}
<section class="py-20 sm:py-24">
    <div class="container-site grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal>
            <x-web.placeholder class="aspect-[4/3]" label="Foto profil perusahaan" />
        </div>
        <x-web.section-title eyebrow="Profil" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.section-title>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site grid gap-6 md:grid-cols-2">
        @foreach (['Visi', 'Misi'] as $heading)
            <div data-reveal class="border border-t-4 border-black-soft/10 border-t-brand bg-white p-8 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand">{{ $heading }}</p>
                <h3 class="mt-3 text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit amet</h3>
                <p class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Perusahaan holding --}}
<section id="manajemen" class="py-20 sm:py-24">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal>
            <x-web.placeholder class="aspect-[4/3]" label="Logo {{ $brand['name'] }}" />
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

<x-web.cta />
@endsection
