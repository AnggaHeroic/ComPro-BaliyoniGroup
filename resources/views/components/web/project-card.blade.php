{{-- Props: project (slug, title, unit, year), unitName, ratio (kelas rasio gambar). --}}
@props(['project', 'unitName', 'ratio' => 'aspect-[4/3]'])
<a href="{{ route('portfolio.show', $project['slug']) }}" class="group relative block overflow-hidden rounded-sm bg-black-soft">
    <x-web.placeholder :class="$ratio.' transition-transform duration-500 group-hover:scale-105'" :label="$project['title']" />
    <span class="absolute inset-0 bg-linear-to-t from-black-deep/95 via-black-deep/65 via-50% to-transparent" aria-hidden="true"></span>
    <span class="absolute inset-x-0 bottom-0 block border-b-4 border-transparent p-5 transition-colors group-hover:border-brand-bright">
        <span class="block text-[11px] font-bold uppercase tracking-[0.2em] text-brand-bright">{{ $unitName }} · {{ $project['year'] }}</span>
        <span class="mt-1.5 block text-lg font-black tracking-tight text-white">{{ $project['title'] }}</span>
    </span>
</a>
