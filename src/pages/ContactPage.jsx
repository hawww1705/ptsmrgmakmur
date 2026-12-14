import { useSearchParams } from 'react-router-dom';
import { siteData } from '../data/site';
import {
  buildWhatsappUrl,
  findProductBySlug,
  getPhoneHref,
  isPlaceholder,
} from '../utils/site';
import ContactForm from '../components/ContactForm';
import PageHero from '../components/PageHero';
import SeoHead from '../components/SeoHead';

export default function ContactPage() {
  const [searchParams] = useSearchParams();
  const { company, contact } = siteData;

  const productParam = searchParams.get('produk') || '';
  const foundProduct = productParam ? findProductBySlug(productParam) : null;
  const defaultProduct = foundProduct ? foundProduct.name : productParam;

  return (
    <>
      <SeoHead
        title="Kontak & Permintaan Penawaran Harga — Pabrik Seng Semarang"
        description="Hubungi PT SEMARANG MAKMUR di Jl. Simongan No. 102, Semarang Barat atau telepon +62 24 7604285 untuk permintaan penawaran seng plat, seng gelombang, dan seng gulungan."
      />

      <PageHero
        eyebrow="Hubungi Tim Pemasaran Pabrik"
        title="Kontak & Permintaan Penawaran"
        subtitle="Sampaikan kebutuhan produk seng plat, seng gelombang, atau seng gulungan Anda melalui formulir langsung ke WhatsApp / Email, atau kunjungi pabrik kami di Semarang Barat."
        breadcrumbs={[{ label: 'Kontak' }]}
      />

      <section className="bg-industrial-bg py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {/* Formulir Penawaran (Client-Side -> WhatsApp & Mailto) */}
            <div className="lg:col-span-7">
              <ContactForm defaultProduct={defaultProduct} />
            </div>

            {/* Info Kontak Asli */}
            <div className="space-y-6 lg:col-span-5">
              <div className="industrial-card overflow-hidden">
                <div className="bg-steel-900 p-6 text-white">
                  <p className="eyebrow-label text-ambercta-500">
                    <span>Informasi Pabrik &amp; Kantor</span>
                  </p>
                  <h2 className="mt-2 font-display text-3xl font-extrabold uppercase text-white">
                    {company.name}
                  </h2>
                  <p className="mt-1 text-sm text-industrial-zinc/85">
                    {company.tagline} &bull; {company.foundedLabel}
                  </p>
                </div>

                <dl className="divide-y divide-industrial-zinc bg-white p-6 text-sm">
                  <div className="pb-4">
                    <dt className="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">
                      Alamat Pabrik
                    </dt>
                    <dd className="mt-1.5 leading-relaxed text-industrial-charcoal">
                      {company.address.full}
                    </dd>
                    <a
                      href={contact.mapsDirectUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-steel-600 hover:underline"
                    >
                      <span>Buka Petunjuk Arah di Google Maps</span>
                      <span aria-hidden="true">&rarr;</span>
                    </a>
                  </div>

                  <div className="py-4">
                    <dt className="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">
                      Telepon Kantor
                    </dt>
                    <dd className="mt-1.5">
                      <a
                        href={getPhoneHref()}
                        className="font-display text-2xl font-bold text-industrial-charcoal transition hover:text-steel-600"
                      >
                        {contact.phoneDisplay}
                      </a>
                    </dd>
                  </div>

                  <div className="py-4">
                    <dt className="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">
                      WhatsApp Penjualan
                    </dt>
                    <dd className="mt-1.5 flex items-center justify-between gap-3">
                      <span className="font-medium text-industrial-charcoal">
                        {isPlaceholder(contact.whatsappDisplay) ? (
                          <span className="rounded bg-ambercta-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">
                            {contact.whatsappDisplay}
                          </span>
                        ) : (
                          contact.whatsappDisplay
                        )}
                      </span>
                      <a
                        href={buildWhatsappUrl()}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="text-xs font-bold uppercase tracking-wider text-steel-600 hover:underline"
                      >
                        Chat Langsung &rarr;
                      </a>
                    </dd>
                  </div>

                  <div className="py-4">
                    <dt className="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">
                      Email
                    </dt>
                    <dd className="mt-1.5">
                      {isPlaceholder(contact.email) ? (
                        <span className="rounded bg-ambercta-500/15 px-2 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">
                          {contact.email}
                        </span>
                      ) : (
                        <a
                          href={`mailto:${contact.email}`}
                          className="font-medium text-steel-600 hover:underline"
                        >
                          {contact.email}
                        </a>
                      )}
                    </dd>
                  </div>

                  <div className="pt-4">
                    <dt className="text-xs font-semibold uppercase tracking-[0.18em] text-steel-600">
                      Jam Operasional
                    </dt>
                    <dd className="mt-1.5 space-y-1 text-industrial-slate">
                      <p className="font-medium text-industrial-charcoal">
                        {company.workingHours.weekdays}
                      </p>
                      <p className="text-industrial-muted">{company.workingHours.weekend}</p>
                    </dd>
                  </div>
                </dl>
              </div>
            </div>
          </div>

          {/* Embed Google Maps Lokasi Pabrik */}
          <div className="industrial-card mt-12 overflow-hidden">
            <div className="flex flex-col justify-between gap-2 border-b border-industrial-zinc bg-white px-6 py-4 sm:flex-row sm:items-center">
              <div>
                <h2 className="font-display text-2xl font-bold uppercase text-industrial-charcoal">
                  Lokasi Pabrik {company.name}
                </h2>
                <p className="text-xs text-industrial-muted">{company.address.full}</p>
              </div>
              <a
                href={contact.mapsDirectUrl}
                target="_blank"
                rel="noopener noreferrer"
                className="btn-outline-steel !px-4 !py-2 !text-xs"
              >
                Lihat Peta Lebih Besar
              </a>
            </div>
            <div className="aspect-[16/9] w-full bg-industrial-zinc/30 sm:aspect-[21/8]">
              <iframe
                src={contact.mapsEmbedUrl}
                title="Peta Lokasi Pabrik PT SEMARANG MAKMUR di Jl. Simongan No. 102, Semarang Barat"
                className="h-full w-full border-0"
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
                allowFullScreen
              />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
