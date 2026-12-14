import { siteData } from '../data/site';

export default function Logo({ variant = 'light', className = '' }) {
  const { company } = siteData;
  const textClass = variant === 'light' ? 'text-white' : 'text-industrial-charcoal';
  const subClass = variant === 'light' ? 'text-industrial-zinc/80' : 'text-industrial-muted';

  return (
    <div className={`inline-flex items-center gap-3 ${className}`}>
      {company.logoPath ? (
        <img
          src={company.logoPath}
          alt={`Logo ${company.name}`}
          className="h-10 w-auto object-contain"
        />
      ) : (
        /* TODO: Ganti monogram SVG sementara ini dengan file logo resmi PT SEMARANG MAKMUR di src/data/site.js */
        <div className="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-sm border border-white/15 bg-steel-600 shadow-sm">
          <svg viewBox="0 0 40 40" className="h-7 w-7" aria-hidden="true">
            <path
              d="M4 25 L10 13 L16 25 L22 13 L28 25 L34 13 L36 17"
              fill="none"
              stroke="#F4F6F8"
              strokeWidth="2.8"
              strokeLinecap="square"
              strokeLinejoin="miter"
            />
            <rect x="4" y="29" width="32" height="3.2" fill="#F2A900" />
          </svg>
        </div>
      )}

      <div className="leading-none">
        <span
          className={`block whitespace-nowrap font-display text-lg font-extrabold uppercase tracking-wide sm:text-xl ${textClass}`}
        >
          {company.name}
        </span>
        <span
          className={`mt-1 block whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.2em] ${subClass}`}
        >
          Pabrik Seng &bull; Sejak {company.foundedYear}
        </span>
      </div>
    </div>
  );
}
