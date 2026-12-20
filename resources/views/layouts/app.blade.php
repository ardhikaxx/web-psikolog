@php
    $defaultTitle = 'P2JAPSI – Layanan Jasa Psikologi | Konsultan Psikologi Bekasi';
    $defaultDescription = 'P2JAPSI adalah klinik psikologi dan praktek psikolog Bekasi di Harapan Indah. Layanan konsultasi psikolog anak, keluarga, pasangan, tes IQ Bekasi, tes minat bakat, psikotes, hipnoterapi Bekasi, dan Evaforia Academy.';
    $pageTitle = trim((string) $__env->yieldContent('title')) ?: $defaultTitle;
    $pageDescription = trim((string) $__env->yieldContent('meta_description')) ?: $defaultDescription;
    $pageOgImage = trim((string) $__env->yieldContent('og_image')) ?: asset('assets/images/hero-konsultasi.webp');
    $pageOgImageAlt = trim((string) $__env->yieldContent('og_image_alt')) ?: 'P2JAPSI – Layanan Jasa Psikologi Harapan Indah Bekasi';
    $pageOgType = trim((string) $__env->yieldContent('og_type')) ?: 'website';
    $pageRobots = trim((string) $__env->yieldContent('meta_robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $pageAuthor = trim((string) $__env->yieldContent('meta_author')) ?: 'P2JAPSI – Layanan Jasa Psikologi';
    $canonicalUrl = url()->current();
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim((string) $_SERVER['DOCUMENT_ROOT'], '/\\') : '';
    $cssFile = public_path('assets/css/p2japsi.css');
    if (! is_file($cssFile) && $documentRoot !== '') {
        $cssFile = $documentRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'p2japsi.css';
    }
    $jsFile = public_path('assets/js/p2japsi.js');
    if (! is_file($jsFile) && $documentRoot !== '') {
        $jsFile = $documentRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'p2japsi.js';
    }
    $cssVersion = is_file($cssFile) ? (string) filemtime($cssFile) : '20261220-2';
    $jsVersion = is_file($jsFile) ? (string) filemtime($jsFile) : '20261220-2';

    $baseKeywords = 'psikolog, psikolog bekasi, psikolog di bekasi, psikolog harapan indah, psikolog terdekat, konsultasi psikolog bekasi, konsultasi psikolog di bekasi, konsultasi psikologi bekasi, konsultasi psikolog terdekat, konsul psikolog terdekat, konseling psikologi terdekat, klinik psikologi di bekasi, klinik psikolog bekasi, klinik psikologi terdekat, praktek psikolog terdekat, layanan psikolog terdekat, alamat psikolog terdekat, kantor psikolog terdekat, tempat psikolog terdekat, info psikolog terdekat, psikolog anak bekasi, psikolog keluarga bekasi, konsultasi pasangan bekasi, tes iq bekasi, tes minat bakat bekasi, psikotes bekasi, psikotes terdekat, hipnoterapi bekasi, hipnoterapi di bekasi, hipnoterapi harapan indah, hipnoterapi terdekat, hypnotherapy bekasi, hypnotherapy di bekasi, klinik hipnoterapi bekasi, biaya psikolog bekasi, biaya konsultasi psikolog di bekasi, harga psikolog di bekasi, biaya hipnoterapi bekasi, dokter psikolog bekasi, dokter psikolog di bekasi, dr psikolog di bekasi, dr psikolog terdekat, dokter psikologi terdekat, dokter psikolog terdekat, rumah sakit psikolog terdekat, evaforia academy, holiday camp bekasi, holiday camp anak, p2japsi';
    $pageKeywords = trim((string) $__env->yieldContent('meta_keywords'));
    $mergedKeywords = collect(explode(',', $pageKeywords !== '' ? $pageKeywords . ',' . $baseKeywords : $baseKeywords))
        ->map(static fn (string $kw): string => trim($kw))
        ->filter(static fn (string $kw): bool => $kw !== '')
        ->unique()
        ->implode(', ');

    $globalSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => url('/') . '#website',
                'name' => 'P2JAPSI – Layanan Jasa Psikologi',
                'alternateName' => 'P2JAPSI Bekasi',
                'url' => url('/'),
                'inLanguage' => 'id-ID',
                'publisher' => [
                    '@id' => url('/') . '#organization',
                ],
            ],
            [
                '@type' => ['ProfessionalService', 'MedicalBusiness'],
                '@id' => url('/') . '#organization',
                'name' => 'P2JAPSI – Layanan Jasa Psikologi',
                'alternateName' => [
                    'Klinik Psikologi Bekasi P2JAPSI',
                    'Praktek Psikolog Harapan Indah Bekasi',
                    'Klinik Hipnoterapi Bekasi P2JAPSI',
                ],
                'description' => 'Konsultan dan biro layanan jasa psikologi berlokasi di kawasan Harapan Indah, Bekasi. Menyediakan layanan Psikolog Anak, Psikolog Remaja dan Dewasa, Psikolog Pasangan/Keluarga, psikologi pendidikan, psikologi industri dan organisasi, hipnoterapi, psikoterapi, psikotes, tes IQ, tes minat bakat, Program Pengembangan Diri Evaforia Academy, serta Holiday Camp untuk anak usia 4–15 tahun.',
                'slogan' => 'P2Japsi #melayani dengan hati dan empati',
                'keywords' => $mergedKeywords,
                'priceRange' => '$$',
                'areaServed' => [
                    ['@type' => 'Place', 'name' => 'Harapan Indah, Bekasi'],
                    ['@type' => 'City', 'name' => 'Kota Bekasi'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Kabupaten Bekasi'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Tarumajaya'],
                    ['@type' => 'City', 'name' => 'Jakarta Timur'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Jawa Barat'],
                ],
                'url' => url('/'),
                'logo' => asset('assets/P2JAPSI.png'),
                'image' => asset('assets/images/hero-konsultasi.webp'),
                'telephone' => '+6281901122321',
                'hasMap' => 'https://share.google/rGa5jaThbTL31jg6i',
                'contactPoint' => [
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => '+6281901122321',
                        'contactType' => 'customer service',
                        'areaServed' => 'ID',
                        'availableLanguage' => ['Indonesian'],
                    ],
                    [
                        '@type' => 'ContactPoint',
                        'telephone' => '+6281299984321',
                        'contactType' => 'reservations',
                        'areaServed' => 'ID',
                        'availableLanguage' => ['Indonesian'],
                    ],
                ],
                'founder' => [
                    '@type' => 'Person',
                    'name' => 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog',
                    'url' => route('psikolog.show.sitti-rahmah-marsidi'),
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Dekat Growing Tree Daycare & Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya',
                    'addressLocality' => 'Kabupaten Bekasi',
                    'addressRegion' => 'Jawa Barat',
                    'postalCode' => '17211',
                    'addressCountry' => 'ID',
                ],
                'openingHoursSpecification' => [
                    [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                        'opens' => '08:00',
                        'closes' => '19:00',
                    ],
                ],
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => 'Layanan Psikologi & Hipnoterapi P2JAPSI Bekasi',
                    'itemListElement' => [
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Psikolog Anak Bekasi', 'url' => route('layanan.psikolog-anak')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Psikolog Remaja dan Dewasa Bekasi', 'url' => route('layanan.remaja-dewasa')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Psikolog Pasangan & Keluarga Bekasi', 'url' => route('layanan.pasangan-keluarga')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Psikotes, Tes IQ & Minat Bakat Bekasi', 'url' => route('layanan.pendidikan')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Hipnoterapi Klinis Bekasi', 'url' => route('hipnoterapis')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Psikologi Industri & Organisasi', 'url' => route('layanan.industri-organisasi')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Program Pengembangan Diri Evaforia Academy', 'url' => route('layanan.pengembangan-diri')]],
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Holiday Camp Anak Usia 4–15 Tahun', 'url' => route('layanan.holiday-camp')]],
                    ],
                ],
                'sameAs' => [
                    'https://www.facebook.com/people/Layanan-Jasa-Psikologi-P2japsi/61595826675700/',
                    'https://www.instagram.com/p2japsi.id/',
                    'https://www.threads.com/@p2japsi.id',
                    'https://www.youtube.com/channel/UCvg_V-2R4Tws20R9UAzy6lQ',
                    'https://share.google/rGa5jaThbTL31jg6i',
                ],
            ],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <!-- Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WDTRLZ3S"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <!-- End Google Tag Manager -->
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $mergedKeywords }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <meta name="googlebot" content="{{ $pageRobots }}">
    <meta name="author" content="{{ $pageAuthor }}">
    <meta name="theme-color" content="#1E7FC3">
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Bekasi">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="id-ID" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
    <link rel="alternate" type="application/rss+xml" title="Artikel Edukasi Psikologi P2JAPSI" href="{{ route('feed') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('assets/favicon-p2japsi.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/favicon-p2japsi.png') }}">

    <!-- Open Graph -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $pageOgType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="P2JAPSI – Layanan Jasa Psikologi">
    <meta property="og:image" content="{{ $pageOgImage }}">
    <meta property="og:image:alt" content="{{ $pageOgImageAlt }}">
    @stack('meta')

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">
    <meta name="twitter:image:alt" content="{{ $pageOgImageAlt }}">

    <!-- Preconnect & Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom P2JAPSI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/p2japsi.css') }}?v={{ $cssVersion }}">
    @stack('styles')

    <!-- Organization & Website Schema Markup (JSON-LD) -->
    <script type="application/ld+json">{!! json_encode($globalSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-653803056"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'AW-653803056');
    </script>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WDTRLZ3S" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="p2-scroll-progress" aria-hidden="true">
        <span class="p2-scroll-progress-bar" data-scroll-progress></span>
    </div>
    <a class="skip-link" href="#main-content">Langsung ke konten utama</a>

    @include('partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.floating-whatsapp')

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>

    <!-- GSAP 3, ScrollTrigger & Flip CDN -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Flip.min.js" defer></script>

    <!-- Custom P2JAPSI Scripts -->
    <script src="{{ asset('assets/js/p2japsi.js') }}?v={{ $jsVersion }}" defer></script>
    @stack('scripts')
</body>
</html>
