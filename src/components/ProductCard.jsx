import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { buildProductWhatsappUrl } from '../utils/site';
import WhatsappIcon from './WhatsappIcon';

export default function ProductCard({ product, className = '' }) {
  const detailUrl = `/produk/${product.slug}`;
  const waUrl = buildProductWhatsappUrl(product.name);
  const previewSpecs = Object.entries(product.specs || {}).slice(0, 2);

  return (
    <article
      className={`group industrial-card flex h-full flex-col overflow-hidden hover:-translate-y-1 hover:border-steel-600/60 hover:shadow-industrial-hover ${className}`}
    >
      <Link
        to={detailUrl}
        className="relative block aspect-[4/3] overflow-hidden bg-industrial-charcoal"
      >
        <img
          src={product.image}
          alt={product.imageAlt || product.name}
          loading="lazy"
          className="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
        />
        <div
          className="absolute inset-0 bg-gradient-to-t from-industrial-charcoal/65 via-transparent to-transparent"
          aria-hidden="true"
        />

        <div className="absolute left-3.5 top-3.5 flex flex-wrap items-center gap-2">
          <span className="rounded-sm bg-steel-600/95 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-widest text-white backdrop-blur-sm">
            {product.categoryName}
          </span>
        </div>

        {product.badge && (
          <span className="absolute bottom-3 left-3.5 rounded-sm bg-industrial-charcoal/85 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-widest text-ambercta-500 backdrop-blur-sm">
            {product.badge}
          </span>
        )}
      </Link>

      <div className="flex flex-1 flex-col p-6">
        <h3 className="font-display text-2xl font-bold uppercase tracking-tight text-industrial-charcoal transition-colors group-hover:text-steel-600">
          <Link to={detailUrl}>{product.name}</Link>
        </h3>

        <p className="mt-2.5 flex-1 text-sm leading-relaxed text-industrial-muted">
          {product.summary}
        </p>

        {previewSpecs.length > 0 && (
          <dl className="mt-5 grid grid-cols-2 gap-3 border-y border-industrial-zinc/70 py-3 text-xs">
            {previewSpecs.map(([label, value]) => (
              <div key={label}>
                <dt className="uppercase tracking-wider text-industrial-muted">{label}</dt>
                <dd className="mt-0.5 font-semibold text-industrial-charcoal">{value}</dd>
              </div>
            ))}
          </dl>
        )}

        <div className="mt-5 flex items-center gap-2.5">
          <Link to={detailUrl} className="btn-steel flex-1 !px-4 !py-2.5 !text-xs">
            <span>Detail &amp; Spesifikasi</span>
            <ArrowRight className="h-4 w-4" aria-hidden="true" />
          </Link>

          <a
            href={waUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-sm border border-industrial-zinc bg-industrial-bg text-steel-600 transition hover:border-ambercta-500 hover:bg-ambercta-500 hover:text-industrial-charcoal"
            title={`Tanya ${product.name} via WhatsApp`}
            aria-label={`Tanya ${product.name} via WhatsApp`}
          >
            <WhatsappIcon className="h-5 w-5" />
          </a>
        </div>
      </div>
    </article>
  );
}
