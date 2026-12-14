@props([
    'eyebrow' => 'Siap Memenuhi Kebutuhan Material Anda',
    'title' => 'Butuh Penawaran Harga Langsung dari Pabrik?',
    'subtitle' => 'Konsultasikan kebutuhan seng plat, seng gelombang, dan seng gulungan untuk toko bangunan, kontraktor proyek, maupun distributor bersama tim PT SEMARANG MAKMUR.',
    'whatsappMessage' => null,
])

@php
    $waUrl = \App\Support\Site::whatsappUrl($whatsappMessage);
    $phoneHref = \App\Support\Site::phoneHref();
    $phoneDisplay = config('site.contact.phone_display');
@endphp

<section class="relative overflow-hidden bg-steel-800 py-16 text-white sm:py-20">
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-1/3 bg-gradient-to-l from-steel-700/40 to-transparent lg:block" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-8 border-l-4 border-ambercta-500 pl-6 sm:pl-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <p class="eyebrow-label text-ambercta-500">
                    <span>{{ $eyebrow }}</span>
                </p>
                <h2 class="mt-3 font-display text-3xl font-extrabold uppercase leading-tight text-white sm:text-4xl lg:text-5xl">
                    {{ $title }}
                </h2>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-industrial-zinc/90">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:flex-col xl:flex-row xl:justify-end">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-amber">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
                    </svg>
                    <span>Chat WhatsApp</span>
                </a>
                <a href="{{ route('contact') }}" class="btn-outline-light">
                    <span>Formulir Penawaran</span>
                </a>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-5 text-xs text-industrial-zinc/80">
            <span>Telepon Kantor: <a href="{{ $phoneHref }}" class="font-semibold text-white hover:text-ambercta-400">{{ $phoneDisplay }}</a></span>
            <span class="hidden text-white/30 sm:inline">|</span>
            <span>{{ config('site.company.working_hours.summary') }}</span>
            <span class="hidden text-white/30 sm:inline">|</span>
            <span>{{ config('site.company.address.street') }}, {{ config('site.company.address.district') }}</span>
        </div>
    </div>
</section>
