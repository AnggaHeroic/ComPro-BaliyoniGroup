{{-- Props: transparent (navbar transparan di atas hero). Perilaku di resources/js/navbar.js. Layout diadaptasi dari PT Baliyoni Saguna. --}}
@props(['transparent' => false])
<header x-data="navbar" data-site-header
        :data-scrolled="String(solid)" data-scrolled="false"
        @scroll.window.passive="onScroll()"
        @resize.window="onResize()"
        @keydown.escape.window="closeAll()"
        @click.outside="closeAll()"
        @focusin.window="if (! $root.contains($event.target)) closeAll()"
        @class([
            'group z-50 border-t-4 border-b transition-[background-color,border-color,box-shadow] duration-300',
            'data-[scrolled=true]:border-black-soft data-[scrolled=true]:border-b-black-soft/10 data-[scrolled=true]:bg-white data-[scrolled=true]:shadow-[0_2px_12px_rgb(0_0_0/0.08)]',
            'fixed inset-x-0 top-0 border-transparent bg-transparent' => $transparent,
            'sticky top-0 border-black-soft border-b-black-soft/10 bg-white' => ! $transparent,
        ])>
    <div class="container-site relative flex h-[4.25rem] items-center justify-between gap-4 lg:grid lg:h-20 lg:grid-cols-[1fr_auto_1fr] lg:gap-6">
        <div class="flex min-w-0 items-center gap-1 lg:gap-0">
            <button type="button" aria-controls="menu-mobile" @click="menu = true" :aria-expanded="menu" aria-expanded="false"
                    @class([
                        '-ml-2.5 inline-flex size-11 shrink-0 items-center justify-center rounded-sm transition-colors lg:hidden',
                        'text-white hover:bg-white/10 group-data-[scrolled=true]:text-black-soft group-data-[scrolled=true]:hover:bg-gray-tint' => $transparent,
                        'text-black-soft hover:bg-gray-tint' => ! $transparent,
                    ])>
                <span class="sr-only">Buka menu navigasi</span>
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>

            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 sm:gap-3" aria-label="{{ $brand['name'] }} — Beranda">
                <x-web.logo size="size-11 sm:size-12 lg:size-14" />
            </a>
        </div>

        <nav class="hidden items-center gap-9 lg:flex" aria-label="Navigasi utama">
            @foreach (collect($navigation)->reject(fn ($i) => $i['cta'] ?? false) as $item)
                @php($active = request()->routeIs(...(array) $item['match']))
                @if ($item['mega'] ?? false)
                    <x-web.nav-link :href="route($item['route'])" :active="$active" :transparent="$transparent" aria-controls="mega-unit-usaha"
                                    class="group/mega inline-flex items-center gap-1.5 after:hidden"
                                    ::aria-expanded="mega"
                                    @click="if (! canHover()) { $event.preventDefault(); toggleMega() }" @mouseenter="hoverMega()" @mouseleave="leaveMega()">
                        <span @class([
                            'relative after:absolute after:inset-x-0 after:-bottom-2.5 after:h-0.5 after:origin-left after:bg-brand-bright after:transition-transform group-hover/mega:after:scale-x-100 group-aria-expanded/mega:after:scale-x-100',
                            'after:scale-x-100' => $active,
                            'after:scale-x-0' => ! $active,
                        ])>{{ $item['label'] }}</span>
                        <svg class="size-3.5 transition-transform in-aria-expanded:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </x-web.nav-link>
                @elseif ($item['children'] ?? false)
                    {{-- Dropdown sederhana (CSS saja): terbuka saat hover atau fokus keyboard. --}}
                    <div class="group/dd relative">
                        <x-web.nav-link :href="route($item['route'])" :active="$active" :transparent="$transparent" class="inline-flex items-center gap-1.5">
                            {{ $item['label'] }}
                            <svg class="size-3.5 transition-transform group-hover/dd:rotate-180 group-focus-within/dd:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </x-web.nav-link>
                        <div class="invisible absolute left-1/2 top-full z-10 w-56 -translate-x-1/2 pt-4 opacity-0 transition-all duration-150 group-hover/dd:visible group-hover/dd:opacity-100 group-focus-within/dd:visible group-focus-within/dd:opacity-100">
                            <ul class="border border-t-2 border-black-soft/10 border-t-brand bg-white py-2 shadow-[0_16px_32px_rgb(0_0_0/0.10)]">
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ route($child['route']) }}" class="block border-l-2 border-transparent px-5 py-2.5 text-sm font-semibold text-black-soft transition-colors hover:border-brand hover:bg-gray-tint hover:text-brand">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @else
                    <x-web.nav-link :href="route($item['route'])" :active="$active" :transparent="$transparent">{{ $item['label'] }}</x-web.nav-link>
                @endif
            @endforeach
        </nav>

        <x-ui.button :href="route('contact')" :variant="$transparent ? 'primary' : 'dark'"
                     :class="'max-lg:!hidden shrink-0 justify-self-end !py-2.5 uppercase tracking-wider'.($transparent ? ' group-data-[scrolled=true]:bg-black-soft group-data-[scrolled=true]:hover:bg-brand' : '')">Kontak</x-ui.button>
    </div>

    {{-- Mega-menu desktop: daftar unit usaha. --}}
    <div id="mega-unit-usaha" x-show="mega" x-cloak x-transition.opacity.duration.150ms
         @mouseenter="hoverMega()" @mouseleave="leaveMega()" @click="if ($event.target.closest('a')) mega = false"
         class="absolute inset-x-0 top-full hidden max-h-[calc(100dvh-5rem)] overflow-y-auto border-b border-t border-black-soft/10 border-b-brand bg-white shadow-[0_16px_32px_rgb(0_0_0/0.10)] lg:block">
        <div class="container-site grid grid-cols-[15rem_1fr] gap-10 py-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand">Unit Usaha Kami</p>
                <span class="mt-3 block h-0.5 w-8 bg-brand" aria-hidden="true"></span>
                <p class="mt-4 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($lorem, 80) }}</p>
                <a href="{{ route('companies') }}" class="group mt-6 inline-flex items-center gap-2 text-sm font-semibold text-black-soft transition-colors hover:text-brand">
                    Lihat semua unit usaha
                    <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                </a>
            </div>
            <ul class="grid grid-cols-3 gap-x-6 gap-y-1">
                @foreach ($companies as $company)
                    @php($active = request()->routeIs('companies.show') && request()->route('slug') === $company['slug'])
                    <li>
                        <a href="{{ route('companies.show', $company['slug']) }}" @if ($active) aria-current="page" @endif class="group/unit flex items-center gap-3 border-l-2 border-transparent py-2 pl-3 text-black-soft transition-colors hover:border-brand aria-[current=page]:border-brand">
                            {{-- AREA LOGO UNIT USAHA (placeholder). Ganti kotak "Logo" dengan <img class="max-h-full max-w-full object-contain"> bila tersedia. --}}
                            <span role="img" aria-label="Logo {{ $company['name'] }}" class="flex size-10 shrink-0 items-center justify-center rounded-sm border border-black-soft/10 bg-white p-1">
                                <span class="flex size-full items-center justify-center rounded-[1px] border border-dashed border-black-soft/25 text-[7px] font-bold uppercase tracking-wider text-muted">Logo</span>
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate text-[0.9rem] font-semibold leading-snug transition-colors group-hover/unit:text-brand group-aria-[current=page]/unit:text-brand">{{ $company['name'] }}</span>
                                <span class="block truncate text-xs text-muted">{{ $company['sector'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Sidebar mobile. --}}
    <div x-show="menu" x-cloak @click="menu = false" aria-hidden="true"
         x-transition:enter="transition-opacity duration-300 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-black-deep/70 backdrop-blur-[2px] lg:hidden"></div>

    <nav id="menu-mobile" x-show="menu" x-cloak aria-label="Navigasi seluler"
         x-effect="document.body.classList.toggle('overflow-hidden', menu)"
         @click="if ($event.target.closest('a')) menu = false"
         x-transition:enter="transition-transform duration-300 ease-out" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition-transform duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
         class="fixed inset-y-0 left-0 isolate z-50 flex w-[85%] max-w-sm flex-col overflow-hidden border-t-4 border-brand bg-black-soft text-white shadow-[8px_0_32px_rgb(0_0_0/0.4)] lg:hidden">
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 pl-5 pr-2">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="{{ $brand['name'] }} — Beranda">
                <x-web.logo size="size-9" />
                <x-web.wordmark tone="light" class="!text-base" />
            </a>
            <button type="button" @click="menu = false" class="inline-flex size-11 shrink-0 items-center justify-center text-white/70 transition-colors hover:text-white">
                <span class="sr-only">Tutup menu navigasi</span>
                <x-ui.icon name="close" class="size-6" />
            </button>
        </div>

        <p class="shrink-0 px-5 pt-7 text-[11px] font-bold uppercase tracking-[0.25em] text-brand-bright">Menu</p>
        <ul class="flex-1 overflow-y-auto overscroll-contain pb-4 pt-3">
            @foreach ($navigation as $item)
                @php($current = request()->routeIs(...(array) $item['match']))
                <li class="border-b border-white/10" @if (($item['mega'] ?? false) || ($item['children'] ?? false)) x-data="{ open: {{ $current ? 'true' : 'false' }} }" @endif>
                    @if (($item['mega'] ?? false) || ($item['children'] ?? false))
                        <div class="flex items-center justify-between">
                            <a href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif
                               class="flex flex-1 items-center border-l-2 border-transparent py-4 pl-5 font-display text-lg font-bold tracking-tight text-white/80 transition-colors hover:text-white aria-[current=page]:border-brand-bright aria-[current=page]:bg-white/[0.06] aria-[current=page]:text-white">
                                <span>{{ $item['label'] }}</span>
                            </a>
                            <button type="button" @click="open = ! open" :aria-expanded="open" aria-expanded="false"
                                    class="mr-2 inline-flex size-11 items-center justify-center text-white/60 transition-colors hover:text-white aria-expanded:text-brand-bright">
                                <span class="sr-only">Tampilkan daftar unit usaha</span>
                                <svg class="size-4 transition-transform in-aria-expanded:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                        </div>
                        <ul x-show="open" x-cloak x-transition.opacity.duration.200ms class="mb-3 ml-5 border-l-2 border-white/15">
                            @if ($item['children'] ?? false)
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ route($child['route']) }}" class="block py-2.5 pl-5 text-sm text-white/60 transition-colors hover:text-white">{{ $child['label'] }}</a></li>
                                @endforeach
                            @else
                                @foreach ($companies as $company)
                                    <li><a href="{{ route('companies.show', $company['slug']) }}" @if (request()->routeIs('companies.show') && request()->route('slug') === $company['slug']) aria-current="page" @endif class="-ml-0.5 block border-l-2 border-transparent py-2.5 pl-5 text-sm text-white/60 transition-colors hover:text-white aria-[current=page]:border-brand-bright aria-[current=page]:bg-white/[0.06] aria-[current=page]:font-bold aria-[current=page]:text-white">{{ $company['name'] }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    @else
                        <a href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif
                           class="group flex items-center justify-between border-l-2 border-transparent py-4 pl-5 pr-5 font-display text-lg font-bold tracking-tight text-white/80 transition-colors hover:text-white aria-[current=page]:border-brand-bright aria-[current=page]:bg-white/[0.06] aria-[current=page]:text-white">
                            <span>{{ $item['label'] }}</span><x-ui.icon name="arrow-right" class="size-4 text-white/25 transition-all group-hover:translate-x-1 group-hover:text-brand-bright" />
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="shrink-0 border-t border-white/10 p-5">
            <x-ui.button :href="route('contact')" class="w-full uppercase tracking-wider">
                Hubungi Kami
                <x-ui.icon name="arrow-right" class="size-4" />
            </x-ui.button>
        </div>
    </nav>
</header>
