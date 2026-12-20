<?php

test('all static p2japsi pages return successful responses', function (string $url, string $expectedText) {
    $response = $this->get($url);

    $response->assertStatus(200);
    $response->assertSee($expectedText, false);
})->with([
    'beranda' => ['/', 'Temukan Ketenangan, Pahami Diri, dan Tumbuh'],
    'psikolog index' => ['/psikolog', 'Kenali Psikolog Kami'],
    'psikolog founder detail' => ['/psikolog/sitti-rahmah-marsidi', 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog'],
    'psikolog hanum detail' => ['/psikolog/hanum-swandarini', 'Hanum Swandarini, M.Psi., Psikolog'],
    'psikolog wiwin detail' => ['/psikolog/wiwin-setyawati', 'Wiwin Setyawati, S.Psi., M.Psi., Psikolog'],
    'psikolog rizky detail' => ['/psikolog/muhammad-rizky-ramadhan', 'Muhammad Rizky Ramadhan, M.Psi., Psikolog'],
    'psikolog dewi detail' => ['/psikolog/dewi-indah-farazini', 'Dewi Indah Farazini, M.Psi., Psikolog., CH., CHt'],
    'psikolog durah detail' => ['/psikolog/durah-amajida', 'Durah Amajida, M.Psi., Psikolog'],
    'psikolog erviana detail' => ['/psikolog/erviana-yuliani', 'Erviana Yuliani, M.Psi., Psikolog'],
    'hipnoterapis index' => ['/hipnoterapis', 'Kenali Diri Lebih Dalam Melalui Pendekatan Hipnoterapi Profesional'],
    'hipnoterapis yusron detail' => ['/hipnoterapis/yusron-afinanto', 'Yusron Afinanto, S.T., CH., CHt., CPHt.'],
    'layanan index' => ['/layanan-psikologi', 'Solusi Layanan Psikologi'],
    'layanan psikolog anak' => ['/layanan-psikologi/psikolog-anak', 'Layanan Psikolog Anak'],
    'layanan remaja dewasa' => ['/layanan-psikologi/remaja-dewasa', 'Psikolog Remaja dan Dewasa'],
    'layanan pasangan keluarga' => ['/layanan-psikologi/pasangan-keluarga', 'Psikolog Pasangan/Keluarga'],
    'layanan pendidikan' => ['/layanan-psikologi/pendidikan', 'Psikologi Pendidikan'],
    'layanan industri organisasi' => ['/layanan-psikologi/industri-organisasi', 'Diskusikan Kebutuhan Perusahaan Anda'],
    'layanan pengembangan diri' => ['/layanan-psikologi/pengembangan-diri', 'Evaforia Academy'],
    'layanan holiday camp' => ['/layanan-psikologi/holiday-camp', 'Holiday Camp (Usia 4–15 Tahun)'],
    'pendaftaran' => ['/pendaftaran', 'Informasi &amp; Pendaftaran Konsultasi P2JAPSI'],
    'kontak' => ['/kontak', '081299984321'],
    'artikel index' => ['/artikel', 'Artikel &amp; Wawasan Psikologi'],
    'artikel 1' => ['/artikel/perkembangan-emosi-anak', 'Tips Jitu Mengelola Emosi Anak dengan Sabar di Rumah'],
    'artikel 2' => ['/artikel/mendampingi-remaja', 'Perkembangan Psikologi Remaja, Kenali Tahap dan Cara Mendukungnya'],
    'artikel 3' => ['/artikel/komunikasi-sehat-pasangan', 'Persiapan Konseling Pranikah agar Hubungan Semakin Harmonis'],
    'artikel 4' => ['/artikel/mengenali-minat-bakat-anak', 'Tips Mengenali Bakat dan Potensi Anak'],
    'artikel 5' => ['/artikel/asesmen-psikologi-dunia-kerja', '10 Rekomendasi Platform Psikotes Online Gratis Disertai Jawabannya'],
    'artikel 6' => ['/artikel/mengembangkan-kepercayaan-diri', '7 Cara Percaya Diri dengan Mudah untuk Menambah Daya Tarik'],
    'artikel 7' => ['/artikel/mengenali-stres-sehari-hari', 'Stres: Gejala, Penyebab, Diagnosis, dan Cara Mengatasinya'],
    'artikel 8' => ['/artikel/memahami-kesehatan-mental', 'Pentingnya Menjaga Kesehatan Mental dalam Kehidupan Sehari-hari'],
]);

test('beranda includes official statistics, tagline, and copyright', function () {
    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('data-counter="8"', false)
        ->assertSee('data-counter="30"', false)
        ->assertSee('data-counter="3000"', false)
        ->assertSee('P2Japsi #melayani dengan hati dan empati')
        ->assertSee('2026 P2JAPSI. All Rights Reserved.');
});

test('legacy layanan routes redirect permanently to updated service pages', function () {
    $this->get('/layanan-psikologi/anak-remaja')
        ->assertRedirect('/layanan-psikologi/psikolog-anak')
        ->assertStatus(301);

    $this->get('/layanan-psikologi/dewasa-pasangan')
        ->assertRedirect('/layanan-psikologi/remaja-dewasa')
        ->assertStatus(301);
});

test('schedule pages advertise senin to sabtu 08.00 to 19.00 and minggu by appointment', function () {
    foreach (['/', '/pendaftaran', '/kontak', '/psikolog/sitti-rahmah-marsidi', '/hipnoterapis'] as $url) {
        $response = $this->get($url);
        $response->assertStatus(200)
            ->assertSee('Sabtu')
            ->assertSee('08.00')
            ->assertSee('19.00')
            ->assertSee('Minggu')
            ->assertDontSee('21.00')
            ->assertDontSee('Senin–Jumat')
            ->assertDontSee('Senin – Jumat');
    }
});

test('contact numbers, admin 2 without whatsapp link, social media, google maps, and blok hn5 address are rendered accurately', function () {
    foreach (['/', '/kontak', '/pendaftaran', '/psikolog/sitti-rahmah-marsidi'] as $url) {
        $response = $this->get($url);
        $response->assertStatus(200)
            ->assertSee('tel:+6281901122321', false)
            ->assertSee('https://wa.me/6281901122321', false)
            ->assertSee('No Admin (2)')
            ->assertSee('081299984321')
            ->assertDontSee('wa.me/6281299984321', false)
            ->assertSee('https://www.facebook.com/people/Layanan-Jasa-Psikologi-P2japsi/61595826675700/', false)
            ->assertSee('https://www.instagram.com/p2japsi.id/', false)
            ->assertSee('https://www.threads.com/@p2japsi.id', false)
            ->assertSee('https://www.youtube.com/channel/UCvg_V-2R4Tws20R9UAzy6lQ', false)
            ->assertSee('https://share.google/rGa5jaThbTL31jg6i', false)
            ->assertSee('Blok HN5')
            ->assertDontSee('Blk HN5')
            ->assertDontSee('maps.app.goo.gl')
            ->assertDontSee('p2japsichannel');
    }
});

test('experience years and psychologist service divisions are accurate', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Pengalaman praktek ± 14 Tahun')
        ->assertSee('Pengalaman ± 3 Tahun');

    $this->get('/psikolog/sitti-rahmah-marsidi')
        ->assertStatus(200)
        ->assertSee('Pengalaman praktek ± 14 Tahun');

    $this->get('/hipnoterapis')
        ->assertStatus(200)
        ->assertSee('Pengalaman ± 3 Tahun');

    $this->get('/hipnoterapis/yusron-afinanto')
        ->assertStatus(200)
        ->assertSee('Pengalaman ± 3 Tahun');

    $this->get('/psikolog')
        ->assertStatus(200)
        ->assertSee('data-psikolog-filter="Psikolog Anak"', false)
        ->assertSee('data-psikolog-filter="Psikolog Remaja dan Dewasa"', false)
        ->assertSee('data-psikolog-filter="Psikolog Pasangan/Keluarga"', false)
        ->assertSee('data-psikolog-filter="Hipnoterapis"', false)
        ->assertSee('Pengalaman praktek ± 14 Tahun')
        ->assertSee('Pengalaman ± 3 Tahun');

    $timData = require resource_path('views/partials/tim-data.php');
    $bySlug = collect($timData['psychologists'])
        ->merge(collect($timData['hypnotherapists'])->where('slug', 'yusron-afinanto'))
        ->keyBy('slug');

    expect($bySlug['sitti-rahmah-marsidi']['categories'])->toBe(['Psikolog Remaja dan Dewasa', 'Psikolog Pasangan/Keluarga']);
    expect($bySlug['dewi-indah-farazini']['categories'])->toBe(['Psikolog Remaja dan Dewasa', 'Psikolog Pasangan/Keluarga']);
    expect($bySlug['durah-amajida']['categories'])->toBe(['Psikolog Remaja dan Dewasa', 'Psikolog Pasangan/Keluarga']);
    expect($bySlug['erviana-yuliani']['categories'])->toBe(['Psikolog Remaja dan Dewasa', 'Psikolog Pasangan/Keluarga']);
    expect($bySlug['wiwin-setyawati']['categories'])->toBe(['Psikolog Anak']);
    expect($bySlug['hanum-swandarini']['categories'])->toBe(['Psikolog Anak']);
    expect($bySlug['muhammad-rizky-ramadhan']['categories'])->toBe(['Psikolog Anak']);
    expect($bySlug['yusron-afinanto']['categories'])->toBe(['Hipnoterapis']);
});

