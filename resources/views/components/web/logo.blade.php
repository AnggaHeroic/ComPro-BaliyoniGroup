{{-- Props: size. AREA LOGO PLACEHOLDER: kotak bertuliskan "LOGO". Ganti dengan <img> bila logo grup tersedia. --}}
@props(['size' => 'size-10'])
<span role="img" aria-label="Logo" {{ $attributes->class([$size, 'flex shrink-0 items-center justify-center border border-dashed border-white/50 bg-black-soft text-[0.55rem] font-bold uppercase tracking-[0.2em] text-white sm:text-[0.6rem]']) }}>LOGO</span>
