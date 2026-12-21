{{-- Footer hitam pekat dengan garis merah di atas. Layout diadaptasi dari PT Baliyoni Saguna; isi masih placeholder. --}}
<footer class="border-t-4 border-brand bg-black-deep text-white/70">
    <div class="container-site grid grid-cols-2 gap-x-6 gap-y-10 py-12 sm:gap-x-10 sm:gap-y-12 sm:py-16 lg:grid-cols-12 lg:gap-16">
        <div class="col-span-2 lg:col-span-4">
            <div class="flex items-center gap-3">
                <x-web.logo size="size-14" />
                <x-web.wordmark tone="light" size="lg" />
            </div>
            <p class="mt-6 max-w-md text-sm leading-7">{{ $brand['description'] }}</p>
        </div>

        <nav aria-label="Navigasi footer" class="lg:col-span-2">
            <h2 class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-white">Navigasi</h2>
            <span class="mt-3 block h-0.5 w-8 bg-brand-bright" aria-hidden="true"></span>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach (array_merge($navigation, config('baliyoni.footer_links')) as $item)
                    <li><a href="{{ route($item['route']) }}" class="transition-colors hover:text-white hover:underline hover:decoration-brand-bright hover:underline-offset-4">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-label="Unit Usaha" class="lg:col-span-3">
            <h2 class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-white">Unit Usaha</h2>
            <span class="mt-3 block h-0.5 w-8 bg-brand-bright" aria-hidden="true"></span>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ($companies as $company)
                    <li><a href="{{ route('companies.show', $company['slug']) }}" class="transition-colors hover:text-white hover:underline hover:decoration-brand-bright hover:underline-offset-4">{{ $company['name'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="col-span-2 lg:col-span-3">
            <h2 class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-white">Kontak</h2>
            <span class="mt-3 block h-0.5 w-8 bg-brand-bright" aria-hidden="true"></span>
            <address class="mt-5 space-y-4 text-sm not-italic">
                <div class="flex items-center gap-3">
                    <x-ui.icon name="phone" class="size-4 shrink-0 text-brand-bright" />
                    <div class="space-y-0.5">
                        <span class="block">Telp. {{ $contact['phone'] }}</span>
                        <span class="block">WA. {{ $contact['mobile'] }}</span>
                    </div>
                </div>
                <div class="flex gap-3">
                    <x-ui.icon name="mail" class="mt-0.5 size-4 shrink-0 text-brand-bright" />
                    <span class="break-all">{{ $contact['email'] }}</span>
                </div>
                <div class="flex gap-3">
                    <x-ui.icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand-bright" />
                    <span class="leading-6">{{ $contact['address'] }}</span>
                </div>
            </address>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-1 py-6 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $brand['name'] }}. Hak cipta dilindungi.</p>
            <p>{{ $brand['city'] }}</p>
        </div>
    </div>
</footer>
