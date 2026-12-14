import { useEffect } from 'react';
import { useLocation } from 'react-router-dom';
import FloatingActions from './FloatingActions';
import Footer from './Footer';
import Navbar from './Navbar';

export default function Layout({ children, solidHeader = false }) {
  const { pathname } = useLocation();

  useEffect(() => {
    window.scrollTo({ top: 0, behavior: 'instant' });
  }, [pathname]);

  return (
    <div className="flex min-h-screen flex-col bg-industrial-bg text-industrial-charcoal">
      <a
        href="#main-content"
        className="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-sm focus:bg-ambercta-500 focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-industrial-charcoal focus:shadow-lg"
      >
        Lewati ke konten utama
      </a>

      <Navbar solid={solidHeader} />

      <main id="main-content" className="flex-1">
        {children}
      </main>

      <Footer />

      <FloatingActions />
    </div>
  );
}