test('seo metadata and json-ld schema are rendered', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('<meta name="keywords"', false)
        ->assertSee('psikolog harapan indah', false)
        ->assertSee('hipnoterapi bekasi', false)
        ->assertSee('tes minat bakat bekasi', false)
        ->assertSee('biaya psikolog bekasi', false)
        ->assertSee('<meta property="og:title"', false)
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('application/ld+json', false);

    $this->get('/artikel/perkembangan-emosi-anak')
        ->assertStatus(200)
        ->assertSee('"@type": "Article"', false)
        ->assertSee('Penerbit: Halodoc')
        ->assertSee('5 Oktober 2026')
        ->assertSee('https://www.halodoc.com/artikel/tips-jitu-mengelola-emosi-anak-dengan-sabar-di-rumah', false);
});

test('artikel index displays real publishers and publication dates', function () {
    $this->get('/artikel')
        ->assertStatus(200)
        ->assertSee('Penerbit: Halodoc')
        ->assertSee('Penerbit: Alodokter')
        ->assertSee('Penerbit: Kompas.com')
        ->assertSee('Penerbit: Dealls')
        ->assertSee('15 Oktober 2026')
        ->assertSee('24 April 2025');
});

test('team pages display all real psychologists, hypnotherapist, licenses, and cutout portraits', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('assets/images/tim/sitti-rahmah-marsidi.webp', false)
        ->assertSee('Didampingi Psikolog Profesional &amp; Berlisensi', false)
        ->assertSee('Hanum Swandarini, M.Psi., Psikolog')
        ->assertSee('Erviana Yuliani, M.Psi., Psikolog')
        ->assertSee('Yusron Afinanto, S.T., CH., CHt., CPHt.')
        ->assertSee(route('psikolog.show.hanum-swandarini'), false)
        ->assertDontSee('Slot Foto Profesional');

    $this->get('/psikolog')
        ->assertStatus(200)
        ->assertSee('Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog')
        ->assertSee('Hanum Swandarini, M.Psi., Psikolog')
        ->assertSee('Wiwin Setyawati, S.Psi., M.Psi., Psikolog')
        ->assertSee('Muhammad Rizky Ramadhan, M.Psi., Psikolog')
        ->assertSee('Dewi Indah Farazini, M.Psi., Psikolog., CH., CHt')
        ->assertSee('Durah Amajida, M.Psi., Psikolog')
        ->assertSee('Erviana Yuliani, M.Psi., Psikolog')
        ->assertSee('Yusron Afinanto, S.T., CH., CHt., CPHt.')
        ->assertSee('NO. PRAHIPTI: REKOM/030324/FK0004')
        ->assertSee('SIPP: 20150132-2025-04-2002')
        ->assertSee('SIPP: 20120407-2025-01-9196')
        ->assertSee('SIPP: 19980057-2025-01-9291')
        ->assertSee('SIPP: 20240046-2024-01-3977')
        ->assertSee('SIPP: 20170150-2021-02-0347')
        ->assertSee('SIPP: 20211077-2025-01-0706')
        ->assertSee('SIPP: 20180486-2023-02-2116')
        ->assertSee('assets/images/tim/hanum-swandarini.webp', false)
        ->assertSee('assets/images/tim/erviana-yuliani.webp', false)
        ->assertDontSee('Slot Profil Tim Psikolog');

    $this->get('/psikolog/sitti-rahmah-marsidi')
        ->assertStatus(200)
        ->assertSee('assets/images/tim/sitti-rahmah-marsidi.webp', false)
        ->assertSee('SIPP: 20150132-2025-04-2002')
        ->assertSee('STR.PK: PA00002069839687')
        ->assertSee('S3 Doktoral Psikologi Univ. Persada Indonesia Y.A.I (Dalam Proses)');

    $this->get('/hipnoterapis')
        ->assertStatus(200)
        ->assertSee('Yusron Afinanto, S.T., CH., CHt., CPHt.')
        ->assertSee('NO. PRAHIPTI: REKOM/030324/FK0004')
        ->assertDontSee('Dewi Indah Farazini, M.Psi., Psikolog., CH., CHt')
        ->assertSee('assets/images/tim/yusron-afinanto.webp', false)
        ->assertSee(route('hipnoterapis.show.yusron-afinanto'), false);

    $this->get('/psikolog/dewi-indah-farazini')
        ->assertStatus(200)
        ->assertSee('SIPP: 20170150-2021-02-0347')
        ->assertSee('Acceptance &amp; Commitment Therapy', false)
        ->assertSee('"@type": "Person"', false);

    $this->get('/hipnoterapis/yusron-afinanto')
        ->assertStatus(200)
        ->assertSee('NO. PRAHIPTI: REKOM/030324/FK0004')
        ->assertSee('Program diet')
        ->assertSee('"@type": "Person"', false);
});

