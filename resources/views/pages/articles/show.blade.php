@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['title'],
        'description' => $article['meta_description'] ?? $article['excerpt'],
        'image' => $article['image'],
        'author' => [
            '@type' => 'Organization',
            'name' => config('site.company.name'),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('site.company.name'),
        ],
    ];
@endphp

<x-layouts.app
    :title="$article['title']"
    :description="$article['meta_description'] ?? $article['excerpt']"
    :og-image="$article['image']"
    og-type="article"
    :extra-schema="$articleSchema"
>
    <x-page-hero
        :eyebrow="$article['category'] . ' • ' . $article['read_time']"
        :title="$article['title']"
        :subtitle="$article['excerpt']"
        :breadcrumbs="[
            ['label' => 'Artikel', 'url' => route('articles.index')],
            ['label' => $article['category']],
        ]"
    />

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                {{-- Isi Artikel Utama --}}
                <article class="lg:col-span-8">
                    <figure class="overflow-hidden rounded-sm border border-industrial-zinc bg-industrial-charcoal">
                        <img
                            src="{{ $article['image'] }}"
                            alt="{{ $article['image_alt'] }}"
                            class="aspect-[16/9] w-full object-cover"
                        >
                    </figure>

                    <div class="mt-10 space-y-10">
                        @foreach($article['sections'] as $section)
                            <div>
                                <h2 class="font-display text-2xl font-extrabold uppercase text-industrial-charcoal sm:text-3xl">
                                    {{ $section['heading'] }}
                                </h2>

                                @foreach($section['paragraphs'] ?? [] as $para)
                                    <p class="mt-3.5 text-base leading-relaxed text-industrial-slate">
                                        {{ $para }}
                                    </p>
                                @endforeach

                                @if(! empty($section['bullets']))
                                    <ul class="mt-4 space-y-3 rounded-sm border border-industrial-zinc bg-industrial-bg/70 p-5 text-sm leading-relaxed text-industrial-slate">
                                        @foreach($section['bullets'] as $bullet)
                                            <li class="flex items-start gap-3">
                                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-ambercta-500" aria-hidden="true"></span>
                                                <span>{{ $bullet }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-industrial-zinc pt-6">
                        <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-steel-600 hover:underline">
                            &larr; Kembali ke Daftar Artikel
                        </a>
                        <a href="{{ route('contact') }}" class="btn-amber !py-2.5 !text-xs">
                            Konsultasi Kebutuhan Seng
                        </a>
                    </div>
                </article>

                {{-- Sidebar Artikel --}}
                <aside class="space-y-6 lg:col-span-4">
                    @if($relatedProduct)
                        <div class="industrial-card overflow-hidden">
                            <div class="bg-steel-900 px-5 py-3 text-xs font-semibold uppercase tracking-[0.2em] text-ambercta-500">
                                Produk Terkait
                            </div>
                            <img
                                src="{{ $relatedProduct['image'] }}"
                                alt="{{ $relatedProduct['image_alt'] }}"
                                loading="lazy"
                                class="aspect-[16/10] w-full object-cover"
                            >
                            <div class="p-5">
                                <h3 class="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                                    {{ $relatedProduct['name'] }}
                                </h3>
                                <p class="mt-2 text-sm text-industrial-muted">{{ $relatedProduct['summary'] }}</p>
                                <div class="mt-4 flex flex-col gap-2">
                                    <a href="{{ route('products.show', $relatedProduct['slug']) }}" class="btn-steel w-full !py-2.5 !text-xs">
                                        Lihat Spesifikasi Produk
                                    </a>
                                    <a href="{{ \App\Support\Site::productWhatsappUrl($relatedProduct['name']) }}" target="_blank" rel="noopener noreferrer" class="btn-amber w-full !py-2.5 !text-xs">
                                        Tanya via WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="industrial-card p-6">
                        <h3 class="font-display text-xl font-bold uppercase text-industrial-charcoal">Artikel Lainnya</h3>
                        <ul class="mt-4 divide-y divide-industrial-zinc/70">
                            @foreach($otherArticles as $other)
                                <li class="py-3.5 first:pt-0 last:pb-0">
                                    <p class="text-[11px] font-semibold uppercase tracking-widest text-steel-600">{{ $other['category'] }}</p>
                                    <a href="{{ route('articles.show', $other['slug']) }}" class="mt-1 block font-display text-lg font-bold uppercase leading-snug text-industrial-charcoal transition hover:text-steel-600">
                                        {{ $other['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <x-cta-banner />
</x-layouts.app>
