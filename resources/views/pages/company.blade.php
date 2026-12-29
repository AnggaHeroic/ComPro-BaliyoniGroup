@extends('layouts.public', ['title' => $company['name']])

@section('content')
@php
    // Website bersifat opsional: bagian terkait hanya tampil jika unit usaha punya website.
    $website = $company['website'] ?? null;
@endphp
<x-web.page-header :eyebrow="$company['sector']" :title="$company['name']" :image="$company['image'] ?? null" compact>
    {{ $lorem }}
    {{-- AREA LOGO UNIT USAHA (placeholder): lingkaran putih agar logo berwarna tetap terlihat (sama dengan kartu unit usaha). Ganti kotak "Logo" dengan <img class="size-full object-contain"> bila tersedia; lingkaran sudah overflow-hidden. --}}
    <x-slot:logo>
        <div role="img" aria-label="Logo {{ $company['name'] }}" class="flex size-32 items-center justify-center overflow-hidden rounded-full bg-white p-4 shadow-sm ring-4 ring-white/15 sm:size-36 lg:size-40">
            <span class="flex size-full items-center justify-center rounded-full border border-dashed border-black-soft/30 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-muted">Logo</span>
        </div>
    </x-slot:logo>
</x-web.page-header>

{{-- Ringkasan unit usaha. Detail lengkap ada di website masing-masing unit usaha (data dapat diambil via API nanti). --}}
<section class="py-16 sm:py-24">
    <div class="container-site grid gap-10 lg:grid-cols-3 lg:gap-16">
        <div class="lg:col-span-2">
            <div data-reveal class="flex items-center gap-4">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-sm bg-gray-tint text-brand">
                    <x-ui.icon name="info" class="size-7" />
                </span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Ringkasan</p>
                    <h2 class="text-2xl font-black tracking-tight text-black-soft">Tentang {{ $company['name'] }}</h2>
                </div>
            </div>
            {{-- Deskripsi ringkas, patokan sekitar 3 paragraf. --}}
            <div data-reveal class="mt-6 space-y-4 text-base leading-relaxed text-muted">
                <p>{{ $lorem }}</p>
                <p>{{ $lorem }}</p>
                <p>{{ $lorem }}</p>
            </div>

            <div data-reveal-stagger class="mt-8 grid grid-cols-3 gap-2 sm:gap-4">
                @foreach ([['00+', 'Lorem ipsum'], ['00', 'Dolor sit'], ['0000', 'Amet elit']] as [$value, $label])
                    <div class="rounded-sm border border-black-soft/10 bg-white p-3 text-center shadow-sm sm:p-5">
                        <p class="text-xl font-black text-black-soft sm:text-3xl">{{ $value }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.1em] text-muted sm:text-xs">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Layanan unggulan: nantinya diambil dari API website unit usaha. Tampilkan beberapa saja (3 kartu), selengkapnya di website unit usaha. --}}
            <div class="mt-10">
                <div data-reveal class="flex items-end justify-between gap-4">
                    <h3 class="text-lg font-black tracking-tight text-black-soft">Layanan Utama</h3>
                    @if ($website)
                        <a href="{{ $website }}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand transition-colors hover:text-brand-dark">
                            Lihat semua
                            <x-ui.icon name="arrow-right" class="size-4" />
                        </a>
                    @endif
                </div>
                <div data-reveal-stagger class="mt-4 grid gap-3 sm:grid-cols-3 sm:gap-4">
                    @foreach (['Lorem ipsum dolor', 'Consectetur adipiscing', 'Sed do eiusmod'] as $service)
                        <div class="flex overflow-hidden rounded-sm border border-black-soft/10 bg-white shadow-sm sm:flex-col">
                            <x-web.placeholder class="w-28 shrink-0 sm:aspect-[4/3] sm:w-full" :label="$service" />
                            <div class="p-3 sm:p-4">
                                <p class="text-sm font-bold leading-snug text-black-soft">{{ $service }}</p>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-muted sm:line-clamp-3 sm:text-[13px]">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside data-reveal class="h-fit rounded-sm border border-black-soft/10 bg-white p-6 shadow-sm sm:p-8 lg:sticky lg:top-28">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Informasi</p>
            <dl class="mt-6 space-y-5 text-sm">
                @foreach (['Bidang Usaha' => $company['sector'], 'Berdiri' => '0000', 'Lokasi' => $brand['city'], 'Telepon' => $company['phone'], 'Email' => $company['email']] as $label => $value)
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">{{ $label }}</dt>
                        <dd class="mt-1 break-words font-semibold text-black-soft">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            @if ($website)
                <x-ui.button :href="$website" target="_blank" rel="noopener noreferrer" class="mt-8 w-full">
                    Kunjungi Website
                    <x-ui.icon name="arrow-right" class="size-4" />
                </x-ui.button>
            @endif
            <x-ui.button :href="route('contact')" variant="outline" @class(['w-full', 'mt-3' => $website, 'mt-8' => ! $website])>Hubungi Kami</x-ui.button>
        </aside>
    </div>
</section>

<section class="bg-gray-tint py-16 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Unit Usaha Lainnya" title="Lorem ipsum dolor" />
        <div data-reveal-stagger class="mt-10 grid gap-3 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            {{-- Mulai dari unit sesudah unit ini lalu berputar, agar semua unit kebagian tampil. --}}
            @php($index = collect($companies)->search(fn ($item) => $item['slug'] === $company['slug']))
            @foreach (collect($companies)->slice($index + 1)->concat(collect($companies)->take($index))->take(3) as $other)
                <x-web.company-card :company="$other" />
            @endforeach
        </div>
    </div>
</section>
@endsection
