@extends('layouts.public', ['title' => 'Karier'])

@section('content')
<x-web.page-header eyebrow="Karier" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Mengapa Bergabung" title="Lorem ipsum dolor sit" center>{{ $lorem }}</x-web.section-title>
        <div data-reveal-stagger class="mt-12 grid gap-6 sm:grid-cols-3">
            @foreach ([['layers', 'Lorem Ipsum'], ['shield', 'Dolor Sit'], ['briefcase', 'Amet Elit']] as [$icon, $title])
                <div class="rounded-sm border border-black-soft/10 bg-white shadow-sm p-8 text-center">
                    <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon :name="$icon" class="size-5" /></span>
                    <h3 class="mt-5 text-lg font-black text-black-soft">{{ $title }}</h3>
                    <p class="mt-3 text-sm leading-7 text-muted">{{ \Illuminate\Support\Str::limit($lorem, 80) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Lowongan" title="Lorem ipsum dolor" />
        <ul data-reveal-stagger class="mt-10 divide-y divide-black-soft/10 overflow-hidden rounded-sm border border-black-soft/10 bg-white shadow-sm">
            @foreach ($jobs as $job)
                <li>
                    <a href="{{ route('contact') }}" class="group flex flex-col gap-4 p-6 transition-colors hover:bg-gray-tint sm:flex-row sm:items-center sm:justify-between sm:p-8">
                        <div>
                            <h3 class="text-lg font-black tracking-tight text-black-soft transition-colors group-hover:text-brand">{{ $job['title'] }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $job['company'] }}</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-bold uppercase tracking-[0.14em]">
                                <span class="bg-black-soft px-2.5 py-1 text-white">{{ $job['type'] }}</span>
                                <span class="border border-black-soft/20 px-2.5 py-1 text-muted">{{ $job['location'] }}</span>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-black-soft transition-colors group-hover:text-brand">
                            Lamar
                            <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<x-web.cta />
@endsection
