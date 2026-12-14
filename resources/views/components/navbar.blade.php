@props([
    'solid' => false,
])

@php
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Produk', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
        ['label' => 'Layanan', 'route' => 'services', 'active' => request()->routeIs('services')],
        ['label' => 'Artikel', 'route' => 'articles.index', 'active' => request()->routeIs('articles.*')],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
    ];
    $phoneDisplay = config('site.contact.phone_display');
    $phoneHref = \App\Support\Site::phoneHref();
    $waHref = \App\Support\Site::whatsappUrl();
@endphp

<header
    x-data="siteNavbar({{ $solid ? 'true' : 'false' }})"
    @keydown.escape.window="closeMobile()"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
    :class="scrolled ? 'bg-industrial-charcoal/95 backdrop-blur-md border-b border-white/10 shadow-lg' : 'bg-gradient-to-b from-industrial-charcoal/85 via-industrial-charcoal/50 to-transparent border-b border-transparent'"
>
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="focus-visible:outline-ambercta-500" aria-label="Beranda PT SEMARANG MAKMUR">
            <x-logo variant="light" />
        </a>

        {{-- Navigasi Desktop --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi Utama">
            @foreach($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @class([
                        'relative whitespace-nowrap px-3 py-2 text-sm font-medium tracking-wide transition-colors duration-200 xl:px-3.5',
                        'text-white font-semibold' => $link['active'],
                        'text-industrial-zinc/90 hover:text-white' => ! $link['active'],
                    ])
                    @if($link['active']) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                    @if($link['active'])
                        <span class="absolute inset-x-3.5 -bottom-0.5 h-0.5 bg-ambercta-500" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Aksi Kanan Desktop --}}
        <div class="hidden items-center gap-3 lg:flex xl:gap-4">
            <a
                href="{{ $phoneHref }}"
                class="hidden items-center gap-2 whitespace-nowrap text-xs font-semibold tracking-wider text-industrial-zinc transition-colors hover:text-white xl:inline-flex"
                title="Hubungi kantor PT SEMARANG MAKMUR"
            >
                <svg class="h-4 w-4 shrink-0 text-ambercta-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
                <span>{{ $phoneDisplay }}</span>
            </a>

            <a href="{{ route('contact') }}" class="btn-amber whitespace-nowrap !px-4 !py-2.5 !text-xs">
                Minta Penawaran
            </a>
        </div>

        {{-- Tombol Menu Mobile --}}
        <button
            type="button"
            @click="toggleMobile()"
            :aria-expanded="mobileOpen.toString()"
            aria-controls="mobile-menu-drawer"
            aria-label="Buka menu navigasi"
            class="inline-flex h-11 w-11 items-center justify-center rounded-sm border border-white/20 bg-white/5 text-white transition hover:bg-white/15 lg:hidden"
        >
            <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>
            <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Menu Mobile Fullscreen --}}
    <div
        id="mobile-menu-drawer"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="fixed inset-0 top-20 z-50 flex flex-col justify-between overflow-y-auto bg-industrial-charcoal px-6 py-8 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu Navigasi Mobile"
    >
        <nav class="flex flex-col divide-y divide-white/10" aria-label="Navigasi Mobile">
            @foreach($navLinks as $link)
                <a
                    href="{{ route($link['route']) }}"
                    @click="closeMobile()"
                    @class([
                        'flex items-center justify-between py-4 font-display text-2xl font-bold uppercase tracking-wider transition-colors',
                        'text-ambercta-500' => $link['active'],
                        'text-white hover:text-ambercta-400' => ! $link['active'],
                    ])
                >
                    <span>{{ $link['label'] }}</span>
                    <svg class="h-5 w-5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            @endforeach
        </nav>

        <div class="mt-8 space-y-4 border-t border-white/15 pt-6">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="btn-amber w-full">
                    Minta Penawaran via WA
                </a>
                <a href="{{ $phoneHref }}" class="btn-outline-light w-full">
                    Telepon {{ $phoneDisplay }}
                </a>
            </div>
            <div class="text-xs leading-relaxed text-industrial-zinc/80">
                <p class="font-semibold text-white">{{ config('site.company.address.full') }}</p>
                <p class="mt-1">{{ config('site.company.working_hours.summary') }}</p>
            </div>
        </div>
    </div>
</header>
