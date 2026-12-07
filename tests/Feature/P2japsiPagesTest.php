<?php

test('all static p2japsi pages return successful responses', function (string $url, string $expectedText) {
    $response = $this->get($url);

    $response->assertStatus(200);
    $response->assertSee($expectedText, false);
})->with([
    'beranda' => ['/', 'Temukan Ketenangan, Pahami Diri, dan Tumbuh Menjadi Lebih Baik'],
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
    'artikel 1' => ['/artikel/perkembangan-emosi-anak', 'Pentingnya Memahami Perkembangan Emosi Anak Sejak Dini'],
    'artikel 2' => ['/artikel/mendampingi-remaja', 'Cara Bijak Mendampingi Remaja Menghadapi Perubahan Diri'],
    'artikel 3' => ['/artikel/komunikasi-sehat-pasangan', 'Membangun Komunikasi Sehat dan Empatik dalam Hubungan Pasangan'],
    'artikel 4' => ['/artikel/mengenali-minat-bakat-anak', 'Mengenali Minat dan Bakat Anak untuk Mendukung Arah Belajarnya'],
    'artikel 5' => ['/artikel/asesmen-psikologi-dunia-kerja', 'Peran Penting Asesmen Psikologi dalam Dunia Kerja Modern'],
    'artikel 6' => ['/artikel/mengembangkan-kepercayaan-diri', 'Langkah Nyata Mengembangkan Kepercayaan Diri secara Bertahap'],
    'artikel 7' => ['/artikel/mengenali-stres-sehari-hari', 'Mengenali Tanda Stres dalam Kehidupan Sehari-hari Sebelum Menumpuk'],
    'artikel 8' => ['/artikel/memahami-kesehatan-mental', 'Pentingnya Memahami Kesehatan Mental sebagai Bagian dari Hidup Sehat'],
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
        ->assertSee('"@type": "Article"', false);
});
