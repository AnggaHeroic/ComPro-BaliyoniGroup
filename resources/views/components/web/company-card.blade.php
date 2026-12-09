{{-- Props: company (slug, name, sector, icon). --}}
@props(['company'])
<a href="{{ route('companies.show', $company['slug']) }}" class="group flex flex-col border border-black-soft/10 border-t-4 border-t-black-soft bg-white transition-all duration-300 hover:-translate-y-1 hover:border-t-brand hover:shadow-[0_16px_32px_rgb(0_0_0/0.10)]">
    <x-web.placeholder class="aspect-[16/10]" :label="$company['name']" />
    <div class="flex flex-1 flex-col p-6">
        <span class="flex size-11 items-center justify-center rounded-full bg-black-soft text-white transition-colors group-hover:bg-brand">
            <x-ui.icon :name="$company['icon']" class="size-5" />
        </span>
        <p class="mt-5 text-[11px] font-bold uppercase tracking-[0.2em] text-brand">{{ $company['sector'] }}</p>
        <h3 class="mt-2 text-xl font-black tracking-tight text-black-soft">{{ $company['name'] }}</h3>
        <p class="mt-3 flex-1 text-sm leading-7 text-muted">{{ \Illuminate\Support\Str::limit(config('baliyoni.lorem'), 90) }}</p>
        <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-black-soft transition-colors group-hover:text-brand">
            Selengkapnya
            <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>
</a>
