export default function SectionHeader({
  eyebrow,
  title,
  subtitle,
  align = 'left',
  theme = 'light',
  headingTag = 'h2',
  className = '',
}) {
  const isCenter = align === 'center';
  const isDark = theme === 'dark';
  const Heading = headingTag;

  return (
    <div className={`${isCenter ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl'} ${className}`}>
      {eyebrow && (
        <p
          className={`eyebrow-label ${isCenter ? 'justify-center' : ''} ${
            isDark ? 'text-ambercta-500' : 'text-steel-600'
          }`}
        >
          <span className="inline-block h-0.5 w-7 bg-ambercta-500" aria-hidden="true" />
          <span>{eyebrow}</span>
        </p>
      )}

      <Heading
        className={`mt-3 font-display text-3xl font-extrabold uppercase leading-[1.08] tracking-tight sm:text-4xl lg:text-[2.75rem] ${
          isDark ? 'text-white' : 'text-industrial-charcoal'
        }`}
      >
        {title}
      </Heading>

      {subtitle && (
        <p
          className={`mt-4 text-base leading-relaxed ${
            isDark ? 'text-industrial-zinc/85' : 'text-industrial-muted'
          }`}
        >
          {subtitle}
        </p>
      )}
    </div>
  );
}
