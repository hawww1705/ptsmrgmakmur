<x-layouts.app
    title="Tentang Kami — Pabrik Seng Semarang Sejak 1971"
    description="Profil PT SEMARANG MAKMUR, pabrik seng plat, seng gelombang, dan seng gulungan di Semarang Barat yang melayani sejak 1971."
>
    <x-page-hero
        eyebrow="Profil Perusahaan • Melayani Sejak 1971"
        title="Tentang PT SEMARANG MAKMUR"
        subtitle="Lebih dari {{ $experienceYears }} tahun menjadi pabrik seng plat, seng gelombang, dan seng gulungan di Kota Semarang untuk kebutuhan perdagangan dan konstruksi."
        :breadcrumbs="[['label' => 'Tentang Kami']]"
    />

    {{-- Profil & Ringkasan Identitas --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                <div class="reveal lg:col-span-7">
                    <x-section-header
                        eyebrow="Mengenal Kami"
                        title="Pabrik Seng Semarang untuk Mitra B2B"
                    />
                    <div class="mt-6 space-y-4 text-base leading-relaxed text-industrial-slate">
                        @foreach($about['intro_paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 border-t border-industrial-zinc pt-6 sm:grid-cols-2">
                        <div class="rounded-sm border border-industrial-zinc bg-industrial-bg p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-steel-600">Tahun Berdiri</p>
                            <p class="mt-1 font-display text-3xl font-extrabold text-industrial-charcoal">
                                {{ config('site.company.founded_year') }}
                                <span class="text-base font-semibold text-industrial-muted">({{ $experienceYears }}+ Tahun)</span>
                            </p>
                        </div>
                        <div class="rounded-sm border border-industrial-zinc bg-industrial-bg p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-steel-600">Lokasi Pabrik</p>
                            <p class="mt-1 text-sm font-semibold text-industrial-charcoal">
                                {{ config('site.company.address.full') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="reveal lg:col-span-5">
                    <div class="industrial-card overflow-hidden">
                        <img
                            src="{{ $about['facilities'][0]['image'] }}"
                            alt="{{ $about['facilities'][0]['alt'] }}"
                            loading="lazy"
                            class="aspect-[4/3] w-full object-cover"
                        >
                        <div class="bg-industrial-charcoal p-6 text-white">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-ambercta-500">Fokus Produksi</p>
                            <p class="mt-2 font-display text-2xl font-bold uppercase">{{ config('site.company.tagline') }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-industrial-zinc/80">
                                Operasional: {{ config('site.company.working_hours.summary') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sejarah / Timeline sejak 1971 --}}
    <section class="border-y border-industrial-zinc bg-industrial-bg py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Jejak Perjalanan"
                    title="Sejarah Sejak 1971"
                    subtitle="Perjalanan panjang PT SEMARANG MAKMUR dalam mendukung ketersediaan material seng di Semarang dan Jawa Tengah."
                />
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($about['timeline'] as $item)
                    <div class="reveal industrial-card relative flex flex-col border-t-4 border-t-steel-600 p-6">
                        <span class="inline-flex w-fit rounded-sm bg-ambercta-500 px-3 py-1 font-display text-xl font-extrabold uppercase text-industrial-charcoal">
                            {{ $item['year'] }}
                        </span>
                        <h3 class="mt-4 font-display text-xl font-bold uppercase text-industrial-charcoal">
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

    {{-- Visi, Misi & Nilai Perusahaan --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Visi & Misi --}}
                <div class="reveal lg:col-span-6">
                    <div class="industrial-card h-full bg-steel-900 p-8 text-white">
                        <p class="eyebrow-label text-ambercta-500">
                            <span class="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true"></span>
                            <span>Visi &amp; Misi</span>
                        </p>

                        <div class="mt-6">
                            <h2 class="font-display text-2xl font-extrabold uppercase text-white">Visi Perusahaan</h2>
                            <p class="mt-3 text-sm leading-relaxed text-industrial-zinc/90">
                                {{ $about['vision'] }}
                            </p>
                        </div>

                        <div class="mt-8 border-t border-white/15 pt-6">
                            <h2 class="font-display text-2xl font-extrabold uppercase text-white">Misi Perusahaan</h2>
                            <ul class="mt-4 space-y-3 text-sm leading-relaxed text-industrial-zinc/90">
                                @foreach($about['missions'] as $mission)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-ambercta-500" aria-hidden="true"></span>
                                        <span>{{ $mission }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Nilai Perusahaan --}}
                <div class="reveal lg:col-span-6">
                    <x-section-header
                        eyebrow="Prinsip Kerja"
                        title="Nilai-Nilai Perusahaan"
                    />
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($about['values'] as $val)
                            <div class="industrial-card p-5">
                                <span class="font-display text-2xl font-extrabold text-steel-600">{{ $val['code'] }}</span>
                                <h3 class="mt-2 font-display text-xl font-bold uppercase text-industrial-charcoal">
                                    {{ $val['title'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-industrial-muted">
                                    {{ $val['description'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fasilitas Pabrik & Proses Produksi --}}
    <section class="border-t border-industrial-zinc bg-industrial-bg py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Infrastruktur Manufaktur"
                    title="Fasilitas Pabrik & Proses Produksi"
                    subtitle="Gambaran lini pengolahan seng plat, seng gelombang, dan seng gulungan di fasilitas produksi kami (foto sementara menggunakan ilustrasi Unsplash — TODO ganti dokumentasi asli pabrik)."
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach($about['facilities'] as $facility)
                    <figure class="reveal group industrial-card overflow-hidden">
                        <div class="aspect-[16/10] overflow-hidden bg-industrial-charcoal">
                            <img
                                src="{{ $facility['image'] }}"
                                alt="{{ $facility['alt'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                        </div>
                        <figcaption class="p-6">
                            <h3 class="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                                {{ $facility['title'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-industrial-muted">
                                {{ $facility['caption'] }}
                            </p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Standar Kualitas & Sertifikasi [ISI] --}}
    <section class="border-t border-industrial-zinc bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal">
                <x-section-header
                    eyebrow="Jaminan Mutu"
                    title="Standar Kualitas & Sertifikasi"
                    subtitle="Bagian ini disiapkan untuk menampilkan sertifikasi resmi dan parameter kontrol kualitas PT SEMARANG MAKMUR tanpa mengarang data."
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach($about['quality_standards'] as $std)
                    <div class="reveal industrial-card border-l-4 border-l-ambercta-500 p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">{{ $std['label'] }}</p>
                        <p class="mt-3 font-display text-3xl font-extrabold text-industrial-charcoal">{{ $std['value'] }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-industrial-muted">{{ $std['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Kunjungan & Kemitraan"
        title="Ingin Menjadi Mitra Toko atau Memesan untuk Proyek?"
    />
</x-layouts.app>
