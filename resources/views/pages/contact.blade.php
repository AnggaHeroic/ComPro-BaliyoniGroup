@extends('layouts.public', ['title' => 'Kontak'])

@section('content')
<x-web.page-header eyebrow="Kontak" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

{{-- Informasi kontak grup + form --}}
<section class="py-20 sm:py-24">
    <div class="container-site grid gap-12 lg:grid-cols-5 lg:gap-16">
        {{-- Kartu informasi: tinggi disamakan dengan form di sebelahnya. --}}
        <div data-reveal class="flex flex-col rounded-sm border border-black-soft/10 bg-white p-6 shadow-sm sm:p-10 lg:col-span-2">
            <h2 class="text-2xl font-black tracking-tight text-black-soft">Informasi Kontak</h2>

            <div class="mt-8 divide-y divide-black-soft/10 [&>div]:py-5 [&>div:first-child]:pt-0">
                <div class="flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon name="phone" class="size-5" /></span>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Telepon</p>
                        <p class="mt-1 text-sm font-semibold leading-6 text-black-soft">Telp. {{ $contact['phone'] }}</p>
                        <p class="text-sm font-semibold leading-6 text-black-soft">WA. {{ $contact['mobile'] }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon name="mail" class="size-5" /></span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Email</p>
                        <p class="mt-1 break-all text-sm font-semibold leading-6 text-black-soft">{{ $contact['email'] }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon name="map-pin" class="size-5" /></span>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Alamat</p>
                        <p class="mt-1 text-sm font-semibold leading-6 text-black-soft">{{ $contact['address'] }}</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon name="clock" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Jam Operasional</p>
                        <dl class="mt-1 space-y-1 text-sm leading-6">
                            @foreach ($contact['hours'] as $row)
                                <div class="flex justify-between gap-4">
                                    <dt class="text-muted">{{ $row['day'] }}</dt>
                                    <dd class="font-semibold text-black-soft">{{ $row['time'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Tombol WhatsApp cepat (nomor placeholder), menempel di dasar kartu. --}}
            <x-ui.button :href="'https://wa.me/'.preg_replace('/\D/', '', $contact['mobile'])" target="_blank" rel="noopener noreferrer" variant="dark" class="mt-8 w-full lg:mt-auto">
                <x-ui.icon name="whatsapp" class="size-5" />
                Chat via WhatsApp
            </x-ui.button>
        </div>

        {{-- Form tampilan saja (mockup), belum terhubung ke backend. --}}
        <form data-reveal onsubmit="return false" class="rounded-sm border border-black-soft/10 bg-white p-6 shadow-sm sm:p-10 lg:col-span-3">
            <h2 class="text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit</h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
                <label class="block text-sm font-semibold text-black-soft sm:col-span-2">Tujuan Pesan
                    <select class="mt-2 block w-full rounded-sm border border-black-soft/20 bg-white px-4 py-3 text-sm font-normal focus:border-brand focus:outline-none">
                        <option>{{ $brand['name'] }} (Umum)</option>
                        @foreach ($companies as $company)
                            <option>{{ $company['name'] }}</option>
                        @endforeach
                    </select>
                </label>
                @foreach (['Nama', 'Email', 'Telepon', 'Subjek'] as $field)
                    <label class="block text-sm font-semibold text-black-soft">{{ $field }}
                        <input type="text" placeholder="Lorem ipsum" class="mt-2 block w-full rounded-sm border border-black-soft/20 px-4 py-3 text-sm font-normal placeholder:text-muted/60 focus:border-brand focus:outline-none">
                    </label>
                @endforeach
                <label class="block text-sm font-semibold text-black-soft sm:col-span-2">Pesan
                    <textarea rows="5" placeholder="Lorem ipsum dolor sit amet" class="mt-2 block w-full rounded-sm border border-black-soft/20 px-4 py-3 text-sm font-normal placeholder:text-muted/60 focus:border-brand focus:outline-none"></textarea>
                </label>
            </div>
            <x-ui.button type="submit" class="mt-6 w-full sm:w-auto">Kirim Pesan <x-ui.icon name="arrow-right" class="size-4" /></x-ui.button>
        </form>
    </div>
</section>

{{-- Peta (placeholder) --}}
<section class="pb-20 sm:pb-24">
    <div data-reveal class="container-site">
        <x-web.map-placeholder />
    </div>
</section>

{{-- Kontak per unit usaha --}}
<section class="bg-gray-tint py-20 sm:py-24">
    <div class="container-site">
        <x-web.section-title eyebrow="Unit Usaha" title="Hubungi unit usaha kami" center>{{ $lorem }}</x-web.section-title>
        <div data-reveal-stagger class="mt-12 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
            @foreach ($companies as $company)
                <div class="rounded-sm border border-black-soft/10 bg-white p-5 shadow-sm sm:p-6">
                    {{-- Kepala kartu: logo bulat kecil di kiri (placeholder; ganti dengan <img class="size-full object-contain">), nama dan bidang usaha di kanan. Sengaja berbeda dari kartu unit usaha di Beranda/Unit Usaha. --}}
                    <div class="flex items-center gap-4 border-b border-black-soft/10 pb-4">
                        <span role="img" aria-label="Logo {{ $company['name'] }}" class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-full border border-black-soft/10 bg-gray-tint p-1.5">
                            <span class="flex size-full items-center justify-center rounded-full border border-dashed border-black-soft/25 text-[8px] font-bold uppercase tracking-wider text-muted">Logo</span>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[11px] font-bold uppercase tracking-[0.2em] text-brand">{{ $company['sector'] }}</p>
                            <h3 class="mt-0.5 truncate text-lg font-bold tracking-tight text-black-soft">{{ $company['name'] }}</h3>
                        </div>
                    </div>
                    <ul class="mt-4 space-y-2 text-sm text-muted">
                        <li class="flex items-center gap-3"><x-ui.icon name="phone" class="size-4 shrink-0 text-brand" />{{ $company['phone'] }}</li>
                        <li class="flex items-center gap-3"><x-ui.icon name="mail" class="size-4 shrink-0 text-brand" /><span class="break-all">{{ $company['email'] }}</span></li>
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
