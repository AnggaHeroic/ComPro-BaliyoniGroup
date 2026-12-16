{{-- Pengganti peta (mockup): latar bergaris, jalan, pin, dan kartu alamat. Ganti dengan <iframe> Google Maps bila alamat resmi sudah ada. --}}
<div role="img" aria-label="Peta lokasi (placeholder)" {{ $attributes->class('relative isolate h-72 overflow-hidden rounded-sm border border-black-soft/10 bg-zinc-100 sm:h-96') }}>
    <span class="absolute inset-0 -z-10 bg-[linear-gradient(rgb(0_0_0/0.05)_1px,transparent_1px),linear-gradient(90deg,rgb(0_0_0/0.05)_1px,transparent_1px)] bg-[size:40px_40px]" aria-hidden="true"></span>
    <span class="absolute -left-10 top-1/3 -z-10 h-3 w-[120%] -rotate-6 bg-white" aria-hidden="true"></span>
    <span class="absolute -top-10 left-1/3 -z-10 h-[130%] w-3 rotate-12 bg-white" aria-hidden="true"></span>
    <span class="absolute -left-10 bottom-1/4 -z-10 h-2 w-[120%] rotate-3 bg-white" aria-hidden="true"></span>

    <div class="absolute inset-0 flex items-start justify-center pt-12 sm:items-center sm:pt-0">
        <span class="flex size-12 items-center justify-center rounded-full bg-brand text-white shadow-lg ring-8 ring-brand/20">
            <x-ui.icon name="map-pin" class="size-6" />
        </span>
    </div>

    <div class="absolute inset-x-4 bottom-4 rounded-sm border border-black-soft/10 bg-white p-4 shadow-sm sm:right-auto sm:max-w-xs">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">Kantor {{ $brand['name'] }}</p>
        <p class="mt-1.5 text-sm font-semibold leading-6 text-black-soft">{{ $contact['address'] }}</p>
        <span class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-muted">
            Buka di Google Maps
            <x-ui.icon name="arrow-right" class="size-4" />
        </span>
    </div>
</div>
