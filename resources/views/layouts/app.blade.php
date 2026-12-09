<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'P2JAPSI – Layanan Jasa Psikologi | Konsultan Psikologi Bekasi')</title>
    <meta name="description" content="@yield('meta_description', 'P2JAPSI adalah konsultan dan biro layanan jasa psikologi di Harapan Indah, Bekasi. Layanan psikolog anak, remaja, dewasa, pasangan, pendidikan, industri & organisasi, serta hipnoterapi. #melayani dengan hati dan empati.')">
    @php
        $baseKeywords = 'psikolog, psikolog bekasi, psikolog di bekasi, psikolog harapan indah, psikolog terdekat, konsultasi psikolog bekasi, konsultasi psikolog di bekasi, konsultasi psikologi bekasi, konsultasi psikolog terdekat, konsul psikolog terdekat, konseling psikologi terdekat, klinik psikologi di bekasi, klinik psikolog bekasi, klinik psikologi terdekat, praktek psikolog terdekat, layanan psikolog terdekat, alamat psikolog terdekat, kantor psikolog terdekat, tempat psikolog terdekat, info psikolog terdekat, psikolog anak bekasi, psikolog keluarga bekasi, konsultasi pasangan bekasi, tes iq bekasi, tes minat bakat bekasi, psikotes bekasi, psikotes terdekat, hipnoterapi bekasi, hipnoterapi di bekasi, hipnoterapi harapan indah, hipnoterapi terdekat, hypnotherapy bekasi, hypnotherapy di bekasi, klinik hipnoterapi bekasi, biaya psikolog bekasi, biaya konsultasi psikolog di bekasi, harga psikolog di bekasi, biaya hipnoterapi bekasi, dokter psikolog bekasi, dokter psikolog di bekasi, dr psikolog di bekasi, dr psikolog terdekat, dokter psikologi terdekat, dokter psikolog terdekat, rumah sakit psikolog terdekat, evaforia academy, holiday camp bekasi, holiday camp anak, p2japsi';
        $pageKeywords = trim((string) $__env->yieldContent('meta_keywords'));
    @endphp
    <meta name="keywords" content="{{ $pageKeywords !== '' ? $pageKeywords . ', ' . $baseKeywords : $baseKeywords }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('assets/favicon-p2japsi.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/favicon-p2japsi.png') }}">

    <!-- Open Graph -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'P2JAPSI – Layanan Jasa Psikologi')">
    <meta property="og:description" content="@yield('meta_description', 'P2JAPSI adalah konsultan dan biro layanan jasa psikologi di Harapan Indah, Bekasi. #melayani dengan hati dan empati.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="P2JAPSI – Layanan Jasa Psikologi">
    <meta property="og:image" content="@yield('og_image', asset('assets/images/hero-konsultasi.webp'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'P2JAPSI – Layanan Jasa Psikologi')">
    <meta name="twitter:description" content="@yield('meta_description', 'P2JAPSI adalah konsultan dan biro layanan jasa psikologi di Harapan Indah, Bekasi.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/images/hero-konsultasi.webp'))">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom P2JAPSI Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/p2japsi.css') }}">

    <!-- Organization Schema Markup (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "ProfessionalService",
        "name": "P2JAPSI – Layanan Jasa Psikologi",
        "alternateName": [
            "Klinik Psikologi Bekasi P2JAPSI",
            "Praktek Psikolog Harapan Indah Bekasi",
            "Klinik Hipnoterapi Bekasi P2JAPSI"
        ],
        "description": "Konsultan dan biro layanan jasa psikologi berlokasi di kawasan Harapan Indah, Bekasi. Menyediakan layanan Psikolog Anak, Psikolog Remaja dan Dewasa, Psikolog Pasangan/Keluarga, psikologi pendidikan, psikologi industri dan organisasi, hipnoterapi, psikoterapi, psikotes, tes IQ, tes minat bakat, Program Pengembangan Diri Evaforia Academy, serta Holiday Camp untuk anak usia 4–15 tahun.",
        "slogan": "P2Japsi #melayani dengan hati dan empati",
        "keywords": "{{ $pageKeywords !== '' ? $pageKeywords . ', ' . $baseKeywords : $baseKeywords }}",
        "areaServed": [
            "Harapan Indah",
            "Kota Bekasi",
            "Kabupaten Bekasi",
            "Jawa Barat"
        ],
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/P2JAPSI.png') }}",
        "image": "{{ asset('assets/images/hero-konsultasi.webp') }}",
        "telephone": "+6281901122321",
        "founder": {
            "@@type": "Person",
            "name": "Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog"
        },
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "Dekat Growing Tree Daycare & Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya",
            "addressLocality": "Kabupaten Bekasi",
            "addressRegion": "Jawa Barat",
            "postalCode": "17211",
            "addressCountry": "ID"
        },
        "openingHoursSpecification": [
            {
                "@@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                "opens": "08:00",
                "closes": "19:00"
            }
        ],
        "sameAs": [
            "https://www.facebook.com/people/Layanan-Jasa-Psikologi-P2japsi/61595826675700/",
            "https://www.instagram.com/p2japsi.id/",
            "https://www.threads.com/@p2japsi.id",
            "https://www.youtube.com/channel/UCvg_V-2R4Tws20R9UAzy6lQ",
            "https://share.google/rGa5jaThbTL31jg6i"
        ]
    }
    </script>
    @stack('schema')
</head>
<body>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    <!-- GSAP 3, ScrollTrigger & Flip CDN -->
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Flip.min.js"></script>

    <!-- Custom P2JAPSI Scripts -->
    <script src="{{ asset('assets/js/p2japsi.js') }}"></script>
    @stack('scripts')
</body>
</html>
