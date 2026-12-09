@extends('layouts.public', ['title' => 'Portofolio'])

@section('content')
<x-web.page-header eyebrow="Portofolio" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24" x-data="{ unit: 'all' }">
    <div class="container-site">
        {{-- Filter per unit usaha (tanpa muat ulang halaman). --}}
        <div data-reveal class="flex flex-wrap gap-2">
            <button type="button" @click="unit = 'all'" :aria-pressed="unit === 'all'"
                    :class="unit === 'all' ? 'border-black-soft bg-black-soft text-white' : 'border-black-soft/20 text-black-soft hover:border-brand hover:text-brand'"
                    class="border px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition-colors border-black-soft bg-black-soft text-white">Semua</button>
            @foreach ($companies as $company)
                <button type="button" @click="unit = '{{ $company['slug'] }}'" :aria-pressed="unit === '{{ $company['slug'] }}'"
                        :class="unit === '{{ $company['slug'] }}' ? 'border-black-soft bg-black-soft text-white' : 'border-black-soft/20 text-black-soft hover:border-brand hover:text-brand'"
                        class="border px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition-colors border-black-soft/20 text-black-soft hover:border-brand hover:text-brand">{{ $company['name'] }}</button>
            @endforeach
        </div>

        <div data-reveal-stagger class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @php($unitName = collect($companies)->firstWhere('slug', $project['unit'])['name'])
                <div x-show="unit === 'all' || unit === '{{ $project['unit'] }}'">
                    <x-web.project-card :project="$project" :unit-name="$unitName" />
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