test('layout includes gsap, scrolltrigger, and flip animation assets', function () {
    $this->get('/')
        ->assertStatus(200)
        ->assertSee('gsap.min.js', false)
        ->assertSee('ScrollTrigger.min.js', false)
        ->assertSee('Flip.min.js', false)
        ->assertSee('data-scroll-progress', false)
        ->assertSee('data-marquee', false)
        ->assertSee('data-pin-container', false)
        ->assertSee('data-word-highlight', false)
        ->assertSee('data-wave-divider', false);

    $this->get('/hipnoterapis')
        ->assertStatus(200)
        ->assertSee('data-word-highlight', false)
        ->assertSee('data-timeline-stack', false);
});

test('beranda renders p2japsi clients rounded auto-scroll marquee with all 15 hd logos', function () {
    $expectedLogos = [
        'pt-motasa-indonesia.webp',
        'pt-kastara-teknologi-internasional.webp',
        'swi-logistics.webp',
        'ori-composite-company.webp',
        'bsp.webp',
        'pt-denapella-lestari.webp',
        'pt-sadhana-ekapraya-amitra.webp',
        'pt-citra-vita-buana.webp',
        'kncv.webp',
        'berindo-jaya.webp',
        'pt-samamaju-prima.webp',
        'ott-logistics.webp',
        'semesta-mitra-sejahtera.webp',
        'lege-coffee-toastie.webp',
        'sakuraland.webp',
    ];

    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('id="p2japsi-clients"', false)
        ->assertSee('P2Japsi&rsquo;s Clients', false)
        ->assertSee('p2-clients-marquee', false)
        ->assertSee('p2-client-circle', false)
        ->assertSee('p2-client-name', false)
        ->assertSee('PT. Motasa Indonesia')
        ->assertSee('PT Denapella Lestari')
        ->assertSee('PT. Citra Vita Buana')
        ->assertSee('KNCV')
        ->assertSee('SakuraLand');

    foreach ($expectedLogos as $logo) {
        $response->assertSee('assets/logo-partners/'.$logo, false);
        expect(file_exists(public_path('assets/logo-partners/'.$logo)))->toBeTrue();
    }
});

