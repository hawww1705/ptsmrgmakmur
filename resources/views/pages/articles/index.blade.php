<x-layouts.app
    title="Artikel & Panduan Material Seng"
    description="Artikel edukatif seputar pemilihan ketebalan seng atap, perbedaan seng plat dan seng gelombang, serta tips perawatan atap seng dari PT SEMARANG MAKMUR."
>
    <x-page-hero
        eyebrow="Pusat Pengetahuan Material"
        title="Artikel & Panduan Teknis"
        subtitle="Referensi praktis untuk toko bangunan, kontraktor, dan pemilik proyek dalam memilih serta merawat produk seng plat, gelombang, dan gulungan."
        :breadcrumbs="[['label' => 'Artikel']]"
    />

    <section class="bg-industrial-bg py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($articles as $article)
                    <article class="reveal group industrial-card flex flex-col overflow-hidden hover:-translate-y-1 hover:border-steel-600/60 hover:shadow-industrial-hover">
                        <a href="{{ route('articles.show', $article['slug']) }}" class="relative block aspect-[16/10] overflow-hidden bg-industrial-charcoal">
                            <img
                                src="{{ $article['image'] }}"
                                alt="{{ $article['image_alt'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                            <span class="absolute left-3.5 top-3.5 rounded-sm bg-steel-600/95 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-widest text-white">
                                {{ $article['category'] }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-3 text-xs text-industrial-muted">
                                <span>{{ $article['published_at'] }}</span>
                                <span aria-hidden="true">&bull;</span>
                                <span>{{ $article['read_time'] }}</span>
                            </div>

                            <h2 class="mt-3 font-display text-2xl font-bold uppercase leading-snug text-industrial-charcoal transition-colors group-hover:text-steel-600">
                                <a href="{{ route('articles.show', $article['slug']) }}">
                                    {{ $article['title'] }}
                                </a>
                            </h2>

                            <p class="mt-3 flex-1 text-sm leading-relaxed text-industrial-muted">
                                {{ $article['excerpt'] }}
                            </p>

                            <div class="mt-6 border-t border-industrial-zinc/70 pt-4">
                                <a href="{{ route('articles.show', $article['slug']) }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-steel-600 transition hover:text-steel-800">
                                    <span>Baca Artikel Lengkap</span>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Konsultasi Material"
        title="Punya Pertanyaan Spesifik untuk Proyek Anda?"
    />
</x-layouts.app>
