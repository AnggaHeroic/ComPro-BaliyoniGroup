@extends('layouts.public', ['title' => 'Berita'])

@section('content')
<x-web.page-header eyebrow="Berita & Media" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        {{-- Berita utama --}}
        @php($featured = $posts[0])
        <a href="{{ route('news.show', $featured['slug']) }}" data-reveal class="group grid overflow-hidden border border-black-soft/10 border-t-4 border-t-brand bg-white transition-shadow hover:shadow-[0_16px_32px_rgb(0_0_0/0.10)] lg:grid-cols-2">
            <x-web.placeholder class="aspect-[16/10] lg:aspect-auto lg:min-h-80" :label="$featured['title']" />
            <div class="flex flex-col justify-center p-8 sm:p-10">
                <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.18em]">
                    <span class="text-brand">{{ $featured['category'] }}</span>
                    <span class="h-3 w-px bg-black-soft/20" aria-hidden="true"></span>
                    <span class="font-semibold text-muted">{{ $featured['date'] }}</span>
                </div>
                <h2 class="mt-4 text-2xl font-black leading-tight tracking-tight text-black-soft transition-colors group-hover:text-brand sm:text-3xl">{{ $featured['title'] }}</h2>
                <p class="mt-4 text-base leading-relaxed text-muted">{{ $lorem }}</p>
                <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-black-soft transition-colors group-hover:text-brand">
                    Baca selengkapnya <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                </span>
            </div>
        </a>

        <div data-reveal-stagger class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (array_slice($posts, 1) as $post)
                <x-web.news-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
