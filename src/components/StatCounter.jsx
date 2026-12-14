import { useEffect, useRef, useState } from 'react';

export default function StatCounter({ value, suffix = '' }) {
  const ref = useRef(null);
  const isNumber = typeof value === 'number' && !Number.isNaN(value);
  const [display, setDisplay] = useState(
    isNumber ? `0${suffix}` : String(value)
  );
  const startedRef = useRef(false);

  useEffect(() => {
    if (!isNumber) {
      setDisplay(String(value));
      return;
    }

    const el = ref.current;
    if (!el) return;

    const runAnimation = () => {
      if (startedRef.current) return;
      startedRef.current = true;

      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) {
        setDisplay(`${value.toLocaleString('id-ID')}${suffix}`);
        return;
      }

      const duration = 1100;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(value * eased);
        setDisplay(`${current.toLocaleString('id-ID')}${suffix}`);
        if (progress < 1) requestAnimationFrame(step);
      };

      requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
      runAnimation();
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
          runAnimation();
          observer.disconnect();
        }
      },
      { threshold: 0.2 }
    );

    observer.observe(el);
    return () => observer.disconnect();
  }, [value, suffix, isNumber]);

  return (
    <span
      ref={ref}
      className="font-display text-4xl font-extrabold tracking-tight text-ambercta-500 sm:text-5xl"
    >
      {display}
    </span>
  );
}
