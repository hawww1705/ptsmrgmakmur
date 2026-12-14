import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Clock,
  Factory,
  Layers,
  ShieldCheck,
  Truck,
  Warehouse,
} from 'lucide-react';
import { siteData } from '../data/site';
import {
  buildWhatsappUrl,
  getExperienceYears,
  getFeaturedProducts,
  getPhoneHref,
} from '../utils/site';
import CtaBanner from '../components/CtaBanner';
import FaqAccordion from '../components/FaqAccordion';
import ProductCard from '../components/ProductCard';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import SeoHead from '../components/SeoHead';
import StatCounter from '../components/StatCounter';
import WhatsappIcon from '../components/WhatsappIcon';

const iconMap = {
  factory: Factory,
  shield: ShieldCheck,
  warehouse: Warehouse,
  truck: Truck,
  layers: Layers,
  clock: Clock,
};

export default function HomePage() {
  const experienceYears = getExperienceYears();
  const featuredProducts = getFeaturedProducts();
  const {
    hero,
    stats,
    whyChooseUs,
    orderSteps,
    shippingCoverage,
    testimonials,
    faqs,
    articles,
    contact,
    company,
  } = siteData;

  const resolvedStats = stats.map((stat) =>
    stat.type === 'experienceYears' ? { ...stat, value: experienceYears } : stat
  );

  return (
    <>
      <SeoHead
        title="Pabrik Seng Plat, Gelombang & Gulungan di Semarang"
        description={company.seo.defaultDescription}
      />

      {/* 1. HERO FULL-SCREEN */}
      <section className="relative flex min-h-screen items-center overflow-hidden bg-industrial-charcoal pt-20 text-white">
        <img
          src={hero.image}
          alt={hero.imageAlt}
          fetchPriority="high"
          className="absolute inset-0 h-full w-full object-cover object-center"
        />
        <div
          className="absolute inset-0 bg-gradient-to-r from-industrial-charcoal/95 via-industrial-charcoal/80 to-steel-900/60"
          aria-hidden="true"
        />

        <div className="relative mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-28">
          <div className="max-w-3xl">
            <div className="inline-flex items-center gap-2.5 rounded-sm border border-ambercta-500/40 bg-industrial-charcoal/70 px-3.5 py-1.5 backdrop-blur-sm">
              <span
                className="h-2 w-2 shrink-0 rounded-full bg-ambercta-500"
                aria-hidden="true"
              />
              <span className="text-xs font-semibold uppercase tracking-[0.22em] text-ambercta-400">
                {hero.eyebrow}
              </span>
            </div>

            <h1 className="mt-6 font-display text-4xl font-extrabold uppercase leading-[1.02] tracking-tight text-white sm:text-6xl lg:text-7xl">
              {hero.headline}
            </h1>

            <p className="mt-6 max-w-2xl text-base leading-relaxed text-industrial-zinc sm:text-lg lg:text-xl">
              {hero.subheadline}
            </p>

            <div className="mt-9 flex flex-col gap-3.5 sm:flex-row sm:items-center">
              <Link to="/produk" className="btn-steel">
                <span>Lihat Produk</span>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </Link>

              <a
                href={buildWhatsappUrl()}
                target="_blank"
                rel="noopener noreferrer"
                className="btn-amber"
              >
                <WhatsappIcon className="h-5 w-5" />
                <span>Minta Penawaran via WhatsApp</span>
              </a>
            </div>

            <div className="mt-12 grid max-w-2xl grid-cols-1 gap-4 border-t border-white/15 pt-6 text-xs text-industrial-zinc/90 sm:grid-cols-3">
              <div>
                <p className="uppercase tracking-widest text-industrial-zinc/65">Lokasi Pabrik</p>
                <p className="mt-1 font-semibold text-white">
                  Jl. Simongan No. 102, Semarang Barat
                </p>
              </div>
              <div>
                <p className="uppercase tracking-widest text-industrial-zinc/65">Telepon Kantor</p>
                <p className="mt-1 font-semibold text-white">
                  <a href={getPhoneHref()} className="hover:text-ambercta-400">
                    {contact.phoneDisplay}
                  </a>
                </p>
              </div>
              <div>
                <p className="uppercase tracking-widest text-industrial-zinc/65">Jam Operasional</p>
                <p className="mt-1 font-semibold text-white">Senin–Jumat, 08.00–17.00 WIB</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 2. STRIP ANGKA STATISTIK (COUNT-UP) */}
      <section className="border-b border-industrial-zinc bg-steel-900 text-white" aria-label="Statistik Perusahaan">
        <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
          <div className="grid grid-cols-1 divide-y divide-white/10 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            {resolvedStats.map((stat) => (
              <div key={stat.label} className="px-4 py-5 first:pt-2 last:pb-2 sm:px-6 sm:py-4 lg:py-2">
                <div className="flex items-baseline gap-2">
                  <StatCounter value={stat.value} suffix={stat.suffix || ''} />
                  {stat.unit && (
                    <span className="text-xs font-semibold uppercase tracking-widest text-industrial-zinc/80">
                      {stat.unit}
                    </span>
                  )}
                </div>
                <p className="mt-1.5 text-sm font-semibold uppercase tracking-wider text-white">
                  {stat.label}
                </p>
                {stat.note && <p className="mt-1 text-xs text-industrial-zinc/70">{stat.note}</p>}
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 3. TIGA KARTU PRODUK UTAMA */}
      <section className="bg-industrial-bg py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <SectionHeader
              eyebrow="Katalog Produk Pabrik"
              title="Tiga Lini Produk Seng Utama"
              subtitle="Diproduksi langsung dari pabrik PT SEMARANG MAKMUR untuk memenuhi standar pengadaan toko bangunan, proyek konstruksi, dan distributor."
            />
            <div className="shrink-0">
              <Link to="/produk" className="btn-outline-steel">
                <span>Lihat Semua Produk</span>
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </Link>
            </div>
          </Reveal>

          <div className="mt-12 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            {featuredProducts.map((product) => (
              <Reveal key={product.slug}>
                <ProductCard product={product} />
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* 4. KENAPA MEMILIH KAMI */}
      <section className="border-y border-industrial-zinc bg-white py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Keunggulan Mitra B2B"
              title="Kenapa Memilih PT SEMARANG MAKMUR"
              subtitle="Komitmen manufaktur sejak 1971 menghadirkan kepastian pasokan, efisiensi harga pabrik, dan layanan responsif bagi setiap mitra usaha."
            />
          </Reveal>

          <div className="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {whyChooseUs.map((item) => {
              const IconComp = iconMap[item.icon] || Clock;
              return (
                <Reveal key={item.title} className="industrial-card flex flex-col p-6 hover:border-steel-600/50">
                  <div className="flex h-12 w-12 items-center justify-center rounded-sm bg-steel-600 text-ambercta-500 shadow-sm">
                    <IconComp className="h-6 w-6" aria-hidden="true" />
                  </div>
                  <h3 className="mt-5 font-display text-2xl font-bold uppercase text-industrial-charcoal">
                    {item.title}
                  </h3>
                  <p className="mt-2.5 text-sm leading-relaxed text-industrial-muted">
                    {item.description}
                  </p>
                </Reveal>
              );
            })}
          </div>
        </div>
      </section>

      {/* 5. ALUR PEMESANAN 4 LANGKAH */}
      <section className="bg-industrial-charcoal py-20 text-white sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Proses Pemesanan B2B"
              title="Alur Pemesanan Mudah dalam 4 Langkah"
              subtitle="Dirancang agar pengadaan stok toko bangunan dan material proyek Anda berjalan cepat, jelas, dan tepat waktu."
              theme="dark"
            />
          </Reveal>

          <div className="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            {orderSteps.map((step) => (
              <Reveal
                key={step.step}
                className="relative flex flex-col rounded-sm border border-white/15 bg-white/[0.03] p-6"
              >
                <div className="flex items-center justify-between">
                  <span className="font-display text-4xl font-extrabold text-ambercta-500">
                    {step.step}
                  </span>
                  <span className="ml-4 h-px flex-1 bg-white/15" aria-hidden="true" />
                </div>
                <h3 className="mt-5 font-display text-2xl font-bold uppercase text-white">
                  {step.title}
                </h3>
                <p className="mt-2.5 text-sm leading-relaxed text-industrial-zinc/85">
                  {step.description}
                </p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* 6. AREA JANGKAUAN PENGIRIMAN */}
      <section className="bg-industrial-bg py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <Reveal className="lg:col-span-6">
              <SectionHeader
                eyebrow="Distribusi & Logistik"
                title={shippingCoverage.headline}
                subtitle={shippingCoverage.subtitle}
              />

              <div className="mt-8 space-y-4">
                {shippingCoverage.regions.map((region) => (
                  <div key={region.zone} className="industrial-card border-l-4 border-l-steel-600 p-5">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                      <h3 className="font-display text-xl font-bold uppercase text-industrial-charcoal">
                        {region.zone}
                      </h3>
                      <span className="rounded-sm bg-steel-50 px-2.5 py-1 text-xs font-semibold text-steel-700">
                        Estimasi: {region.leadTime}
                      </span>
                    </div>
                    <p className="mt-2 text-sm leading-relaxed text-industrial-muted">
                      {region.cities}
                    </p>
                  </div>
                ))}
              </div>

              <div className="mt-7">
                <Link to="/kontak" className="btn-steel">
                  <span>Cek Jadwal &amp; Pengiriman ke Kota Anda</span>
                </Link>
              </div>
            </Reveal>

            <Reveal className="lg:col-span-6">
              <div className="industrial-card overflow-hidden">
                <div className="relative aspect-[16/10] bg-industrial-charcoal">
                  <img
                    src={shippingCoverage.image}
                    alt={shippingCoverage.imageAlt}
                    loading="lazy"
                    className="h-full w-full object-cover"
                  />
                  <div
                    className="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/85 via-industrial-charcoal/20 to-transparent"
                    aria-hidden="true"
                  />
                  <div className="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                      <p className="text-[11px] font-semibold uppercase tracking-[0.2em] text-ambercta-400">
                        Titik Pengiriman Pabrik
                      </p>
                      <p className="mt-0.5 font-display text-xl font-bold uppercase text-white">
                        {shippingCoverage.hub}
                      </p>
                    </div>
                    <span className="rounded-sm bg-steel-600 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white">
                      Jawa Tengah Hub
                    </span>
                  </div>
                </div>

                <div className="bg-industrial-bg/70 p-6">
                  <p className="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">
                    Skema Distribusi
                  </p>
                  <div className="mt-4 grid grid-cols-3 gap-3 text-center">
                    <div className="rounded-sm border border-industrial-zinc bg-white p-3">
                      <p className="font-display text-lg font-bold uppercase text-steel-700">
                        Semarang
                      </p>
                      <p className="mt-0.5 text-[11px] text-industrial-muted">Pabrik &amp; Lokal</p>
                    </div>
                    <div className="rounded-sm border border-industrial-zinc bg-white p-3">
                      <p className="font-display text-lg font-bold uppercase text-steel-700">
                        Jateng &amp; DIY
                      </p>
                      <p className="mt-0.5 text-[11px] text-industrial-muted">Antar Kota [ISI]</p>
                    </div>
                    <div className="rounded-sm border border-industrial-zinc bg-white p-3">
                      <p className="font-display text-lg font-bold uppercase text-steel-700">
                        Luar Daerah
                      </p>
                      <p className="mt-0.5 text-[11px] text-industrial-muted">Ekspedisi [ISI]</p>
                    </div>
                  </div>
                </div>
              </div>
            </Reveal>
          </div>
        </div>
      </section>

      {/* 7. TESTIMONI & FAQ SINGKAT */}
      <section className="border-t border-industrial-zinc bg-white py-20 sm:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Kepercayaan Mitra"
              title="Testimoni Pelanggan B2B"
              subtitle="Slot testimoni resmi dari mitra toko bangunan, kontraktor, dan distributor PT SEMARANG MAKMUR (TODO: ganti dengan data klien asli)."
            />
          </Reveal>

          <div className="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-3">
            {testimonials.map((testi, idx) => (
              <Reveal key={idx}>
                <blockquote className="industrial-card flex h-full flex-col justify-between p-6">
                  <div>
                    <svg
                      className="h-8 w-8 text-ambercta-500/80"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      aria-hidden="true"
                    >
                      <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                    </svg>
                    <p className="mt-4 text-sm leading-relaxed text-industrial-slate">
                      {testi.quote}
                    </p>
                  </div>

                  <footer className="mt-6 border-t border-industrial-zinc/70 pt-4">
                    <p className="font-display text-lg font-bold uppercase text-industrial-charcoal">
                      {testi.author}
                    </p>
                    <p className="text-xs text-industrial-muted">
                      {testi.company} &bull; {testi.city}
                    </p>
                  </footer>
                </blockquote>
              </Reveal>
            ))}
          </div>

          <div className="mt-20 grid grid-cols-1 gap-10 border-t border-industrial-zinc pt-16 lg:grid-cols-12">
            <Reveal className="lg:col-span-4">
              <SectionHeader
                eyebrow="Pertanyaan Umum"
                title="FAQ Pemesanan"
                subtitle="Informasi ringkas seputar pembelian, penawaran harga, dan pengambilan barang di pabrik."
              />
              <div className="mt-6">
                <Link
                  to="/layanan"
                  className="text-sm font-semibold text-steel-600 hover:text-steel-800 hover:underline"
                >
                  Lihat detail layanan &amp; FAQ lengkap &rarr;
                </Link>
              </div>
            </Reveal>

            <Reveal className="lg:col-span-8">
              <FaqAccordion items={faqs.slice(0, 4)} />
            </Reveal>
          </div>
        </div>
      </section>

      {/* 8. ARTIKEL EDUKASI MATERIAL */}
      <section className="border-t border-industrial-zinc bg-industrial-bg py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <SectionHeader
              eyebrow="Wawasan Material"
              title="Panduan & Artikel Seputar Seng"
              subtitle="Referensi praktis memilih ketebalan, membedakan profil plat dan gelombang, hingga perawatan atap seng."
            />
            <div className="shrink-0">
              <Link to="/artikel" className="btn-outline-steel">
                Semua Artikel
              </Link>
            </div>
          </Reveal>

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            {articles.map((article) => (
              <Reveal key={article.slug}>
                <article className="group industrial-card flex h-full flex-col overflow-hidden hover:border-steel-600/60">
                  <Link
                    to={`/artikel/${article.slug}`}
                    className="block aspect-[16/10] overflow-hidden bg-industrial-charcoal"
                  >
                    <img
                      src={article.image}
                      alt={article.imageAlt}
                      loading="lazy"
                      className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                  </Link>
                  <div className="flex flex-1 flex-col p-6">
                    <div className="flex items-center gap-3 text-xs text-industrial-muted">
                      <span className="font-semibold uppercase tracking-wider text-steel-600">
                        {article.category}
                      </span>
                      <span aria-hidden="true">&bull;</span>
                      <span>{article.readTime}</span>
                    </div>
                    <h3 className="mt-2.5 font-display text-xl font-bold uppercase leading-snug text-industrial-charcoal group-hover:text-steel-600">
                      <Link to={`/artikel/${article.slug}`}>{article.title}</Link>
                    </h3>
                    <p className="mt-2.5 flex-1 text-sm leading-relaxed text-industrial-muted">
                      {article.excerpt}
                    </p>
                    <Link
                      to={`/artikel/${article.slug}`}
                      className="mt-4 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-steel-600 hover:text-steel-800"
                    >
                      <span>Baca Selengkapnya</span>
                      <span aria-hidden="true">&rarr;</span>
                    </Link>
                  </div>
                </article>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* 9. CTA BESAR */}
      <CtaBanner />
    </>
  );
}
