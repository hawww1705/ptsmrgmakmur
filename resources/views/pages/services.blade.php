<x-layouts.app
    title="Layanan Pabrik — Partai Besar, Potong Ukuran & Pengiriman"
    description="Layanan PT SEMARANG MAKMUR meliputi penjualan seng partai besar dan eceran, pemotongan sesuai ukuran, koordinasi pengiriman, dan konsultasi material."
>
    <x-page-hero
        eyebrow="Solusi Pengadaan B2B"
        title="Layanan PT SEMARANG MAKMUR"
        subtitle="Mendukung kelancaran bisnis toko bangunan, distributor, dan kontraktor proyek melalui layanan pabrik yang praktis dan transparan."
        :breadcrumbs="[['label' => 'Layanan']]"
    />

    {{-- Daftar Layanan Utama --}}
    <section class="bg-industrial-bg py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">
                @foreach($services as $idx => $service)
                    @php $isEven = $idx % 2 === 1; @endphp
                    <article class="reveal industrial-card overflow-hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-12">
                            {{-- Gambar --}}
                            <div @class([
                                'relative min-h-[240px] bg-industrial-charcoal lg:col-span-5',
                                'lg:order-2' => $isEven,
                            ])>
                                <img
                                    src="{{ $service['image'] }}"
                                    alt="{{ $service['image_alt'] }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/70 via-transparent to-transparent" aria-hidden="true"></div>
                                <span class="absolute left-5 top-5 rounded-sm bg-ambercta-500 px-3 py-1 font-display text-2xl font-extrabold text-industrial-charcoal shadow">
                                    {{ $service['number'] }}
                                </span>
                            </div>

                            {{-- Konten --}}
                            <div @class([
                                'flex flex-col justify-center p-6 sm:p-8 lg:col-span-7 lg:p-10',
                                'lg:order-1' => $isEven,
                            ])>
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">
                                    {{ $service['badge'] }}
                                </p>
                                <h2 class="mt-2 font-display text-3xl font-extrabold uppercase text-industrial-charcoal sm:text-4xl">
                                    {{ $service['title'] }}
                                </h2>
                                <p class="mt-3 text-base leading-relaxed text-industrial-slate">
                                    {{ $service['description'] }}
                                </p>

                                <ul class="mt-5 space-y-2.5 border-t border-industrial-zinc/80 pt-5 text-sm text-industrial-slate">
                                    @foreach($service['highlights'] as $hl)
                                        <li class="flex items-start gap-2.5">
                                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-steel-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            <span>{{ $hl }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <a
                                        href="{{ \App\Support\Site::whatsappUrl('Halo ' . config('site.company.name') . ', saya ingin menanyakan layanan: ' . $service['title']) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-steel !px-5 !py-2.5 !text-xs"
                                    >
                                        Tanya Layanan Ini via WhatsApp
                                    </a>
                                    <a href="{{ route('contact') }}" class="text-xs font-semibold uppercase tracking-wider text-steel-600 hover:underline">
                                        Isi Formulir Penawaran &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Alur Kerja Pemesanan --}}
    <section class="border-y border-industrial-zinc bg-industrial-charcoal py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Tahapan Pengadaan"
                title="Cara Memulai Pemesanan"
                theme="dark"
            />

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($orderSteps as $step)
                    <div class="rounded-sm border border-white/15 bg-white/[0.03] p-6">
                        <span class="font-display text-3xl font-extrabold text-ambercta-500">{{ $step['step'] }}</span>
                        <h3 class="mt-3 font-display text-xl font-bold uppercase text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-industrial-zinc/85">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ Lengkap --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <x-section-header
                eyebrow="Tanya Jawab"
                title="Pertanyaan yang Sering Diajukan"
                align="center"
            />

            <div class="mt-10 divide-y divide-industrial-zinc rounded-sm border border-industrial-zinc bg-industrial-bg/40" x-data="{ openIdx: 0 }">
                @foreach($faqs as $i => $faq)
                    <div>
                        <button
                            type="button"
                            @click="openIdx = openIdx === {{ $i }} ? null : {{ $i }}"
                            :aria-expanded="(openIdx === {{ $i }}).toString()"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold text-industrial-charcoal transition hover:bg-white"
                        >
                            <span class="text-sm sm:text-base">{{ $faq['question'] }}</span>
                            <svg
                                class="h-5 w-5 shrink-0 text-steel-600 transition-transform duration-200"
                                :class="openIdx === {{ $i }} ? 'rotate-180' : ''"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div x-show="openIdx === {{ $i }}" x-cloak class="border-t border-industrial-zinc/60 bg-white px-5 py-4 text-sm leading-relaxed text-industrial-muted">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner />
</x-layouts.app>
