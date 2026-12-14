@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'solidHeader' => false,
    'extraSchema' => null,
])

@php
    $company = config('site.company');
    $contact = config('site.contact');
    $seo = $company['seo'];

    $pageTitle = $title ? "{$title} | {$company['name']}" : $seo['default_title'];
    $pageDescription = $description ?? $seo['default_description'];
    $pageKeywords = $keywords ?? $seo['keywords'];
    $pageOgImage = $ogImage ?? $seo['og_image'];
    $canonicalUrl = url()->current();

    $localBusinessSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $company['name'],
        'description' => $seo['default_description'],
        'url' => $seo['site_url'],
        'telephone' => $contact['phone_display'],
        'foundingDate' => (string) $company['founded_year'],
        'image' => $pageOgImage,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $company['address']['street'] . ', ' . $company['address']['district'],
            'addressLocality' => $company['address']['city'],
            'addressRegion' => $company['address']['province'],
            'postalCode' => $company['address']['postal_code'],
            'addressCountry' => $company['address']['country'],
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '08:00',
                'closes' => '17:00',
            ],
        ],
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Semarang & Jawa Tengah',
        ],
    ];

    if (! \App\Support\Site::isPlaceholder($contact['email'] ?? null)) {
        $localBusinessSchema['email'] = $contact['email'];
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph & Social Meta --}}
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $company['name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $pageOgImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">

    {{-- SVG Favicon sementara (TODO: ganti dengan favicon resmi perusahaan) --}}
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='6' fill='%231F4E79'/%3E%3Cpath d='M10 42 L20 22 L30 42 L40 22 L50 42 L54 34' fill='none' stroke='%23F2A900' stroke-width='5' stroke-linecap='square' stroke-linejoin='miter'/%3E%3C/svg%3E">

    {{-- Tipografi Industrial: Barlow Condensed (Heading) & Inter (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Schema.org LocalBusiness JSON-LD --}}
    <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @if($extraSchema)
        <script type="application/ld+json">{!! json_encode($extraSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
</head>
<body class="flex min-h-screen flex-col bg-industrial-bg text-industrial-charcoal">
    {{-- Tautan aksesibilitas keyboard --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-sm focus:bg-ambercta-500 focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-industrial-charcoal focus:shadow-lg">
        Lewati ke konten utama
    </a>

    <x-navbar :solid="$solidHeader" />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />

    <x-floating-actions />
</body>
</html>
