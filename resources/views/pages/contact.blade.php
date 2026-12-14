@php
    $company = config('site.company');
    $contact = config('site.contact');
@endphp

<x-layouts.app
    title="Kontak & Permintaan Penawaran Harga — Pabrik Seng Semarang"
    description="Hubungi PT SEMARANG MAKMUR di Jl. Simongan No. 102, Semarang Barat atau telepon +62 24 7604285 untuk permintaan penawaran seng plat, seng gelombang, dan seng gulungan."
>
    <x-page-hero
        eyebrow="Hubungi Tim Pemasaran Pabrik"
        title="Kontak & Permintaan Penawaran"
        subtitle="Sampaikan kebutuhan produk seng plat, seng gelombang, atau seng gulungan Anda melalui formulir langsung ke WhatsApp / Email, atau kunjungi pabrik kami di Semarang Barat."
        :breadcrumbs="[['label' => 'Kontak']]"
    />

    <section class="bg-industrial-bg py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Formulir Penawaran (Alpine.js -> WhatsApp & Mailto, tanpa server) --}}
                <div class="lg:col-span-7">
                    <x-contact-form :products="$products" :selected-product="$selectedProduct" />
                </div>

                {{-- Info Kontak Asli & Jam Kerja --}}
                <div class="space-y-6 lg:col-span-5">
                    <div class="industrial-card overflow-hidden">
                        <div class="bg-steel-900 p-6 text-white">
                            <p class="eyebrow-label text-ambercta-500">
                                <span>Informasi Pabrik &amp; Kantor</span>
                            </p>
                            <h2 class="mt-2 font-display text-3xl font-extrabold uppercase text-white">
                                {{ $company['name'] }}
                            </h2>
                            <p class="mt-1 text-sm text-industrial-zinc/85">{{ $company['tagline'] }} &bull; {{ $company['founded_label'] }}</p>
                        </div>

                        <dl class="divide-y divide-industrial-zinc bg-white p-6 text-sm">
                            <div class="pb-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">Alamat Pabrik</dt>
                                <dd class="mt-1.5 leading-relaxed text-industrial-charcoal">
                                    {{ $company['address']['full'] }}
                                </dd>
                                <a
                                    href="{{ $contact['maps_direct_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-steel-600 hover:underline"
                                >
                                    <span>Buka Petunjuk Arah di Google Maps</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                            <div class="py-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">Telepon Kantor</dt>
                                <dd class="mt-1.5">
                                    <a href="{{ \App\Support\Site::phoneHref() }}" class="font-display text-2xl font-bold text-industrial-charcoal transition hover:text-steel-600">
                                        {{ $contact['phone_display'] }}
                                    </a>
                                </dd>
                            </div>

                            <div class="py-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">WhatsApp Penjualan</dt>
                                <dd class="mt-1.5 flex items-center justify-between gap-3">
                                    <span class="font-medium text-industrial-charcoal">
                                        @if(\App\Support\Site::isPlaceholder($contact['whatsapp_display']))
                                            <span class="rounded bg-ambercta-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">{{ $contact['whatsapp_display'] }}</span>
                                        @else
                                            {{ $contact['whatsapp_display'] }}
                                        @endif
                                    </span>
                                    <a href="{{ \App\Support\Site::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold uppercase tracking-wider text-steel-600 hover:underline">
                                        Chat Langsung &rarr;
                                    </a>
                                </dd>
                            </div>

                            <div class="py-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">Email</dt>
                                <dd class="mt-1.5">
                                    @if(\App\Support\Site::isPlaceholder($contact['email']))
                                        <span class="rounded bg-ambercta-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">{{ $contact['email'] }}</span>
                                    @else
                                        <a href="mailto:{{ $contact['email'] }}" class="font-medium text-steel-600 hover:underline">{{ $contact['email'] }}</a>
                                    @endif
                                </dd>
                            </div>

                            <div class="pt-4">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">Jam Operasional</dt>
                                <dd class="mt-1.5 space-y-1 text-industrial-slate">
                                    <p class="font-medium text-industrial-charcoal">{{ $company['working_hours']['weekdays'] }}</p>
                                    <p class="text-industrial-muted">{{ $company['working_hours']['weekend'] }}</p>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Embed Google Maps Lokasi Pabrik --}}
            <div class="mt-12 industrial-card overflow-hidden">
                <div class="flex flex-col justify-between gap-2 border-b border-industrial-zinc bg-white px-6 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                            Lokasi Pabrik PT SEMARANG MAKMUR
                        </h2>
                        <p class="text-xs text-industrial-muted">{{ $company['address']['full'] }}</p>
                    </div>
                    <a
                        href="{{ $contact['maps_direct_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-outline-steel !px-4 !py-2 !text-xs"
                    >
                        Lihat Peta Lebih Besar
                    </a>
                </div>
                <div class="aspect-[16/9] w-full bg-industrial-zinc/30 sm:aspect-[21/8]">
                    <iframe
                        src="{{ $contact['maps_embed_url'] }}"
                        title="Peta Lokasi Pabrik PT SEMARANG MAKMUR di Jl. Simongan No. 102, Semarang Barat"
                        class="h-full w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
