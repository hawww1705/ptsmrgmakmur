<x-layouts.app
    title="Katalog Produk Seng Plat, Seng Gelombang & Seng Gulungan"
    description="Katalog produk pabrik seng Semarang: Seng Plat, Seng Gelombang Semarang, dan Seng Gulungan langsung dari pabrik PT SEMARANG MAKMUR."
>
    <x-page-hero
        eyebrow="Katalog Produk Langsung dari Pabrik"
        title="Produk PT SEMARANG MAKMUR"
        subtitle="Pilih kategori seng plat, seng gelombang, atau seng gulungan untuk melihat kegunaan, galeri, serta spesifikasi teknis produk."
        :breadcrumbs="[['label' => 'Produk']]"
    />

    <section
        x-data="productCatalog(@js($initialCategory))"
        class="bg-industrial-bg py-16 sm:py-20"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Filter Kategori Alpine.js (Tanpa Reload Halaman) --}}
            <div class="industrial-card p-4 sm:p-5">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">Filter Kategori Produk</p>
                        <p class="mt-0.5 text-sm text-industrial-muted">Pilih lini produk di bawah ini untuk menyaring katalog secara instan.</p>
                    </div>

                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori produk">
                        <button
                            type="button"
                            role="tab"
                            @click="setCategory('semua')"
                            :aria-selected="(activeCategory === 'semua').toString()"
                            :class="activeCategory === 'semua'
                                ? 'bg-steel-600 text-white border-steel-600 shadow-sm'
                                : 'bg-industrial-bg text-industrial-charcoal border-industrial-zinc hover:border-steel-600 hover:text-steel-600'"
                            class="rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-wider transition"
                        >
                            Semua Produk ({{ count($products) }})
                        </button>

                        @foreach($categories as $category)
                            @php
                                $countInCat = count(array_filter($products, fn ($p) => $p['category_slug'] === $category['slug']));
                            @endphp
                            <button
                                type="button"
                                role="tab"
                                @click="setCategory(@js($category['slug']))"
                                :aria-selected="(activeCategory === @js($category['slug'])).toString()"
                                :class="activeCategory === @js($category['slug'])
                                    ? 'bg-steel-600 text-white border-steel-600 shadow-sm'
                                    : 'bg-industrial-bg text-industrial-charcoal border-industrial-zinc hover:border-steel-600 hover:text-steel-600'"
                                class="rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-wider transition"
                            >
                                {{ $category['name'] }} ({{ $countInCat }})
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Deskripsi Kategori Aktif --}}
            <div class="mt-6">
                @foreach($categories as $category)
                    <div
                        x-show="activeCategory === @js($category['slug'])"
                        x-cloak
                        class="rounded-sm border-l-4 border-ambercta-500 bg-white px-5 py-4 text-sm text-industrial-slate shadow-sm"
                    >
                        <strong class="font-display text-base uppercase text-industrial-charcoal">{{ $category['name'] }}:</strong>
                        {{ $category['short_description'] }}
                    </div>
                @endforeach
            </div>

            {{-- Grid Produk --}}
            <div class="mt-8 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach($products as $product)
                    <div
                        x-show="matches(@js($product['category_slug']))"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                    >
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>

            {{-- Catatan Spesifikasi Custom --}}
            <div class="mt-14 rounded-sm border border-industrial-zinc bg-white p-6 sm:p-8">
                <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div>
                        <p class="eyebrow-label text-steel-600">
                            <span class="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true"></span>
                            <span>Butuh Ukuran atau Jumlah Khusus?</span>
                        </p>
                        <h2 class="mt-2 font-display text-2xl font-extrabold uppercase text-industrial-charcoal sm:text-3xl">
                            Konsultasikan Spesifikasi Proyek Anda
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm text-industrial-muted">
                            Spesifikasi ketebalan, panjang, dan finishing dapat dikonfirmasi langsung kepada tim pemasaran pabrik sesuai stok dan jadwal produksi terbaru.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ \App\Support\Site::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-amber">
                            Tanya via WhatsApp
                        </a>
                        <a href="{{ route('contact') }}" class="btn-outline-steel">
                            Formulir Penawaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
