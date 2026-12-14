import { siteData } from '../data/site';
import { getExperienceYears } from '../utils/site';
import CtaBanner from '../components/CtaBanner';
import PageHero from '../components/PageHero';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import SeoHead from '../components/SeoHead';

export default function AboutPage() {
  const experienceYears = getExperienceYears();
  const { about, company } = siteData;

  return (
    <>
      <SeoHead
        title="Tentang Kami — Pabrik Seng Semarang Sejak 1971"
        description="Profil PT SEMARANG MAKMUR, pabrik seng plat, seng gelombang, dan seng gulungan di Semarang Barat yang melayani sejak 1971."
      />

      <PageHero
        eyebrow="Profil Perusahaan • Melayani Sejak 1971"
        title={`Tentang ${company.name}`}
        subtitle={`Lebih dari ${experienceYears} tahun menjadi pabrik seng plat, seng gelombang, dan seng gulungan di Kota Semarang untuk kebutuhan perdagangan dan konstruksi.`}
        breadcrumbs={[{ label: 'Tentang Kami' }]}
      />

      {/* Profil & Ringkasan */}
      <section className="bg-white py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-12 lg:grid-cols-12">
            <Reveal className="lg:col-span-7">
              <SectionHeader
                eyebrow="Mengenal Kami"
                title="Pabrik Seng Semarang untuk Mitra B2B"
              />
              <div className="mt-6 space-y-4 text-base leading-relaxed text-industrial-slate">
                {about.introParagraphs.map((paragraph, idx) => (
                  <p key={idx}>{paragraph}</p>
                ))}
              </div>

              <div className="mt-8 grid grid-cols-1 gap-4 border-t border-industrial-zinc pt-6 sm:grid-cols-2">
                <div className="rounded-sm border border-industrial-zinc bg-industrial-bg p-4">
                  <p className="text-xs font-semibold uppercase tracking-widest text-steel-600">
                    Tahun Berdiri
                  </p>
                  <p className="mt-1 font-display text-3xl font-extrabold text-industrial-charcoal">
                    {company.foundedYear}{' '}
                    <span className="text-base font-semibold text-industrial-muted">
                      ({experienceYears}+ Tahun)
                    </span>
                  </p>
                </div>
                <div className="rounded-sm border border-industrial-zinc bg-industrial-bg p-4">
                  <p className="text-xs font-semibold uppercase tracking-widest text-steel-600">
                    Lokasi Pabrik
                  </p>
                  <p className="mt-1 text-sm font-semibold text-industrial-charcoal">
                    {company.address.full}
                  </p>
                </div>
              </div>
            </Reveal>

            <Reveal className="lg:col-span-5">
              <div className="industrial-card overflow-hidden">
                <img
                  src={about.facilities[0].image}
                  alt={about.facilities[0].alt}
                  loading="lazy"
                  className="aspect-[4/3] w-full object-cover"
                />
                <div className="bg-industrial-charcoal p-6 text-white">
                  <p className="text-xs font-semibold uppercase tracking-[0.2em] text-ambercta-500">
                    Fokus Produksi
                  </p>
                  <p className="mt-2 font-display text-2xl font-bold uppercase">
                    {company.tagline}
                  </p>
                  <p className="mt-2 text-xs leading-relaxed text-industrial-zinc/80">
                    Operasional: {company.workingHours.summary}
                  </p>
                </div>
              </div>
            </Reveal>
          </div>
        </div>
      </section>

      {/* Sejarah Timeline */}
      <section className="border-y border-industrial-zinc bg-industrial-bg py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Jejak Perjalanan"
              title="Sejarah Sejak 1971"
              subtitle="Perjalanan panjang PT SEMARANG MAKMUR dalam mendukung ketersediaan material seng di Semarang dan Jawa Tengah."
            />
          </Reveal>

          <div className="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            {about.timeline.map((item, idx) => (
              <Reveal
                key={idx}
                className="industrial-card relative flex flex-col border-t-4 border-t-steel-600 p-6"
              >
                <span className="inline-flex w-fit rounded-sm bg-ambercta-500 px-3 py-1 font-display text-xl font-extrabold uppercase text-industrial-charcoal">
                  {item.year}
                </span>
                <h3 className="mt-4 font-display text-xl font-bold uppercase text-industrial-charcoal">
                  {item.title}
                </h3>
                <p className="mt-2.5 text-sm leading-relaxed text-industrial-muted">
                  {item.description}
                </p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* Visi, Misi & Nilai */}
      <section className="bg-white py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <Reveal className="lg:col-span-6">
              <div className="industrial-card h-full bg-steel-900 p-8 text-white">
                <p className="eyebrow-label text-ambercta-500">
                  <span className="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true" />
                  <span>Visi &amp; Misi</span>
                </p>

                <div className="mt-6">
                  <h2 className="font-display text-2xl font-extrabold uppercase text-white">
                    Visi Perusahaan
                  </h2>
                  <p className="mt-3 text-sm leading-relaxed text-industrial-zinc/90">
                    {about.vision}
                  </p>
                </div>

                <div className="mt-8 border-t border-white/15 pt-6">
                  <h2 className="font-display text-2xl font-extrabold uppercase text-white">
                    Misi Perusahaan
                  </h2>
                  <ul className="mt-4 space-y-3 text-sm leading-relaxed text-industrial-zinc/90">
                    {about.missions.map((mission, idx) => (
                      <li key={idx} className="flex items-start gap-3">
                        <span
                          className="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-ambercta-500"
                          aria-hidden="true"
                        />
                        <span>{mission}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            </Reveal>

            <Reveal className="lg:col-span-6">
              <SectionHeader eyebrow="Prinsip Kerja" title="Nilai-Nilai Perusahaan" />
              <div className="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                {about.values.map((val) => (
                  <div key={val.code} className="industrial-card p-5">
                    <span className="font-display text-2xl font-extrabold text-steel-600">
                      {val.code}
                    </span>
                    <h3 className="mt-2 font-display text-xl font-bold uppercase text-industrial-charcoal">
                      {val.title}
                    </h3>
                    <p className="mt-2 text-sm leading-relaxed text-industrial-muted">
                      {val.description}
                    </p>
                  </div>
                ))}
              </div>
            </Reveal>
          </div>
        </div>
      </section>

      {/* Fasilitas Pabrik */}
      <section className="border-t border-industrial-zinc bg-industrial-bg py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Infrastruktur Manufaktur"
              title="Fasilitas Pabrik & Proses Produksi"
              subtitle="Gambaran lini pengolahan seng plat, seng gelombang, dan seng gulungan di fasilitas produksi kami (foto sementara menggunakan ilustrasi Unsplash — TODO ganti dokumentasi asli pabrik)."
            />
          </Reveal>

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            {about.facilities.map((facility) => (
              <Reveal key={facility.title}>
                <figure className="group industrial-card overflow-hidden">
                  <div className="aspect-[16/10] overflow-hidden bg-industrial-charcoal">
                    <img
                      src={facility.image}
                      alt={facility.alt}
                      loading="lazy"
                      className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                  </div>
                  <figcaption className="p-6">
                    <h3 className="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                      {facility.title}
                    </h3>
                    <p className="mt-2 text-sm leading-relaxed text-industrial-muted">
                      {facility.caption}
                    </p>
                  </figcaption>
                </figure>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      {/* Standar Kualitas */}
      <section className="border-t border-industrial-zinc bg-white py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <Reveal>
            <SectionHeader
              eyebrow="Jaminan Mutu"
              title="Standar Kualitas & Sertifikasi"
              subtitle="Bagian ini disiapkan untuk menampilkan sertifikasi resmi dan parameter kontrol kualitas PT SEMARANG MAKMUR tanpa mengarang data."
            />
          </Reveal>

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            {about.qualityStandards.map((std) => (
              <Reveal
                key={std.label}
                className="industrial-card border-l-4 border-l-ambercta-500 p-6"
              >
                <p className="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">
                  {std.label}
                </p>
                <p className="mt-3 font-display text-3xl font-extrabold text-industrial-charcoal">
                  {std.value}
                </p>
                <p className="mt-3 text-sm leading-relaxed text-industrial-muted">
                  {std.description}
                </p>
              </Reveal>
            ))}
          </div>
        </div>
      </section>

      <CtaBanner
        eyebrow="Kunjungan & Kemitraan"
        title="Ingin Menjadi Mitra Toko atau Memesan untuk Proyek?"
      />
    </>
  );
}
