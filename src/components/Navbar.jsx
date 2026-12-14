import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { ArrowRight, Menu, Phone, X } from 'lucide-react';
import { siteData } from '../data/site';
import { buildWhatsappUrl, getPhoneHref } from '../utils/site';
import Logo from './Logo';

const navLinks = [
  { label: 'Beranda', to: '/', match: (p) => p === '/' },
  { label: 'Tentang Kami', to: '/tentang-kami', match: (p) => p === '/tentang-kami' },
  { label: 'Produk', to: '/produk', match: (p) => p.startsWith('/produk') },
  { label: 'Layanan', to: '/layanan', match: (p) => p === '/layanan' },
  { label: 'Artikel', to: '/artikel', match: (p) => p.startsWith('/artikel') },
  { label: 'Kontak', to: '/kontak', match: (p) => p === '/kontak' },
];

export default function Navbar({ solid = false }) {
  const { pathname } = useLocation();
  const [scrolled, setScrolled] = useState(solid);
  const [mobileOpen, setMobileOpen] = useState(false);

  const phoneDisplay = siteData.contact.phoneDisplay;
  const phoneHref = getPhoneHref();
  const waHref = buildWhatsappUrl();

  useEffect(() => {
    const onScroll = () => {
      setScrolled(solid || window.scrollY > 36);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, [solid]);

  useEffect(() => {
    setMobileOpen(false);
  }, [pathname]);

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? 'hidden' : '';
    const onKeyDown = (e) => {
      if (e.key === 'Escape') setMobileOpen(false);
    };
    window.addEventListener('keydown', onKeyDown);
    return () => {
      document.body.style.overflow = '';
      window.removeEventListener('keydown', onKeyDown);
    };
  }, [mobileOpen]);

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        scrolled || mobileOpen
          ? 'border-b border-white/10 bg-industrial-charcoal/95 shadow-lg backdrop-blur-md'
          : 'border-b border-transparent bg-gradient-to-b from-industrial-charcoal/85 via-industrial-charcoal/50 to-transparent'
      }`}
    >
      <div className="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <Link to="/" aria-label={`Beranda ${siteData.company.name}`}>
          <Logo variant="light" />
        </Link>

        {/* Navigasi Desktop */}
        <nav className="hidden items-center gap-1 lg:flex" aria-label="Navigasi Utama">
          {navLinks.map((link) => {
            const active = link.match(pathname);
            return (
              <Link
                key={link.to}
                to={link.to}
                aria-current={active ? 'page' : undefined}
                className={`relative whitespace-nowrap px-3 py-2 text-sm tracking-wide transition-colors duration-200 xl:px-3.5 ${
                  active
                    ? 'font-semibold text-white'
                    : 'font-medium text-industrial-zinc/90 hover:text-white'
                }`}
              >
                {link.label}
                {active && (
                  <span
                    className="absolute inset-x-3 -bottom-0.5 h-0.5 bg-ambercta-500 xl:inset-x-3.5"
                    aria-hidden="true"
                  />
                )}
              </Link>
            );
          })}
        </nav>

        {/* Aksi Kanan Desktop */}
        <div className="hidden items-center gap-3 lg:flex xl:gap-4">
          <a
            href={phoneHref}
            className="hidden items-center gap-2 whitespace-nowrap text-xs font-semibold tracking-wider text-industrial-zinc transition-colors hover:text-white xl:inline-flex"
            title={`Hubungi kantor ${siteData.company.name}`}
          >
            <Phone className="h-4 w-4 shrink-0 text-ambercta-500" aria-hidden="true" />
            <span>{phoneDisplay}</span>
          </a>

          <Link to="/kontak" className="btn-amber whitespace-nowrap !px-4 !py-2.5 !text-xs">
            Minta Penawaran
          </Link>
        </div>

        {/* Tombol Menu Mobile */}
        <button
          type="button"
          onClick={() => setMobileOpen((prev) => !prev)}
          aria-expanded={mobileOpen}
          aria-controls="mobile-menu-drawer"
          aria-label={mobileOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'}
          className="inline-flex h-11 w-11 items-center justify-center rounded-sm border border-white/20 bg-white/5 text-white transition hover:bg-white/15 lg:hidden"
        >
          {mobileOpen ? (
            <X className="h-6 w-6" aria-hidden="true" />
          ) : (
            <Menu className="h-6 w-6" aria-hidden="true" />
          )}
        </button>
      </div>

      {/* Menu Mobile Fullscreen */}
      {mobileOpen && (
        <div
          id="mobile-menu-drawer"
          role="dialog"
          aria-modal="true"
          aria-label="Menu Navigasi Mobile"
          className="fixed inset-0 top-20 z-50 flex flex-col justify-between overflow-y-auto bg-industrial-charcoal px-6 py-8 lg:hidden"
        >
          <nav className="flex flex-col divide-y divide-white/10" aria-label="Navigasi Mobile">
            {navLinks.map((link) => {
              const active = link.match(pathname);
              return (
                <Link
                  key={link.to}
                  to={link.to}
                  onClick={() => setMobileOpen(false)}
                  className={`flex items-center justify-between py-4 font-display text-2xl font-bold uppercase tracking-wider transition-colors ${
                    active ? 'text-ambercta-500' : 'text-white hover:text-ambercta-400'
                  }`}
                >
                  <span>{link.label}</span>
                  <ArrowRight className="h-5 w-5 opacity-60" aria-hidden="true" />
                </Link>
              );
            })}
          </nav>

          <div className="mt-8 space-y-4 border-t border-white/15 pt-6">
            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
              <a
                href={waHref}
                target="_blank"
                rel="noopener noreferrer"
                className="btn-amber w-full"
              >
                Minta Penawaran via WA
              </a>
              <a href={phoneHref} className="btn-outline-light w-full">
                Telepon {phoneDisplay}
              </a>
            </div>
            <div className="text-xs leading-relaxed text-industrial-zinc/80">
              <p className="font-semibold text-white">{siteData.company.address.full}</p>
              <p className="mt-1">{siteData.company.workingHours.summary}</p>
            </div>
          </div>
        </div>
      )}
    </header>
  );
}
