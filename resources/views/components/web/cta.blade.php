<section class="relative isolate overflow-hidden bg-black-deep">
    <div class="container-site">
        <div data-reveal class="flex flex-col gap-8 py-16 sm:py-20 lg:flex-row lg:items-center lg:justify-between lg:py-14">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-bright">Lorem Ipsum</p>
                <h2 class="mt-4 text-3xl font-black leading-[1.05] tracking-tight text-white sm:text-4xl lg:text-5xl">Lorem ipsum dolor sit amet consectetur</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-white/70 sm:text-base sm:leading-8">{{ $lorem }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:shrink-0">
                <x-ui.button :href="route('contact')">
                    Hubungi Kami
                    <x-ui.icon name="arrow-right" class="size-4" />
                </x-ui.button>
                <x-ui.button :href="route('companies')" variant="outline-light">Lihat Unit Usaha</x-ui.button>
            </div>
        </div>
    </div>
</section>
