@extends('layouts.public', ['title' => 'Portofolio'])

@section('content')
<x-web.page-header eyebrow="Portofolio" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24" x-data="{ unit: 'all' }">
    <div class="container-site">
        {{-- Filter per unit usaha (tanpa muat ulang halaman). Ponsel: dropdown buatan sendiri (daftar muncul di dalam halaman, bukan pemilih bawaan browser). --}}
        <div data-reveal class="relative sm:hidden" x-data="{ open: false, names: @js(collect($companies)->pluck('name', 'slug')) }"
             @click.outside="open = false" @keydown.escape="open = false">
            <p id="filter-unit-label" class="mb-2 text-[11px] font-bold uppercase tracking-[0.2em] text-brand">Filter unit usaha</p>
            <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="listbox" aria-labelledby="filter-unit-label"
                    class="flex w-full items-center justify-between rounded-sm border border-black-soft/20 bg-white px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.14em] text-black-soft"
                    :class="open ? 'border-brand' : ''">
                <span x-text="unit === 'all' ? 'Semua' : names[unit]">Semua</span>
                <svg class="size-4 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <ul x-show="open" x-cloak role="listbox" aria-labelledby="filter-unit-label"
                class="absolute inset-x-0 z-20 mt-1 overflow-hidden rounded-sm border border-black-soft/20 bg-white shadow-[0_12px_24px_rgb(0_0_0/0.12)]">
                <li role="option" :aria-selected="unit === 'all'">
                    <button type="button" @click="unit = 'all'; open = false"
                            :class="unit === 'all' ? 'bg-black-soft text-white' : 'text-black-soft hover:bg-gray-tint'"
                            class="block w-full px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.14em]">Semua</button>
                </li>
                @foreach ($companies as $company)
                    <li role="option" :aria-selected="unit === '{{ $company['slug'] }}'">
                        <button type="button" @click="unit = '{{ $company['slug'] }}'; open = false"
                                :class="unit === '{{ $company['slug'] }}' ? 'bg-black-soft text-white' : 'text-black-soft hover:bg-gray-tint'"
                                class="block w-full px-4 py-3 text-left text-xs font-bold uppercase tracking-[0.14em]">{{ $company['name'] }}</button>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Tablet & laptop: deretan tombol. --}}
        <div data-reveal class="hidden flex-wrap gap-2 sm:flex">
            <button type="button" @click="unit = 'all'" :aria-pressed="unit === 'all'"
                    :class="unit === 'all' ? 'border-black-soft bg-black-soft text-white' : 'border-black-soft/20 text-black-soft hover:border-brand hover:text-brand'"
                    class="rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition-colors">Semua</button>
            @foreach ($companies as $company)
                <button type="button" @click="unit = '{{ $company['slug'] }}'" :aria-pressed="unit === '{{ $company['slug'] }}'"
                        :class="unit === '{{ $company['slug'] }}' ? 'border-black-soft bg-black-soft text-white' : 'border-black-soft/20 text-black-soft hover:border-brand hover:text-brand'"
                        class="rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition-colors">{{ $company['name'] }}</button>
            @endforeach
        </div>

        {{-- Mobile/tablet: 2 kolom via flex-wrap; jumlah ganjil (termasuk setelah filter) membuat kartu terakhir berada di tengah. Desktop: bento grid. Mode "Semua" memakai ukuran bervariasi (besar, tinggi, lebar, kecil). Saat satu unit dipilih, semua kartu sama besar dalam grid 3 kolom x 2 baris. --}}
        @php
            $spans = [1 => 'lg:col-span-2 lg:row-span-2', 4 => 'lg:row-span-2', 5 => 'lg:col-span-2', 8 => 'lg:col-span-2'];
        @endphp
        <div data-reveal-stagger class="mt-10 flex flex-wrap justify-center gap-3 sm:gap-4"
             :class="unit === 'all' ? 'lg:grid lg:grid-flow-dense lg:grid-cols-3 lg:auto-rows-[15rem]' : ''">
            @foreach ($projects as $project)
                @php($unitName = collect($companies)->firstWhere('slug', $project['unit'])['name'])
                {{-- Mode "Semua": sel grid bento. Mode unit: baris flex rata tengah, tinggi sama, sehingga 1-2 kartu tidak menempel di kiri. --}}
                <div x-show="unit === 'all' || unit === '{{ $project['unit'] }}'" class="w-[calc(50%-0.375rem)] sm:w-[calc(50%-0.5rem)]"
                     :class="unit === 'all' ? 'lg:w-auto {{ $spans[$loop->iteration] ?? '' }}' : 'lg:h-72 lg:w-[calc(33.333%-0.667rem)]'">
                    <x-web.project-card :project="$project" :unit-name="$unitName" ratio="aspect-square sm:aspect-[4/3]" class="lg:aspect-auto lg:h-full" />
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
