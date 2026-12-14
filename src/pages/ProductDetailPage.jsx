import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { Check } from 'lucide-react';
import { siteData } from '../data/site';
import {
  buildProductWhatsappUrl,
  findProductBySlug,
  getPhoneHref,
  getRelatedProducts,
  isPlaceholder,
} from '../utils/site';
import CtaBanner from '../components/CtaBanner';
import PageHero from '../components/PageHero';
import ProductCard from '../components/ProductCard';
import SectionHeader from '../components/SectionHeader';
import SeoHead from '../components/SeoHead';
import WhatsappIcon from '../components/WhatsappIcon';
import NotFoundPage from './NotFoundPage';

export default function ProductDetailPage() {
  const { slug } = useParams();
  const product = findProductBySlug(slug);
  const [activeIndex, setActiveIndex] = useState(0);

  useEffect(() => {
    setActiveIndex(0);
  }, [slug]);

  if (!product) {
    return <NotFoundPage />;
  }

  const gallery =
    product.gallery && product.gallery.length > 0
      ? product.gallery
      : [{ url: product.image, alt: product.imageAlt || product.name }];
  const currentImg = gallery[activeIndex] || gallery[0];
  const waProductUrl = buildProductWhatsappUrl(product.name);
  const relatedProducts = getRelatedProducts(product.slug, 3);
  const { company, contact } = siteData;

  const productSchema = {
    '@context': 'https://schema.org',
    '@type': 'Product',
    name: `${product.name} — ${company.name}`,
    description: product.description,
    image: product.image,
    category: product.categoryName,
    brand: { '@type': 'Brand', name: company.name },
    manufacturer: { '@type': 'Organization', name: company.name },
  };

  return (
    <>
      <SeoHead
        title={`${product.name} — Pabrik Seng Semarang`}
        description={`${product.summary} Diproduksi langsung oleh ${company.name} di Semarang.`}
        ogImage={product.image}
        extraSchema={productSchema}
      />

      <PageHero
        eyebrow={`${product.categoryName} • ${company.name}`}
        title={product.name}
        subtitle={product.summary}
        breadcrumbs={[
          { label: 'Produk', to: '/produk' },
          { label: product.name },
        ]}
      />

      <section className="bg-white py-14 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {/* Galeri Gambar */}
            <div className="lg:col-span-6">
              <div className="industrial-card overflow-hidden">
                <div className="relative aspect-[4/3] bg-industrial-charcoal">
                  <img
                    src={currentImg.url}
                    alt={currentImg.alt}
                    className="h-full w-full object-cover"
                  />
                  <span className="absolute left-4 top-4 rounded-sm bg-steel-600/95 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-white">
                    {product.categoryName}
                  </span>
                </div>
              </div>

              {gallery.length > 1 && (
                <div className="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4">
                  {gallery.map((img, idx) => (
                    <button
                      key={idx}
                      type="button"
                      onClick={() => setActiveIndex(idx)}
                      aria-label={`Lihat gambar ${idx + 1} untuk ${product.name}`}
                      className={`overflow-hidden rounded-sm border-2 bg-industrial-charcoal transition ${
                        activeIndex === idx
                          ? 'border-ambercta-500 ring-2 ring-ambercta-500/40'
                          : 'border-industrial-zinc opacity-75 hover:opacity-100'
                      }`}
                    >
                      <img
                        src={img.url}
                        alt={img.alt}
                        loading="lazy"
                        className="aspect-[4/3] h-full w-full object-cover"
                      />
                    </button>
                  ))}
                </div>
              )}
            </div>

            {/* Detail & Aksi */}
            <div className="lg:col-span-6">
              <div className="inline-flex items-center gap-2 rounded-sm bg-steel-50 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-steel-700">
                <span>{product.badge || 'Produk Pabrik'}</span>
              </div>

              <h2 className="mt-4 font-display text-3xl font-extrabold uppercase text-industrial-charcoal sm:text-4xl">
                Deskripsi Produk
              </h2>
              <p className="mt-3 text-base leading-relaxed text-industrial-slate">
                {product.description}
              </p>

              {product.uses && product.uses.length > 0 && (
                <div className="mt-7 border-t border-industrial-zinc pt-6">
                  <h3 className="font-display text-xl font-bold uppercase text-industrial-charcoal">
                    Kegunaan &amp; Aplikasi Utama
                  </h3>
                  <ul className="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    {product.uses.map((use) => (
                      <li key={use} className="flex items-start gap-2.5 text-sm text-industrial-slate">
                        <Check className="mt-0.5 h-5 w-5 shrink-0 text-steel-600" aria-hidden="true" />
                        <span>{use}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              )}

              <div className="mt-8 flex flex-col gap-3 border-t border-industrial-zinc pt-7 sm:flex-row">
                <a
                  href={waProductUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-amber flex-1"
                >
                  <WhatsappIcon className="h-5 w-5" />
                  <span>Tanya Produk Ini via WhatsApp</span>
                </a>

                <Link
                  to={`/kontak?produk=${encodeURIComponent(product.slug)}`}
                  className="btn-outline-steel"
                >
                  Minta Penawaran Proyek
                </Link>
              </div>

              <p className="mt-3 text-xs text-industrial-muted">
                Atau hubungi langsung telepon kantor{' '}
                <a href={getPhoneHref()} className="font-semibold text-steel-600 hover:underline">
                  {contact.phoneDisplay}
                </a>{' '}
                ({company.workingHours.weekdays}).
              </p>
            </div>
          </div>

          {/* Tabel Spesifikasi */}
          <div className="mt-14 border-t border-industrial-zinc pt-12">
            <SectionHeader
              eyebrow="Data Teknis"
              title={`Tabel Spesifikasi ${product.name}`}
              subtitle="Nilai bertanda [ISI] perlu dilengkapi sesuai katalog ukuran resmi pabrik pada file src/data/site.js."
            />

            <div className="mt-7 overflow-hidden rounded-sm border border-industrial-zinc">
              <div className="overflow-x-auto">
                <table className="min-w-full divide-y divide-industrial-zinc text-left text-sm">
                  <thead className="bg-steel-900 text-xs font-semibold uppercase tracking-wider text-white">
                    <tr>
                      <th scope="col" className="w-1/3 px-6 py-4">
                        Parameter Spesifikasi
                      </th>
                      <th scope="col" className="px-6 py-4">
                        Keterangan / Ukuran
                      </th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-industrial-zinc bg-white">
                    {Object.entries(product.specs || {}).map(([label, value]) => (
                      <tr key={label} className="odd:bg-white even:bg-industrial-bg/50">
                        <th scope="row" className="px-6 py-4 font-semibold text-industrial-charcoal">
                          {label}
                        </th>
                        <td className="px-6 py-4 text-industrial-slate">
                          {isPlaceholder(value) ? (
                            <span className="inline-flex items-center rounded-sm border border-ambercta-500/40 bg-ambercta-500/10 px-2.5 py-0.5 font-mono text-xs font-semibold text-industrial-charcoal">
                              {value}
                            </span>
                          ) : (
                            value
                          )}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Produk Terkait */}
      <section className="border-t border-industrial-zinc bg-industrial-bg py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <SectionHeader eyebrow="Produk Lainnya" title="Produk Terkait dari Pabrik Kami" />
            <Link
              to="/produk"
              className="text-sm font-semibold text-steel-600 hover:text-steel-800 hover:underline"
            >
              Lihat seluruh katalog &rarr;
            </Link>
          </div>

          <div className="mt-10 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            {relatedProducts.map((rel) => (
              <ProductCard key={rel.slug} product={rel} />
            ))}
          </div>
        </div>
      </section>

      <CtaBanner
        title={`Butuh Penawaran ${product.name}?`}
        whatsappMessage={`Halo ${company.name}, saya ingin meminta penawaran harga untuk produk ${product.name}.`}
      />
    </>
  );
}
