import { Link } from 'react-router-dom';
import { Check } from 'lucide-react';
import { siteData } from '../data/site';
import { buildWhatsappUrl } from '../utils/site';
import CtaBanner from '../components/CtaBanner';
import FaqAccordion from '../components/FaqAccordion';
import PageHero from '../components/PageHero';
import Reveal from '../components/Reveal';
import SectionHeader from '../components/SectionHeader';
import SeoHead from '../components/SeoHead';

export default function ServicesPage() {
  const { services, orderSteps, faqs, company } = siteData;

  return (
    <>
      <SeoHead
        title="Layanan Pabrik — Partai Besar, Potong Ukuran & Pengiriman"
        description="Layanan PT SEMARANG MAKMUR meliputi penjualan seng partai besar dan eceran, pemotongan sesuai ukuran, koordinasi pengiriman, dan konsultasi material."
      />

      <PageHero
        eyebrow="Solusi Pengadaan B2B"
        title={`Layanan ${company.name}`}
        subtitle="Mendukung kelancaran bisnis toko bangunan, distributor, dan kontraktor proyek melalui layanan pabrik yang praktis dan transparan."
        breadcrumbs={[{ label: 'Layanan' }]}
      />

      <section className="bg-industrial-bg py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="space-y-8">
            {services.map((service, idx) => {
              const isEven = idx % 2 === 1;
              return (
                <Reveal key={service.number}>
                  <article className="industrial-card overflow-hidden">
                    <div className="grid grid-cols-1 lg:grid-cols-12">
                      <div
                        className={`relative min-h-[240px] bg-industrial-charcoal lg:col-span-5 ${
                          isEven ? 'lg:order-2' : ''
                        }`}
                      >
                        <img
                          src={service.image}
                          alt={service.imageAlt}
                          loading="lazy"
                          className="h-full w-full object-cover"
                        />
                        <div
                          className="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/70 via-transparent to-transparent"
                          aria-hidden="true"
                        />
                        <span className="absolute left-5 top-5 rounded-sm bg-ambercta-500 px-3 py-1 font-display text-2xl font-extrabold text-industrial-charcoal shadow">
                          {service.number}
                        </span>
                      </div>

                      <div
                        className={`flex flex-col justify-center p-6 sm:p-8 lg:col-span-7 lg:p-10 ${
                          isEven ? 'lg:order-1' : ''
                        }`}
                      >
                        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">
                          {service.badge}
                        </p>
                        <h2 className="mt-2 font-display text-3xl font-extrabold uppercase text-industrial-charcoal sm:text-4xl">
                          {service.title}
                        </h2>
                        <p className="mt-3 text-base leading-relaxed text-industrial-slate">
                          {service.description}
                        </p>

                        <ul className="mt-5 space-y-2.5 border-t border-industrial-zinc/80 pt-5 text-sm text-industrial-slate">
                          {service.highlights.map((hl) => (
                            <li key={hl} className="flex items-start gap-2.5">
                              <Check
                                className="mt-0.5 h-5 w-5 shrink-0 text-steel-600"
                                aria-hidden="true"
                              />
                              <span>{hl}</span>
                            </li>
                          ))}
                        </ul>

                        <div className="mt-6 flex flex-wrap items-center gap-3">
                          <a
                            href={buildWhatsappUrl(
                              `Halo ${company.name}, saya ingin menanyakan layanan: ${service.title}`
                            )}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="btn-steel !px-5 !py-2.5 !text-xs"
                          >
                            Tanya Layanan Ini via WhatsApp
                          </a>
                          <Link
                            to="/kontak"
                            className="text-xs font-semibold uppercase tracking-wider text-steel-600 hover:underline"
                          >
                            Isi Formulir Penawaran &rarr;
                          </Link>
                        </div>
                      </div>
                    </div>
                  </article>
                </Reveal>
              );
            })}
          </div>
        </div>
      </section>

      <section className="border-y border-industrial-zinc bg-industrial-charcoal py-16 text-white sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader eyebrow="Tahapan Pengadaan" title="Cara Memulai Pemesanan" theme="dark" />

          <div className="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            {orderSteps.map((step) => (
              <div
                key={step.step}
                className="rounded-sm border border-white/15 bg-white/[0.03] p-6"
              >
                <span className="font-display text-3xl font-extrabold text-ambercta-500">
                  {step.step}
                </span>
                <h3 className="mt-3 font-display text-xl font-bold uppercase text-white">
                  {step.title}
                </h3>
                <p className="mt-2 text-sm leading-relaxed text-industrial-zinc/85">
                  {step.description}
                </p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="bg-white py-16 sm:py-20">
        <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
          <SectionHeader
            eyebrow="Tanya Jawab"
            title="Pertanyaan yang Sering Diajukan"
            align="center"
          />

          <div className="mt-10">
            <FaqAccordion items={faqs} />
          </div>
        </div>
      </section>

      <CtaBanner />
    </>
  );
}