test('pengembangan diri uses cheerful dedicated image and holiday camp service is integrated', function () {
    expect(file_exists(public_path('assets/images/layanan-pengembangan-diri.webp')))->toBeTrue();
    expect(file_exists(public_path('assets/images/layanan-holiday-camp.webp')))->toBeTrue();

    $this->get('/layanan-psikologi/pengembangan-diri')
        ->assertStatus(200)
        ->assertSee('assets/images/layanan-pengembangan-diri.webp', false)
        ->assertDontSee('assets/images/artikel-kepercayaan-diri.webp', false);

    $this->get('/layanan-psikologi/holiday-camp')
        ->assertStatus(200)
        ->assertSee('Holiday Camp (Usia 4–15 Tahun)')
        ->assertSee('4–15 tahun')
        ->assertSee('assets/images/layanan-holiday-camp.webp', false);

    $this->get('/layanan-psikologi')
        ->assertStatus(200)
        ->assertSee('Tujuh Bidang Layanan Utama')
        ->assertSee('Psikolog Anak')
        ->assertSee('Psikolog Remaja dan Dewasa')
        ->assertSee('Psikolog Pasangan/Keluarga')
        ->assertSee('assets/images/layanan-pengembangan-diri.webp', false)
        ->assertSee('assets/images/layanan-holiday-camp.webp', false)
        ->assertDontSee('assets/images/artikel-kepercayaan-diri.webp', false)
        ->assertSee(route('layanan.holiday-camp'), false);

    $this->get('/pendaftaran')
        ->assertStatus(200)
        ->assertSee('Holiday Camp (Kegiatan Liburan Anak Usia 4–15 Tahun)');
});

