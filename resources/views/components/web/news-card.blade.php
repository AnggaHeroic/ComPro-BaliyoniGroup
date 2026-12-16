{{-- Props: post (slug, title, category, date). Di ponsel berupa baris ringkas (gambar kiri), mulai sm berupa kartu. --}}
@props(['post'])
<a href="{{ route('news.show', $post['slug']) }}" class="group flex overflow-hidden rounded-sm border border-black-soft/10 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-brand/40 hover:shadow-[0_16px_32px_rgb(0_0_0/0.10)] sm:flex-col">
    <x-web.placeholder class="w-28 shrink-0 sm:aspect-[16/10] sm:w-auto" :label="$post['title']" />
    <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-6">
        <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.18em]">
            <span class="text-brand">{{ $post['category'] }}</span>
            <span class="h-3 w-px bg-black-soft/20" aria-hidden="true"></span>
            <span class="font-semibold text-muted">{{ $post['date'] }}</span>
        </div>
        <h3 class="mt-2 text-base sm:mt-3 sm:text-lg font-bold leading-snug tracking-tight text-black-soft transition-colors group-hover:text-brand">{{ $post['title'] }}</h3>
        <p class="mt-3 hidden flex-1 text-sm leading-7 text-muted sm:block">{{ \Illuminate\Support\Str::limit(config('baliyoni.lorem'), 90) }}</p>
        <span class="mt-3 inline-flex sm:mt-5 items-center gap-2 text-sm font-semibold text-black-soft transition-colors group-hover:text-brand">
            Baca selengkapnya
            <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>
</a>
