@extends('layouts.public', ['title' => 'Unit Usaha'])

@section('content')
<x-web.page-header eyebrow="Unit Usaha Kami" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <div data-reveal-stagger class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            @foreach ($companies as $company)
                <x-web.company-card :company="$company" size="medium" />
            @endforeach
        </div>
    </div>
</section>

<x-web.cta />
@endsection