test('beranda renders inline whatsapp cta sections above layanan unggulan, founder, and mengapa p2japsi', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeInOrder([
            'id="mengenal-p2japsi"',
            'id="cta-wa-layanan"',
            'https://wa.me/6281901122321?text=',
            'Chat WhatsApp Sekarang',
            'Layanan Unggulan untuk Setiap Kebutuhan',
            'id="cta-wa-founder"',
            'https://wa.me/6281901122321?text=',
            'Tanya via WhatsApp',
            'Founder P2JAPSI – Layanan Jasa Psikologi',
            'id="tim-psikolog-beranda"',
            'id="cta-wa-mengapa"',
            'https://wa.me/6281901122321?text=',
            'Jadwalkan via WhatsApp',
            'Mengapa P2JAPSI',
        ], false)
        ->assertDontSee('wa.me/6281299984321', false);

    expect(substr_count((string) $response->getContent(), 'class="p2-wa-cta-card'))->toBe(3);
});

test('beranda renders compressed 9:16 intro video section above mengenal p2japsi with poster and schema', function () {
    expect(file_exists(public_path('assets/videos/video-pembuka.mp4')))->toBeTrue();
    expect(file_exists(public_path('assets/videos/video-pembuka-poster.webp')))->toBeTrue();
    expect(filesize(public_path('assets/videos/video-pembuka.mp4')))->toBeLessThan(15 * 1024 * 1024);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeInOrder([
            'data-marquee',
            'id="video-pembuka"',
            'assets/videos/video-pembuka-poster.webp',
            'assets/videos/video-pembuka.mp4',
            'id="mengenal-p2japsi"',
        ], false)
        ->assertSee('preload="none"', false)
        ->assertSee('playsinline', false)
        ->assertSee('"@type": "VideoObject"', false);
});

test('layout appends cache-busting versions to assets and beranda includes resilient inline component styles', function () {
    $response = $this->get('/');
    $html = (string) $response->getContent();

    $response->assertOk()
        ->assertSeeInOrder([
            'assets/css/p2japsi.css?v=',
            '.p2-video-frame',
            '.p2-wa-cta-card',
            '<!-- Google tag (gtag.js) -->',
            '</head>',
        ], false)
        ->assertSee('assets/js/p2japsi.js?v=', false)
        ->assertDontSee('class="p2-wa-cta-card p2-wa-cta-card--green reveal-up"', false)
        ->assertDontSee('class="p2-wa-cta-card p2-wa-cta-card--blue reveal-up"', false)
        ->assertDontSee('class="p2-wa-cta-card p2-wa-cta-card--warm reveal-up"', false);

    expect($html)->toMatch('/assets\/css\/p2japsi\.css\?v=\d+/');
    expect($html)->toMatch('/assets\/js\/p2japsi\.js\?v=\d+/');
});
