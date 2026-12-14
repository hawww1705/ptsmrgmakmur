import { Link } from 'react-router-dom';

export default function PageHero({ eyebrow, title, subtitle, breadcrumbs = [] }) {
  return (
    <section className="relative overflow-hidden border-b border-white/10 bg-industrial-charcoal pb-14 pt-32 text-white sm:pb-16 sm:pt-36">
      <div
        className="pointer-events-none absolute inset-y-0 right-0 w-1/2 bg-gradient-to-l from-steel-600/20 to-transparent"
        aria-hidden="true"
      />

      <div className="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {breadcrumbs.length > 0 && (
          <nav
            className="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-industrial-zinc/75"
            aria-label="Breadcrumb"
          >
            <Link to="/" className="transition hover:text-ambercta-400">
              Beranda
            </Link>
            {breadcrumbs.map((crumb, idx) => (
              <span key={idx} className="inline-flex items-center gap-2">
                <span className="text-white/30" aria-hidden="true">
                  /
                </span>
                {crumb.to ? (
                  <Link to={crumb.to} className="transition hover:text-ambercta-400">
                    {crumb.label}
                  </Link>
                ) : (
                  <span className="text-white" aria-current="page">
                    {crumb.label}
                  </span>
                )}
              </span>
            ))}
          </nav>
        )}

        {eyebrow && (
          <p className="eyebrow-label text-ambercta-500">
            <span className="inline-block h-0.5 w-7 bg-ambercta-500" aria-hidden="true" />
            <span>{eyebrow}</span>
          </p>
        )}

        <h1 className="mt-3 max-w-4xl font-display text-4xl font-extrabold uppercase leading-[1.04] tracking-tight text-white sm:text-5xl lg:text-6xl">
          {title}
        </h1>

        {subtitle && (
          <p className="mt-4 max-w-2xl text-base leading-relaxed text-industrial-zinc/85 sm:text-lg">
            {subtitle}
          </p>
        )}
      </div>
    </section>
  );
}
