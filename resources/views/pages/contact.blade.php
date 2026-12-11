@extends('layouts.public', ['title' => 'Kontak'])

@section('content')
<x-web.page-header eyebrow="Kontak" title="Lorem ipsum dolor sit amet">{{ $lorem }}</x-web.page-header>

<section class="py-20 sm:py-24">
    <div class="container-site grid gap-12 lg:grid-cols-5 lg:gap-16">
        <div data-reveal class="space-y-6 lg:col-span-2">
            @foreach ([['phone', 'Telepon', 'Telp. '.$contact['phone'].' / WA. '.$contact['mobile']], ['mail', 'Email', $contact['email']], ['map-pin', 'Alamat', $contact['address']]] as [$icon, $label, $text])
                <div class="flex gap-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-black-soft text-white"><x-ui.icon :name="$icon" class="size-5" /></span>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">{{ $label }}</p>
                        <p class="mt-1 text-sm font-semibold leading-6 text-black-soft">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
            <x-web.placeholder class="rounded-sm aspect-[4/3]" label="Peta lokasi" />
        </div>

        {{-- Form tampilan saja (mockup), belum terhubung ke backend. --}}
        <form data-reveal onsubmit="return false" class="rounded-sm border border-black-soft/10 bg-white shadow-sm p-6 sm:p-10 lg:col-span-3">
            <h2 class="text-2xl font-black tracking-tight text-black-soft">Lorem ipsum dolor sit</h2>
            <div class="mt-8 grid gap-5 sm:grid-cols-2">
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
@endsection
