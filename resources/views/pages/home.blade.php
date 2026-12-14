<x-layouts.app
    title="Pabrik Seng Plat, Gelombang & Gulungan di Semarang"
    :description="config('site.company.seo.default_description')"
>
    {{-- =====================================================================
         1. HERO FULL-SCREEN INDUSTRIAL
    ====================================================================== --}}
    <section class="relative flex min-h-screen items-center overflow-hidden bg-industrial-charcoal pt-20 text-white">
        {{-- Foto latar pabrik/gulungan seng --}}
        <img
            src="{{ $hero['image'] }}"
            alt="{{ $hero['image_alt'] }}"
            fetchpriority="high"
            class="absolute inset-0 h-full w-full object-cover object-center"
        >
        {{-- Overlay kontras baja & charcoal agar tipografi terbaca sangat jelas --}}
        <div class="absolute inset-0 bg-gradient-to-r from-industrial-charcoal/95 via-industrial-charcoal/80 to-steel-900/60" aria-hidden="true"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2.5 rounded-sm border border-ambercta-500/40 bg-industrial-charcoal/70 px-3.5 py-1.5 backdrop-blur-sm">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-ambercta-500" aria-hidden="true"></span>
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-ambercta-400">
                        {{ $hero['eyebrow'] }}
                    </span>
                </div>

                <h1 class="mt-6 font-display text-4xl font-extrabold uppercase leading-[1.02] tracking-tight text-white sm:text-6xl lg:text-7xl">
                    {{ $hero['headline'] }}
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-relaxed text-industrial-zinc sm:text-lg lg:text-xl">
                    {{ $hero['subheadline'] }}
                </p>

                {{-- 2 Tombol Utama Hero --}}
                <div class="mt-9 flex flex-col gap-3.5 sm:flex-row sm:items-center">
                    <a href="{{ route('products.index') }}" class="btn-steel">
                        <span>Lihat Produk</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a href="{{ \App\Support\Site::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-amber">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
                        </svg>
                        <span>Minta Penawaran via WhatsApp</span>
                    </a>
                </div>

                {{-- Highlight Identitas Cepat --}}
                <div class="mt-12 grid max-w-2xl grid-cols-1 gap-4 border-t border-white/15 pt-6 text-xs text-industrial-zinc/90 sm:grid-cols-3">
                    <div>
                        <p class="uppercase tracking-widest text-industrial-zinc/65">Lokasi Pabrik</p>
                        <p class="mt-1 font-semibold text-white">Jl. Simongan No. 102, Semarang Barat</p>
                    </div>
                    <div>
                        <p class="uppercase tracking-widest text-industrial-zinc/65">Telepon Kantor</p>
                        <p class="mt-1 font-semibold text-white">
                            <a href="{{ \App\Support\Site::phoneHref() }}" class="hover:text-ambercta-400">
                                {{ config('site.contact.phone_display') }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <p class="uppercase tracking-widest text-industrial-zinc/65">Jam Operasional</p>
                        <p class="mt-1 font-semibold text-white">Senin–Jumat, 08.00–17.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         2. STRIP ANGKA STATISTIK (COUNT-UP ANIMATION)
    ====================================================================== --}}
    <section class="border-b border-industrial-zinc bg-steel-900 text-white" aria-label="Statistik Perusahaan">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <div class="grid grid-cols-1 divide-y divide-white/10 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                @foreach($stats as $stat)
                    @php
                        $rawVal = $stat['value'];
                        $isNumeric = is_numeric($rawVal);
                        $jsVal = $isNumeric ? (int) $rawVal : $rawVal;
                        $suffix = $stat['suffix'] ?? '';
                    @endphp
                    <div
                        x-data="statCounter(@js($jsVal), @js($suffix))"
                        x-intersect.once="start()"
                        class="px-4 py-5 first:pt-2 last:pb-2 sm:px-6 sm:py-4 lg:py-2"
                    >
                        <div class="flex items-baseline gap-2">
                            <span
                                x-text="display"
                                class="font-display text-4xl font-extrabold tracking-tight text-ambercta-500 sm:text-5xl"
                            >{{ $isNumeric ? number_format((int) $rawVal, 0, ',', '.') . $suffix : $rawVal }}</span>
                            @if(! empty($stat['unit']))
                                <span class="text-xs font-semibold uppercase tracking-widest text-industrial-zinc/80">
                                    {{ $stat['unit'] }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-sm font-semibold uppercase tracking-wider text-white">
                            {{ $stat['label'] }}
                        </p>
                        @if(! empty($stat['note']))
                            <p class="mt-1 text-xs text-industrial-zinc/70">{{ $stat['note'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. TIGA KARTU PRODUK UTAMA (SENG PLAT, SENG GELOMBANG, SENG GULUNGAN)
    ====================================================================== --}}
    <section class="bg-industrial-bg py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-header
                    eyebrow="Katalog Produk Pabrik"
                    title="Tiga Lini Produk Seng Utama"
                    subtitle="Diproduksi langsung dari pabrik PT SEMARANG MAKMUR untuk memenuhi standar pengadaan toko bangunan, proyek konstruksi, dan distributor."
                />
                <div class="shrink-0">
                    <a href="{{ route('products.index') }}" class="btn-outline-steel">
                        <span>Lihat Semua Produk</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredProducts as $product)
                    <div class="reveal">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         4. KENAPA MEMILIH KAMI
    ====================================================================== --}}
    <section class="border-y border-industrial-zinc bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Keunggulan Mitra B2B"
                    title="Kenapa Memilih PT SEMARANG MAKMUR"
                    subtitle="Komitmen manufaktur sejak 1971 menghadirkan kepastian pasokan, efisiensi harga pabrik, dan layanan responsif bagi setiap mitra usaha."
                />
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($whyChooseUs as $item)
                    <div class="reveal industrial-card flex flex-col p-6 hover:border-steel-600/50">
                        <div class="flex h-12 w-12 items-center justify-center rounded-sm bg-steel-600 text-ambercta-500 shadow-sm">
                            @switch($item['icon'])
                                @case('factory')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                    </svg>
                                    @break
                                @case('shield')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                    </svg>
                                    @break
                                @case('warehouse')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                    @break
                                @case('truck')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                    </svg>
                                    @break
                                @case('layers')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                            @endswitch
                        </div>

                        <h3 class="mt-5 font-display text-2xl font-bold uppercase text-industrial-charcoal">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-industrial-muted">
                            {{ $item['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. ALUR PEMESANAN 4 LANGKAH
    ====================================================================== --}}
    <section class="bg-industrial-charcoal py-20 text-white sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Proses Pemesanan B2B"
                    title="Alur Pemesanan Mudah dalam 4 Langkah"
                    subtitle="Dirancang agar pengadaan stok toko bangunan dan material proyek Anda berjalan cepat, jelas, dan tepat waktu."
                    theme="dark"
                />
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($orderSteps as $step)
                    <div class="reveal relative flex flex-col rounded-sm border border-white/15 bg-white/[0.03] p-6 backdrop-blur-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-display text-4xl font-extrabold text-ambercta-500">
                                {{ $step['step'] }}
                            </span>
                            <span class="h-px flex-1 bg-white/15 ml-4" aria-hidden="true"></span>
                        </div>
                        <h3 class="mt-5 font-display text-2xl font-bold uppercase text-white">
                            {{ $step['title'] }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-industrial-zinc/85">
                            {{ $step['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         6. AREA JANGKAUAN PENGIRIMAN
    ====================================================================== --}}
    <section class="bg-industrial-bg py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="reveal lg:col-span-6">
                    <x-section-header
                        eyebrow="Distribusi & Logistik"
                        :title="$shipping['headline']"
                        :subtitle="$shipping['subtitle']"
                    />

                    <div class="mt-8 space-y-4">
                        @foreach($shipping['regions'] as $region)
                            <div class="industrial-card border-l-4 border-l-steel-600 p-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-display text-xl font-bold uppercase text-industrial-charcoal">
                                        {{ $region['zone'] }}
                                    </h3>
                                    <span class="rounded-sm bg-steel-50 px-2.5 py-1 text-xs font-semibold text-steel-700">
                                        Estimasi: {{ $region['lead_time'] }}
                                    </span>
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-industrial-muted">
                                    {{ $region['cities'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7">
                        <a href="{{ route('contact') }}" class="btn-steel">
                            <span>Cek Jadwal & Pengiriman ke Kota Anda</span>
                        </a>
                    </div>
                </div>

                <div class="reveal lg:col-span-6">
                    <div class="industrial-card overflow-hidden">
                        <div class="relative aspect-[16/10] bg-industrial-charcoal">
                            <img
                                src="{{ $shipping['image'] }}"
                                alt="{{ $shipping['image_alt'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/85 via-industrial-charcoal/20 to-transparent" aria-hidden="true"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-ambercta-400">Titik Pengiriman Pabrik</p>
                                    <p class="mt-0.5 font-display text-xl font-bold uppercase text-white">{{ $shipping['hub'] }}</p>
                                </div>
                                <span class="rounded-sm bg-steel-600 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                                    Jawa Tengah Hub
                                </span>
                            </div>
                        </div>

                        {{-- Visual skematik sederhana jangkauan pengiriman --}}
                        <div class="bg-industrial-bg/70 p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">Skema Distribusi</p>
                            <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                                <div class="rounded-sm border border-industrial-zinc bg-white p-3">
                                    <p class="font-display text-lg font-bold uppercase text-steel-700">Semarang</p>
                                    <p class="mt-0.5 text-[11px] text-industrial-muted">Pabrik &amp; Lokal</p>
                                </div>
                                <div class="rounded-sm border border-industrial-zinc bg-white p-3">
                                    <p class="font-display text-lg font-bold uppercase text-steel-700">Jateng &amp; DIY</p>
                                    <p class="mt-0.5 text-[11px] text-industrial-muted">Antar Kota [ISI]</p>
                                </div>
                                <div class="rounded-sm border border-industrial-zinc bg-white p-3">
                                    <p class="font-display text-lg font-bold uppercase text-steel-700">Luar Daerah</p>
                                    <p class="mt-0.5 text-[11px] text-industrial-muted">Ekspedisi [ISI]</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         7. TESTIMONI (PLACEHOLDER) & FAQ SINGKAT
    ====================================================================== --}}
    <section class="border-t border-industrial-zinc bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Kepercayaan Mitra"
                    title="Testimoni Pelanggan B2B"
                    subtitle="Slot testimoni resmi dari mitra toko bangunan, kontraktor, dan distributor PT SEMARANG MAKMUR (TODO: ganti dengan data klien asli)."
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-3">
                @foreach($testimonials as $testi)
                    <blockquote class="reveal industrial-card flex flex-col justify-between p-6">
                        <div>
                            <svg class="h-8 w-8 text-ambercta-500/80" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                            </svg>
                            <p class="mt-4 text-sm leading-relaxed text-industrial-slate">
                                {{ $testi['quote'] }}
                            </p>
                        </div>

                        <footer class="mt-6 border-t border-industrial-zinc/70 pt-4">
                            <p class="font-display text-lg font-bold uppercase text-industrial-charcoal">{{ $testi['author'] }}</p>
                            <p class="text-xs text-industrial-muted">{{ $testi['company'] }} &bull; {{ $testi['city'] }}</p>
                        </footer>
                    </blockquote>
                @endforeach
            </div>

            {{-- FAQ Singkat (Alpine.js Accordion) --}}
            <div class="mt-20 grid grid-cols-1 gap-10 border-t border-industrial-zinc pt-16 lg:grid-cols-12">
                <div class="reveal lg:col-span-4">
                    <x-section-header
                        eyebrow="Pertanyaan Umum"
                        title="FAQ Pemesanan"
                        subtitle="Informasi ringkas seputar pembelian, penawaran harga, dan pengambilan barang di pabrik."
                    />
                    <div class="mt-6">
                        <a href="{{ route('services') }}" class="text-sm font-semibold text-steel-600 hover:text-steel-800 hover:underline">
                            Lihat detail layanan &amp; FAQ lengkap &rarr;
                        </a>
                    </div>
                </div>

                <div class="reveal lg:col-span-8" x-data="{ openIndex: 0 }">
                    <div class="divide-y divide-industrial-zinc rounded-sm border border-industrial-zinc bg-industrial-bg/40">
                        @foreach($faqs as $idx => $faq)
                            <div>
                                <button
                                    type="button"
                                    @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                                    :aria-expanded="(openIndex === {{ $idx }}).toString()"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold text-industrial-charcoal transition hover:bg-white"
                                >
                                    <span class="text-sm sm:text-base">{{ $faq['question'] }}</span>
                                    <svg
                                        class="h-5 w-5 shrink-0 text-steel-600 transition-transform duration-200"
                                        :class="openIndex === {{ $idx }} ? 'rotate-180' : ''"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                                <div x-show="openIndex === {{ $idx }}" x-cloak class="border-t border-industrial-zinc/60 bg-white px-5 py-4 text-sm leading-relaxed text-industrial-muted">
                                    {{ $faq['answer'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         8. ARTIKEL EDUKASI MATERIAL (PRATINJAU)
    ====================================================================== --}}
    <section class="border-t border-industrial-zinc bg-industrial-bg py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-header
                    eyebrow="Wawasan Material"
                    title="Panduan & Artikel Seputar Seng"
                    subtitle="Referensi praktis memilih ketebalan, membedakan profil plat dan gelombang, hingga perawatan atap seng."
                />
                <div class="shrink-0">
                    <a href="{{ route('articles.index') }}" class="btn-outline-steel">
                        Semua Artikel
                    </a>
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach($latestArticles as $article)
                    <article class="reveal group industrial-card flex flex-col overflow-hidden hover:border-steel-600/60">
                        <a href="{{ route('articles.show', $article['slug']) }}" class="block aspect-[16/10] overflow-hidden bg-industrial-charcoal">
                            <img
                                src="{{ $article['image'] }}"
                                alt="{{ $article['image_alt'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                        </a>
                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-3 text-xs text-industrial-muted">
                                <span class="font-semibold uppercase tracking-wider text-steel-600">{{ $article['category'] }}</span>
                                <span aria-hidden="true">&bull;</span>
                                <span>{{ $article['read_time'] }}</span>
                            </div>
                            <h3 class="mt-2.5 font-display text-xl font-bold uppercase leading-snug text-industrial-charcoal group-hover:text-steel-600">
                                <a href="{{ route('articles.show', $article['slug']) }}">
                                    {{ $article['title'] }}
                                </a>
                            </h3>
                            <p class="mt-2.5 flex-1 text-sm leading-relaxed text-industrial-muted">
                                {{ $article['excerpt'] }}
                            </p>
                            <a href="{{ route('articles.show', $article['slug']) }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-steel-600 hover:text-steel-800">
                                <span>Baca Selengkapnya</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         9. CTA BESAR MENUJU KONTAK
    ====================================================================== --}}
    <x-cta-banner />
</x-layouts.app>
