@extends('layouts.public', ['transparentNav' => true])

@section('content')
{{-- Hero --}}
<section class="relative isolate flex min-h-[max(100vh,100dvh)] items-center overflow-hidden bg-black-deep text-white">
    {{-- Foto latar hero (placeholder): ganti dengan <img class="absolute inset-0 -z-30 size-full object-cover"> + lapisan gelap bila foto tersedia. --}}
    {{-- SEMENTARA (uji hero): foto placeholder + lapisan gelap. Hapus dua baris di bawah dan file public/images/placeholder-hero.svg setelah pengujian. --}}
    <img src="{{ asset('images/placeholder-hero.svg') }}" alt="" class="absolute inset-0 -z-30 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 -z-20 bg-black-deep/65" aria-hidden="true"></div>
    <div class="absolute inset-x-0 top-0 -z-20 h-44 bg-linear-to-b from-black-deep/80 to-transparent" aria-hidden="true"></div>
    <div class="container-site py-28 text-center sm:py-32">
        <div data-hero class="mx-auto flex max-w-4xl flex-col items-center">
            <div class="flex items-center gap-3 sm:gap-4">
                <span class="h-0.5 w-8 bg-brand-bright sm:w-12" aria-hidden="true"></span>
                <p class="text-xs font-bold uppercase tracking-[0.25em] sm:text-sm">Lorem ipsum dolor</p>
                <span class="h-0.5 w-8 bg-brand-bright sm:w-12" aria-hidden="true"></span>
            </div>
            <h1 class="mt-6 font-black leading-[1.05] tracking-tight">
                <span class="block text-4xl sm:text-5xl lg:text-6xl">Lorem ipsum dolor <span class="text-brand-bright">sit amet</span></span>
                <span class="mt-3 block text-xl text-brand-bright sm:text-2xl lg:text-3xl">Consectetur adipiscing elit</span>
            </h1>
            <p class="mt-7 max-w-2xl text-base leading-relaxed text-white/80 sm:mt-8 sm:text-lg">{{ $lorem }}</p>
            <div class="mt-10 flex w-full flex-col justify-center gap-3 sm:w-auto sm:flex-row">
                <x-ui.button :href="route('companies')">
                    Lihat Unit Usaha
                    <x-ui.icon name="arrow-right" class="size-4" />
                </x-ui.button>
                <x-ui.button :href="route('contact')" variant="outline-light">Hubungi Kami</x-ui.button>
            </div>
        </div>
    </div>
</section>

{{-- Statistik --}}
<section class="border-b border-black-soft/10 bg-white">
    <div class="container-site">
        <dl data-reveal-stagger class="grid grid-cols-2 divide-black-soft/10 lg:grid-cols-4 lg:divide-x">
            @foreach ($stats as $stat)
                <div class="px-4 py-10 text-center sm:py-12">
                    <dt class="order-2 mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-muted">{{ $stat['label'] }}</dt>
                    <dd class="font-display text-4xl font-black tracking-tight text-black-soft sm:text-5xl">{{ $stat['value'] }}<span class="text-brand-bright">.</span></dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- Tentang singkat --}}
<section class="py-20 sm:py-24">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-reveal class="relative">
            <x-web.placeholder class="rounded-sm aspect-[4/3]" label="Foto tentang kami" />
        </div>
        <div>
            <x-web.section-title eyebrow="Tentang Kami" title="Lorem ipsum dolor sit amet consectetur">{{ $lorem }}</x-web.section-title>
            <p data-reveal class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
            <div data-reveal class="mt-8">
                <x-ui.button :href="route('about')" variant="dark">
                    Selengkapnya
                    <x-ui.icon name="arrow-right" class="size-4" />
                </x-ui.button>
            </div>
        </div>
    </div>
</section>

{{-- Unit usaha --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Unit Usaha Kami" title="Lorem ipsum dolor sit amet" center>{{ $lorem }}</x-web.section-title>
        <div data-reveal-stagger class="mt-12 grid gap-3 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            @foreach ($companies as $company)
                <x-web.company-card :company="$company" />
            @endforeach
        </div>
    </div>
</section>

{{-- Portofolio pilihan --}}
<section class="py-20 sm:py-24">
    <div class="container-site">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <x-web.section-title eyebrow="Portofolio" title="Lorem ipsum dolor sit" class="mx-0">{{ $lorem }}</x-web.section-title>
            <x-ui.button :href="route('portfolio')" variant="outline" class="shrink-0 self-start sm:self-auto">
                Lihat Semua
                <x-ui.icon name="arrow-right" class="size-4" />
            </x-ui.button>
        </div>
        <div data-reveal-stagger class="mt-12 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            @foreach ($projects as $project)
                <x-web.project-card :project="$project" :unit-name="collect($companies)->firstWhere('slug', $project['unit'])['name']" ratio="aspect-[16/9] sm:aspect-[4/3]" />
            @endforeach
        </div>
    </div>
</section>

{{-- Mitra / klien (logo placeholder) --}}
<section class="bg-gray-tint py-14 sm:py-16">
    <div class="container-site">
        <p data-reveal class="text-center text-xs font-bold uppercase tracking-[0.25em] text-muted">Dipercaya oleh</p>
        <div data-reveal-stagger class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">
            @foreach (range(1, 6) as $n)
                <div class="flex h-20 items-center justify-center rounded-sm border border-black-soft/10 bg-white text-[11px] font-bold uppercase tracking-[0.2em] text-zinc-400">Logo Mitra</div>
            @endforeach
        </div>
    </div>
</section>

{{-- Nilai --}}
<section class="relative isolate overflow-hidden bg-black-soft py-20 text-white sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Nilai Kami" title="Lorem ipsum dolor sit" invert center>{{ $lorem }}</x-web.section-title>
        <div data-reveal-stagger class="mt-12 grid gap-px bg-white/10 sm:grid-cols-3">
            @foreach ($values as $value)
                <div class="bg-black-soft p-8 text-center">
                    <span class="mx-auto flex size-14 items-center justify-center rounded-full border border-brand-bright/50 text-brand-bright">
                        <x-ui.icon :name="$value['icon']" class="size-6" />
                    </span>
                    <h3 class="mt-6 text-lg font-bold">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-white/65">{{ \Illuminate\Support\Str::limit($lorem, 70) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Berita terbaru --}}
<section class="py-20 sm:py-24">
    <div class="container-site">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <x-web.section-title eyebrow="Berita" title="Lorem ipsum dolor sit" class="mx-0">{{ $lorem }}</x-web.section-title>
            <x-ui.button :href="route('news')" variant="outline" class="shrink-0 self-start sm:self-auto">
                Lihat Semua
                <x-ui.icon name="arrow-right" class="size-4" />
            </x-ui.button>
        </div>
        <div data-reveal-stagger class="mt-12 grid gap-3 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            @foreach ($posts as $post)
                <x-web.news-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
