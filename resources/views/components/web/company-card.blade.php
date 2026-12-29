{{-- Props: company (slug, name, sector), size (compact|medium). Beda hanya di ponsel: compact = baris ringkas (Beranda, "lainnya"), medium = kartu dengan gambar pendek dan deskripsi 2 baris (halaman Unit Usaha). Mulai sm keduanya sama. --}}
@props(['company', 'size' => 'compact'])
@php($medium = $size === 'medium')
<a href="{{ route('companies.show', $company['slug']) }}" @class(['group flex overflow-hidden rounded-sm border border-black-soft/10 bg-white shadow-sm sm:flex-col transition-all duration-300 hover:-translate-y-1 hover:border-brand/40 hover:shadow-[0_16px_32px_rgb(0_0_0/0.10)]', 'flex-col' => $medium])>
    {{-- AREA LOGO UNIT USAHA (placeholder): lingkaran putih di atas latar abu-abu lembut. Ganti kotak bertuliskan "Logo" dengan <img class="size-full object-contain"> bila logo tersedia (lingkaran sudah overflow-hidden). Tone latar sengaja lebih gelap dari bg-gray-tint agar tidak menyatu dengan section abu-abu. --}}
    <div role="img" aria-label="Logo {{ $company['name'] }}" @class(['flex items-center justify-center border-black-soft/10 bg-zinc-200/70', 'h-40 border-b' => $medium, 'w-28 shrink-0 border-r sm:h-40 sm:w-auto sm:border-b sm:border-r-0' => ! $medium])>
        <span @class(['flex items-center justify-center overflow-hidden rounded-full border border-black-soft/10 bg-white shadow-sm', 'size-32 p-3' => $medium, 'size-16 p-1.5 sm:size-32 sm:p-3' => ! $medium])>
            <span class="flex size-full items-center justify-center rounded-full border border-dashed border-black-soft/25 text-[10px] font-bold uppercase tracking-[0.2em] text-muted">Logo</span>
        </span>
    </div>
    <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-6">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">{{ $company['sector'] }}</p>
        <h3 class="mt-1 text-base sm:mt-2 sm:text-xl font-bold tracking-tight text-black-soft">{{ $company['name'] }}</h3>
        <p @class(['mt-2 flex-1 text-sm leading-6 text-muted sm:mt-3 sm:leading-7', 'line-clamp-2 sm:line-clamp-none' => $medium, 'hidden sm:block' => ! $medium])>{{ \Illuminate\Support\Str::limit(config('baliyoni.lorem'), 90) }}</p>
        <span class="mt-3 sm:mt-5 inline-flex items-center gap-2 text-sm font-semibold text-black-soft transition-colors group-hover:text-brand">
            Selengkapnya
            <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>
</a>
