{{-- Props: project (slug, title, unit, year), unitName. Default rasio 4:3 (ubah lewat prop ratio); beri class "h-full aspect-auto" agar mengisi sel grid. --}}
@props(['project', 'unitName', 'ratio' => 'aspect-[4/3]'])
<a href="{{ route('portfolio.show', $project['slug']) }}" {{ $attributes->class(['group relative block overflow-hidden border border-black-soft/10 bg-black-soft', $ratio]) }}>
    <x-web.placeholder class="size-full transition-transform duration-500 group-hover:scale-105" :label="$project['title']" />
{{-- Props: project (slug, title, unit, year), unitName. --}}
@props(['project', 'unitName'])
<a href="{{ route('portfolio.show', $project['slug']) }}" class="group relative block overflow-hidden rounded-sm bg-black-soft">
    <x-web.placeholder class="aspect-[4/3] transition-transform duration-500 group-hover:scale-105" :label="$project['title']" />
    <span class="absolute inset-0 bg-gradient-to-t from-black-deep/90 via-black-deep/20 to-transparent" aria-hidden="true"></span>
    <span class="absolute inset-x-0 bottom-0 block border-b-4 border-transparent p-3 sm:p-5 transition-colors group-hover:border-brand-bright">
        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-brand-bright sm:text-[11px] sm:tracking-[0.2em]">{{ $unitName }} · {{ $project['year'] }}</span>
        <span class="mt-1 block text-sm font-black leading-snug sm:mt-1.5 sm:text-lg tracking-tight text-white">{{ $project['title'] }}</span>
    </span>
</a>
