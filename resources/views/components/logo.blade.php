@props([
    'variant' => 'light', // 'light' untuk latar gelap, 'dark' untuk latar terang
])

@php
    $company = config('site.company');
    $logoPath = $company['logo_path'] ?? null;
    $textClass = $variant === 'light' ? 'text-white' : 'text-industrial-charcoal';
    $subClass = $variant === 'light' ? 'text-industrial-zinc/80' : 'text-industrial-muted';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    @if($logoPath)
        {{-- Logo resmi perusahaan (diatur via config/site.php -> company.logo_path) --}}
        <img src="{{ asset($logoPath) }}" alt="Logo {{ $company['name'] }}" class="h-10 w-auto object-contain">
    @else
        {{-- TODO: Ganti monogram SVG sementara ini dengan file logo resmi PT SEMARANG MAKMUR di config/site.php --}}
        <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-sm border border-white/15 bg-steel-600 shadow-sm">
            <svg viewBox="0 0 40 40" class="h-7 w-7" aria-hidden="true">
                {{-- Simbol profil gelombang seng industrial --}}
                <path d="M4 25 L10 13 L16 25 L22 13 L28 25 L34 13 L36 17" fill="none" stroke="#F4F6F8" stroke-width="2.8" stroke-linecap="square" stroke-linejoin="miter" />
                <rect x="4" y="29" width="32" height="3.2" fill="#F2A900" />
            </svg>
        </div>
    @endif

    <div class="leading-none">
        <span class="block whitespace-nowrap font-display text-lg font-extrabold uppercase tracking-wide sm:text-xl {{ $textClass }}">
            {{ $company['name'] }}
        </span>
        <span class="mt-1 block whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.2em] {{ $subClass }}">
            Pabrik Seng • Sejak {{ $company['founded_year'] }}
        </span>
    </div>
</div>
