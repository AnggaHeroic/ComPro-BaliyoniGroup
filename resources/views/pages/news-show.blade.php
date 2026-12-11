@extends('layouts.public', ['title' => $post['title']])

@section('content')
<x-web.page-header :eyebrow="$post['category'].' · '.$post['date']" :title="$post['title']" />

<article class="py-16 sm:py-20">
    <div class="container-site">
        <div class="mx-auto max-w-3xl">
            <x-web.placeholder class="rounded-sm aspect-[16/9]" :label="$post['title']" />
            <div data-reveal class="mt-10 space-y-5 text-base leading-8 text-muted">
                <p>{{ $lorem }}</p>
                <p>{{ $lorem }} {{ $lorem }}</p>
                <blockquote class="border-l-4 border-brand-bright bg-gray-tint px-6 py-5 font-display text-lg font-bold leading-relaxed text-black-soft">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</blockquote>
                <p>{{ $lorem }}</p>
            </div>
            <a href="{{ route('news') }}" class="group mt-10 inline-flex items-center gap-2 text-sm font-semibold text-black-soft transition-colors hover:text-brand">
                <x-ui.icon name="arrow-right" class="size-4 rotate-180 transition-transform group-hover:-translate-x-1" />
                Kembali ke Berita
            </a>
        </div>
    </div>
</article>

<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Berita Lainnya" title="Lorem ipsum dolor" />
        <div data-reveal-stagger class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($others as $other)
                <x-web.news-card :post="$other" />
            @endforeach
        </div>
    </div>
</section>
@endsection
