import { Link, useSearchParams } from 'react-router-dom';
import { siteData } from '../data/site';
import { buildWhatsappUrl } from '../utils/site';
import PageHero from '../components/PageHero';
import ProductCard from '../components/ProductCard';
import SeoHead from '../components/SeoHead';

export default function ProductsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const { productCategories, products } = siteData;

  const rawCategory = searchParams.get('kategori') || 'semua';
  const validSlugs = productCategories.map((c) => c.slug);
  const activeCategory = validSlugs.includes(rawCategory) ? rawCategory : 'semua';

  const handleSelectCategory = (slug) => {
    if (slug === 'semua') {
      setSearchParams({}, { replace: true });
    } else {
      setSearchParams({ kategori: slug }, { replace: true });
    }
  };

  const filteredProducts =
    activeCategory === 'semua'
      ? products
      : products.filter((p) => p.categorySlug === activeCategory);

  const activeCategoryObj = productCategories.find((c) => c.slug === activeCategory);

  return (
    <>
      <SeoHead
        title="Katalog Produk Seng Plat, Seng Gelombang & Seng Gulungan"
        description="Katalog produk pabrik seng Semarang: Seng Plat, Seng Gelombang Semarang, dan Seng Gulungan langsung dari pabrik PT SEMARANG MAKMUR."
      />

      <PageHero
        eyebrow="Katalog Produk Langsung dari Pabrik"
        title="Produk PT SEMARANG MAKMUR"
        subtitle="Pilih kategori seng plat, seng gelombang, atau seng gulungan untuk melihat kegunaan, galeri, serta spesifikasi teknis produk."
        breadcrumbs={[{ label: 'Produk' }]}
      />

      <section className="bg-industrial-bg py-16 sm:py-20">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          {/* Filter Kategori Tanpa Reload */}
          <div className="industrial-card p-4 sm:p-5">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <p className="text-xs font-semibold uppercase tracking-[0.2em] text-steel-600">
                  Filter Kategori Produk
                </p>
                <p className="mt-0.5 text-sm text-industrial-muted">
                  Pilih lini produk di bawah ini untuk menyaring katalog secara instan.
                </p>
              </div>

              <div className="flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori produk">
                <button
                  type="button"
                  role="tab"
                  aria-selected={activeCategory === 'semua'}
                  onClick={() => handleSelectCategory('semua')}
                  className={`rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-wider transition ${
                    activeCategory === 'semua'
                      ? 'border-steel-600 bg-steel-600 text-white shadow-sm'
                      : 'border-industrial-zinc bg-industrial-bg text-industrial-charcoal hover:border-steel-600 hover:text-steel-600'
                  }`}
                >
                  Semua Produk ({products.length})
                </button>

                {productCategories.map((cat) => {
                  const countInCat = products.filter((p) => p.categorySlug === cat.slug).length;
                  const isActive = activeCategory === cat.slug;
                  return (
                    <button
                      key={cat.slug}
                      type="button"
                      role="tab"
                      aria-selected={isActive}
                      onClick={() => handleSelectCategory(cat.slug)}
                      className={`rounded-sm border px-4 py-2 text-xs font-bold uppercase tracking-wider transition ${
                        isActive
                          ? 'border-steel-600 bg-steel-600 text-white shadow-sm'
                          : 'border-industrial-zinc bg-industrial-bg text-industrial-charcoal hover:border-steel-600 hover:text-steel-600'
                      }`}
                    >
                      {cat.name} ({countInCat})
                    </button>
                  );
                })}
              </div>
            </div>
          </div>

          {activeCategoryObj && (
            <div className="mt-6 rounded-sm border-l-4 border-ambercta-500 bg-white px-5 py-4 text-sm text-industrial-slate shadow-sm">
              <strong className="font-display text-base uppercase text-industrial-charcoal">
                {activeCategoryObj.name}:
              </strong>{' '}
              {activeCategoryObj.shortDescription}
            </div>
          )}

          {/* Grid Produk */}
          <div className="mt-8 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            {filteredProducts.map((product) => (
              <ProductCard key={product.slug} product={product} />
            ))}
          </div>

          {/* Catatan Spesifikasi Custom */}
          <div className="mt-14 rounded-sm border border-industrial-zinc bg-white p-6 sm:p-8">
            <div className="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
              <div>
                <p className="eyebrow-label text-steel-600">
                  <span className="inline-block h-0.5 w-6 bg-ambercta-500" aria-hidden="true" />
                  <span>Butuh Ukuran atau Jumlah Khusus?</span>
                </p>
                <h2 className="mt-2 font-display text-2xl font-extrabold uppercase text-industrial-charcoal sm:text-3xl">
                  Konsultasikan Spesifikasi Proyek Anda
                </h2>
                <p className="mt-2 max-w-2xl text-sm text-industrial-muted">
                  Spesifikasi ketebalan, panjang, dan finishing dapat dikonfirmasi langsung kepada
                  tim pemasaran pabrik sesuai stok dan jadwal produksi terbaru.
                </p>
              </div>
              <div className="flex flex-wrap gap-3">
                <a
                  href={buildWhatsappUrl()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-amber"
                >
                  Tanya via WhatsApp
                </a>
                <Link to="/kontak" className="btn-outline-steel">
                  Formulir Penawaran
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
