<?php

test('all static p2japsi pages return successful responses', function (string $url, string $expectedText) {
    $response = $this->get($url);

    $response->assertStatus(200);
    $response->assertSee($expectedText, false);
})->with([
    'beranda' => ['/', 'Temukan Ketenangan, Pahami Diri, dan Tumbuh'],
    'psikolog index' => ['/psikolog', 'Kenali Psikolog Kami'],
    'psikolog founder detail' => ['/psikolog/sitti-rahmah-marsidi', 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog'],
    'hipnoterapis' => ['/hipnoterapis', 'Kenali Diri Lebih Dalam Melalui Pendekatan Hipnoterapi Profesional'],
    'layanan index' => ['/layanan-psikologi', 'Solusi Layanan Psikologi'],
    'layanan anak remaja' => ['/layanan-psikologi/anak-remaja', 'Psikolog Anak &amp; Remaja'],
    'layanan dewasa pasangan' => ['/layanan-psikologi/dewasa-pasangan', 'Psikolog Dewasa &amp; Pasangan'],
    'layanan pendidikan' => ['/layanan-psikologi/pendidikan', 'Psikologi Pendidikan'],
    'layanan industri organisasi' => ['/layanan-psikologi/industri-organisasi', 'Diskusikan Kebutuhan Perusahaan Anda'],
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
        ->assertSee('data-counter="5"', false)
        ->assertSee('data-counter="20"', false)
        ->assertSee('data-counter="1079"', false)
        ->assertSee('P2Japsi #melayani dengan hati dan empati')
        ->assertSee('2026 P2JAPSI. All Rights Reserved.');
});

test('schedule pages never advertise saturday hours', function () {
    foreach (['/', '/pendaftaran', '/kontak'] as $url) {
        $response = $this->get($url);
        $response->assertStatus(200);
        $response->assertDontSee('Sabtu');
    }
});

test('seo metadata and json-ld schema are rendered', function () {
    $this->get('/')
        ->assertStatus(200)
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
