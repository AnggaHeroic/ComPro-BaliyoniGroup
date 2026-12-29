@extends('layouts.public', ['title' => $project['title']])

@section('content')
<x-web.page-header :eyebrow="$unit['name'].' · '.$project['year']" :title="$project['title']">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24">
    <div class="container-site grid gap-12 lg:grid-cols-3 lg:gap-16">
        {{-- Kiri: galeri (gambar utama + thumbnail) dan deskripsi. --}}
        <div class="lg:col-span-2">
            {{-- Ganti placeholder dengan <img> bila foto proyek tersedia (jumlah gambar = isi $images). --}}
            @php($images = [1, 2, 3, 4])
            <div x-data="{ active: 0 }">
                <div class="relative">
                    @foreach ($images as $i => $n)
                        <div x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif>
                            <x-web.placeholder class="rounded-sm aspect-[16/9]" :label="$project['title'].' - gambar '.$n" />
                        </div>
                    @endforeach
                    <span class="absolute bottom-3 right-3 bg-black-soft/80 px-3 py-1 text-xs font-bold tracking-[0.1em] text-white" x-text="(active + 1) + ' / {{ count($images) }}'">1 / {{ count($images) }}</span>
                </div>
                <div class="mt-3 grid grid-cols-4 gap-2 sm:gap-3">
                    @foreach ($images as $i => $n)
                        <button type="button" @click="active = {{ $i }}" :aria-current="active === {{ $i }}" aria-label="Tampilkan gambar {{ $n }}"
                                :class="active === {{ $i }} ? 'ring-2 ring-brand ring-offset-2' : 'opacity-60 hover:opacity-100'"
                                class="block rounded-sm transition-opacity">
                            <x-web.placeholder class="rounded-sm aspect-[4/3]" :label="'Gambar '.$n" />
                        </button>
                    @endforeach
                </div>
            </div>

            <div data-reveal class="mt-10">
                <h2 class="text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit amet</h2>
                <span class="mt-4 block h-0.5 w-10 bg-brand-bright" aria-hidden="true"></span>
                <p class="mt-5 text-base leading-relaxed text-muted">{{ $lorem }}</p>
                <p class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
            </div>
        </div>

        {{-- Kanan: detail proyek, lalu 3 proyek lain. --}}
        <div class="space-y-10">
            <aside data-reveal class="rounded-sm border border-black-soft/10 bg-white shadow-sm p-8">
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

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Proyek Lainnya</p>
                <div data-reveal-stagger class="mt-4 grid gap-4 md:grid-cols-3 lg:grid-cols-1">
                    @foreach ($others as $other)
                        <x-web.project-card :project="$other" :unit-name="collect($companies)->firstWhere('slug', $other['unit'])['name']" ratio="aspect-[16/9] md:aspect-[4/3] lg:aspect-[16/9]" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
