@extends('layouts.public', ['title' => $project['title']])

@section('content')
<x-web.page-header :eyebrow="$unit['name'].' · '.$project['year']" :title="$project['title']">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24">
    <div class="container-site grid gap-12 lg:grid-cols-3 lg:gap-16">
        <div class="lg:col-span-2">
            <x-web.placeholder class="rounded-sm aspect-[16/9]" :label="$project['title']" />
            <div data-reveal class="mt-10">
                <h2 class="text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit amet</h2>
                <span class="mt-4 block h-0.5 w-10 bg-brand-bright" aria-hidden="true"></span>
                <p class="mt-5 text-base leading-relaxed text-muted">{{ $lorem }}</p>
                <p class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
            </div>
            <div data-reveal-stagger class="mt-8 grid grid-cols-3 gap-2 sm:mt-10 sm:gap-4">
                @foreach ([1, 2, 3] as $n)
                    <x-web.placeholder class="rounded-sm aspect-square" :label="'Galeri '.$n" />
                @endforeach
            </div>
        </div>

        <aside data-reveal class="h-fit rounded-sm border border-black-soft/10 bg-white shadow-sm p-8">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Detail Proyek</p>
            <dl class="mt-6 space-y-5 text-sm">
                @foreach (['Unit Usaha' => $unit['name'], 'Tahun' => $project['year'], 'Klien' => 'Lorem Ipsum', 'Lokasi' => $brand['city']] as $label => $value)
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">{{ $label }}</dt>
                        <dd class="mt-1 font-semibold text-black-soft">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <x-ui.button :href="route('portfolio')" variant="dark" class="mt-8 w-full">Semua Portofolio</x-ui.button>
        </aside>
    </div>
</section>

<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Portofolio Lainnya" title="Lorem ipsum dolor" />
        <div data-reveal-stagger class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($others as $other)
                <x-web.project-card :project="$other" :unit-name="collect($companies)->firstWhere('slug', $other['unit'])['name']" />
            @endforeach
        </div>
    </div>
</section>
@endsection
