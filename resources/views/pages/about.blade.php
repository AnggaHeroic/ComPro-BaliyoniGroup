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
<section class="py-24 sm:py-28">
    <div class="container-site">
        <x-web.section-title eyebrow="Sejarah" title="Lorem ipsum dolor sit" center />
        {{-- Mobile: satu garis di kiri. Desktop (md+): garis di tengah, item bergantian kiri-kanan. --}}
        <ol data-reveal-stagger class="relative mx-auto mt-14 max-w-4xl sm:mt-16">
            <span class="absolute bottom-2 left-1.5 top-2 w-0.5 bg-black-soft/10 md:left-1/2 md:-translate-x-1/2" aria-hidden="true"></span>
            @foreach (['0000', '0000', '0000', '0000'] as $year)
                <li class="relative pb-12 pl-10 last:pb-0 md:w-1/2 sm:pb-16 {{ $loop->odd ? 'md:pl-0 md:pr-14' : 'md:ml-auto md:pl-14' }}">
                    <span class="absolute -left-[0.0625rem] top-3 size-3.5 rounded-full bg-brand-bright ring-4 ring-white {{ $loop->odd ? 'md:left-auto md:-right-[0.4375rem]' : 'md:-left-[0.4375rem]' }}" aria-hidden="true"></span>
                    <div class="{{ $loop->odd ? 'md:text-right' : '' }}">
                        <p class="font-display text-4xl font-black leading-none tracking-tight text-black-soft sm:text-5xl">{{ $year }}</p>
                        <span class="mt-4 block h-0.5 w-10 bg-brand-bright {{ $loop->odd ? 'md:ml-auto' : '' }}" aria-hidden="true"></span>
                        <p class="mt-4 text-sm leading-7 text-muted sm:text-base sm:leading-8">{{ $lorem }}</p>
                    </div>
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
        {{-- Mobile (< md): batang tengah, unit 2 kolom (kiri-kanan) dengan cabang pendek ke batang; jumlah ganjil: unit terakhir di tengah tepat di bawah batang. Tiap baris dibungkus "md:contents" agar di desktop (md+) semua unit kembali menjadi satu grid 6 kolom dengan garis datar di atasnya. --}}
        <div data-reveal class="mx-auto mt-10 max-w-4xl sm:mt-12">
            <div class="mx-auto w-fit rounded-sm border border-black-soft/10 bg-white px-8 py-4 text-center shadow-sm">
                <p class="font-display text-lg font-black text-black-soft">{{ $brand['name'] }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">Holding</p>
            </div>
            <span class="relative block h-5 md:hidden" aria-hidden="true"><span class="absolute inset-y-0 left-1/2 w-0 border-l border-black-soft/25"></span></span>
            <span class="mx-auto hidden h-8 w-0 border-l border-black-soft/25 md:block" aria-hidden="true"></span>
            <div class="hidden h-0 border-t border-black-soft/25 md:mx-[calc((100%-2.5rem)/12)] md:block" aria-hidden="true"></div>
            <div class="flex flex-col gap-3 md:mt-5 md:grid md:grid-cols-6 md:gap-2">
                @foreach (collect($companies)->chunk(2) as $row)
                    @php($single = $row->count() === 1)
                    <div @class(['relative md:contents', 'grid grid-cols-2 gap-x-8' => ! $single, 'flex justify-center' => $single])>
                        {{-- Batang tengah per baris: dari celah baris sebelumnya sampai tepi bawah baris (baris tunggal: berhenti di tepi atas kotak; baris genap terakhir: berhenti di cabang). --}}
                        <span @class(['absolute left-1/2 -top-3 w-0 border-l border-black-soft/25 md:hidden', 'h-3' => $single, 'h-[calc(50%+0.75rem)]' => ! $single && $loop->last, 'h-[calc(100%+0.75rem)]' => ! $single && ! $loop->last]) aria-hidden="true"></span>
                        @foreach ($row as $company)
                            <div @class(['relative border border-black-soft/10 bg-gray-tint px-3 py-3.5 text-center md:px-2 md:py-4', 'w-[calc(50%-1rem)] md:w-auto' => $single])>
                                @unless ($single)
                                    <span @class(['absolute top-1/2 h-0 w-4 border-t border-black-soft/25 md:hidden', '-right-4' => $loop->first, '-left-4' => ! $loop->first]) aria-hidden="true"></span>
                                @endunless
                                <span class="absolute -top-[21px] left-1/2 hidden h-5 w-0 border-l border-black-soft/25 md:block" aria-hidden="true"></span>
                                <p class="text-sm font-bold leading-snug text-black-soft md:text-xs">{{ $company['name'] }}</p>
                            </div>
                        @endforeach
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
        {{-- Flex-wrap + justify-center: jika jumlahnya ganjil, baris terakhir berada di tengah. Foto bulat, teks rata tengah. 2 kolom (mobile), 3 kolom (desktop). --}}
        <div data-reveal-stagger class="mt-10 flex flex-wrap justify-center gap-x-4 gap-y-10 sm:mt-14 sm:gap-x-8 sm:gap-y-14">
            @foreach ($people as $person)
                <div class="group w-[calc(50%-0.5rem)] text-center sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.34rem)]">
                    <div class="mx-auto w-full max-w-[16rem] rounded-full border-4 border-white shadow-[0_8px_24px_rgb(0_0_0/0.10)] ring-1 ring-black-soft/10 transition-all duration-300 group-hover:-translate-y-1 group-hover:ring-brand/60 group-hover:shadow-[0_16px_32px_rgb(0_0_0/0.14)]">
                        <x-web.placeholder class="aspect-square rounded-full" :label="'Foto '.$person['name']" />
                    </div>
                    <div class="mt-4 sm:mt-6">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand sm:text-[11px] sm:tracking-[0.2em]">{{ $person['position'] }}</p>
                        <h3 class="mt-1.5 text-base font-black tracking-tight text-black-soft sm:mt-2 sm:text-xl">{{ $person['name'] }}</h3>
                        <p class="mx-auto mt-3 hidden max-w-xs text-sm leading-7 text-muted sm:block">{{ \Illuminate\Support\Str::limit($lorem, 80) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
