@php
    $gallery = $product['gallery'] ?? [['url' => $product['image'], 'alt' => $product['image_alt'] ?? $product['name']]];
    $waProductUrl = \App\Support\Site::productWhatsappUrl($product['name']);
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product['name'] . ' — ' . config('site.company.name'),
        'description' => $product['description'],
        'image' => $product['image'],
        'category' => $product['category_name'],
        'brand' => [
            '@type' => 'Brand',
            'name' => config('site.company.name'),
        ],
        'manufacturer' => [
            '@type' => 'Organization',
            'name' => config('site.company.name'),
        ],
    ];
@endphp

<x-layouts.app
    :title="$product['name'] . ' — Pabrik Seng Semarang'"
    :description="$product['summary'] . ' Diproduksi langsung oleh PT SEMARANG MAKMUR di Semarang.'"
    :og-image="$product['image']"
    :extra-schema="$productSchema"
>
    <x-page-hero
        :eyebrow="$product['category_name'] . ' • PT SEMARANG MAKMUR'"
        :title="$product['name']"
        :subtitle="$product['summary']"
        :breadcrumbs="[
            ['label' => 'Produk', 'url' => route('products.index')],
            ['label' => $product['name']],
        ]"
    />

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Galeri Gambar Produk (Alpine.js) --}}
                <div
                    class="lg:col-span-6"
                    x-data="{
                        activeIndex: 0,
                        images: @js($gallery),
                    }"
                >
                    <div class="industrial-card overflow-hidden">
                        <div class="relative aspect-[4/3] bg-industrial-charcoal">
                            <img
                                :src="images[activeIndex].url"
                                :alt="images[activeIndex].alt"
                                class="h-full w-full object-cover transition-opacity duration-300"
                            >
                            <span class="absolute left-4 top-4 rounded-sm bg-steel-600/95 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-white">
                                {{ $product['category_name'] }}
                            </span>
                        </div>
                    </div>

                    @if(count($gallery) > 1)
                        <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4">
                            @foreach($gallery as $idx => $img)
                                <button
                                    type="button"
                                    @click="activeIndex = {{ $idx }}"
                                    :class="activeIndex === {{ $idx }} ? 'border-ambercta-500 ring-2 ring-ambercta-500/40' : 'border-industrial-zinc opacity-75 hover:opacity-100'"
                                    class="overflow-hidden rounded-sm border-2 bg-industrial-charcoal transition"
                                    aria-label="Lihat gambar {{ $idx + 1 }} untuk {{ $product['name'] }}"
                                >
                                    <img
                                        src="{{ $img['url'] }}"
                                        alt="{{ $img['alt'] }}"
                                        loading="lazy"
                                        class="aspect-[4/3] h-full w-full object-cover"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Detail Deskripsi, Kegunaan & CTA WhatsApp --}}
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 rounded-sm bg-steel-50 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-steel-700">
                        <span>{{ $product['badge'] ?? 'Produk Pabrik' }}</span>
                    </div>

                    <h2 class="mt-4 font-display text-3xl font-extrabold uppercase text-industrial-charcoal sm:text-4xl">
                        Deskripsi Produk
                    </h2>
                    <p class="mt-3 text-base leading-relaxed text-industrial-slate">
                        {{ $product['description'] }}
                    </p>

                    {{-- Kegunaan / Aplikasi --}}
                    @if(! empty($product['uses']))
                        <div class="mt-7 border-t border-industrial-zinc pt-6">
                            <h3 class="font-display text-xl font-bold uppercase text-industrial-charcoal">
                                Kegunaan &amp; Aplikasi Utama
                            </h3>
                            <ul class="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                @foreach($product['uses'] as $use)
                                    <li class="flex items-start gap-2.5 text-sm text-industrial-slate">
                                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-steel-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        <span>{{ $use }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Tombol CTA Utama Produk --}}
                    <div class="mt-8 flex flex-col gap-3 border-t border-industrial-zinc pt-7 sm:flex-row">
                        <a
                            href="{{ $waProductUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-amber flex-1"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.461 3.477 1.336 4.992L2 22l5.18-1.359a9.923 9.923 0 0 0 4.852 1.266h.004c5.512 0 9.965-4.453 9.965-9.969A9.914 9.914 0 0 0 19.08 4.89 9.903 9.903 0 0 0 12.031 2Zm5.82 14.133c-.246.691-1.434 1.324-1.977 1.406-.504.078-1.145.109-1.848-.113-.426-.137-.973-.316-1.676-.621-2.949-1.273-4.875-4.254-5.023-4.453-.145-.199-1.199-1.594-1.199-3.043 0-1.445.758-2.156 1.027-2.449.27-.297.59-.371.785-.371.195 0 .391.004.563.012.18.008.422-.07.66.504.246.594.836 2.043.91 2.191.074.148.121.32.023.516-.098.199-.148.32-.293.492-.148.172-.309.383-.441.516-.148.148-.301.309-.129.605.172.297.762 1.258 1.637 2.039 1.125 1.004 2.074 1.316 2.367 1.465.297.148.469.125.641-.074.172-.199.738-.859.934-1.156.199-.297.395-.246.664-.148.27.098 1.719.812 2.012.957.297.148.492.223.566.344.074.125.074.715-.172 1.406Z" />
                            </svg>
                            <span>Tanya Produk Ini via WhatsApp</span>
                        </a>

                        <a
                            href="{{ route('contact', ['produk' => $product['slug']]) }}"
                            class="btn-outline-steel"
                        >
                            Minta Penawaran Proyek
                        </a>
                    </div>

                    <p class="mt-3 text-xs text-industrial-muted">
                        Atau hubungi langsung telepon kantor <a href="{{ \App\Support\Site::phoneHref() }}" class="font-semibold text-steel-600 hover:underline">{{ config('site.contact.phone_display') }}</a> ({{ config('site.company.working_hours.weekdays') }}).
                    </p>
                </div>
            </div>

            {{-- Tabel Spesifikasi Teknis --}}
            <div class="mt-14 border-t border-industrial-zinc pt-12">
                <x-section-header
                    eyebrow="Data Teknis"
                    title="Tabel Spesifikasi {{ $product['name'] }}"
                    subtitle="Nilai bertanda [ISI] perlu dilengkapi sesuai katalog ukuran resmi pabrik pada file config/site.php."
                />

                <div class="mt-7 overflow-hidden rounded-sm border border-industrial-zinc">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-industrial-zinc text-left text-sm">
                            <thead class="bg-steel-900 text-xs font-semibold uppercase tracking-wider text-white">
                                <tr>
                                    <th scope="col" class="w-1/3 px-6 py-4">Parameter Spesifikasi</th>
                                    <th scope="col" class="px-6 py-4">Keterangan / Ukuran</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-industrial-zinc bg-white">
                                @foreach($product['specs'] as $label => $value)
                                    <tr class="odd:bg-white even:bg-industrial-bg/50">
                                        <th scope="row" class="px-6 py-4 font-semibold text-industrial-charcoal">{{ $label }}</th>
                                        <td class="px-6 py-4 text-industrial-slate">
                                            @if(\App\Support\Site::isPlaceholder($value))
                                                <span class="inline-flex items-center rounded-sm border border-ambercta-500/40 bg-ambercta-500/10 px-2.5 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">
                                                    {{ $value }}
                                                </span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Terkait --}}
    <section class="border-t border-industrial-zinc bg-industrial-bg py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <x-section-header
                    eyebrow="Produk Lainnya"
                    title="Produk Terkait dari Pabrik Kami"
                />
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-steel-600 hover:text-steel-800 hover:underline">
                    Lihat seluruh katalog &rarr;
                </a>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        :title="'Butuh Penawaran ' . $product['name'] . '?'"
        :whatsapp-message="'Halo ' . config('site.company.name') . ', saya ingin meminta penawaran harga untuk produk ' . $product['name'] . '.'"
    />
</x-layouts.app>
