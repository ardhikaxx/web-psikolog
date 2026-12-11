<?php

/**
 * Extract and decode all JSON-LD blocks from an HTML response.
 *
 * @return array<int, array<string, mixed>>
 */
function extractJsonLdBlocks(string $html): array
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
    $decoded = [];

    foreach ($matches[1] as $rawJson) {
        $data = json_decode(trim($rawJson), true);
        expect(json_last_error())->toBe(JSON_ERROR_NONE);
        expect($data)->toBeArray();
        $decoded[] = $data;
    }

    return $decoded;
}

test('sitemap.xml returns valid xml with all public urls and excludes 301 legacy routes', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertHeader('X-Robots-Tag', 'all');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();

    $content = $response->getContent();
    expect($content)
        ->toContain(route('home'))
        ->toContain(route('layanan.index'))
        ->toContain(route('layanan.psikolog-anak'))
        ->toContain(route('layanan.holiday-camp'))
        ->toContain(route('psikolog.index'))
        ->toContain(route('psikolog.show.sitti-rahmah-marsidi'))
        ->toContain(route('hipnoterapis'))
        ->toContain(route('hipnoterapis.show.yusron-afinanto'))
        ->toContain(route('pendaftaran'))
        ->toContain(route('kontak'))
        ->toContain(route('artikel.index'))
        ->toContain(route('artikel.perkembangan-emosi-anak'))
        ->toContain('<image:image>')
        ->not->toContain('/layanan-psikologi/anak-remaja')
        ->not->toContain('/layanan-psikologi/dewasa-pasangan');
});

test('robots.txt allows crawling and references dynamic sitemap url', function () {
    $response = $this->get('/robots.txt');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertHeader('X-Robots-Tag', 'all')
        ->assertSee('User-agent: *', false)
        ->assertSee('Allow: /', false)
        ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
});

test('feed.xml returns valid rss feed with articles and web manifest exists', function () {
    $response = $this->get('/feed.xml');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
        ->assertHeader('X-Robots-Tag', 'all');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();
    expect($response->getContent())
        ->toContain('<rss version="2.0"')
        ->toContain(route('artikel.perkembangan-emosi-anak'))
        ->toContain(route('artikel.memahami-kesehatan-mental'));

    expect(file_exists(public_path('site.webmanifest')))->toBeTrue();
    $manifest = json_decode((string) file_get_contents(public_path('site.webmanifest')), true);
    expect($manifest)->toBeArray();
    expect($manifest['short_name'])->toBe('P2JAPSI');
});

test('all public pages include canonical, robots, hreflang, open graph, deduplicated keywords, and valid json-ld', function (string $url) {
    $response = $this->get($url);
    $response->assertStatus(200);

    $html = $response->getContent();

    $response->assertSee('<meta name="robots" content="index, follow', false)
        ->assertSee('<meta name="geo.placename" content="Bekasi">', false)
        ->assertSee('<link rel="canonical" href="'.url($url).'">', false)
        ->assertSee('<link rel="alternate" hreflang="id-ID" href="'.url($url).'">', false)
        ->assertSee('<link rel="sitemap" type="application/xml" title="Sitemap"', false)
        ->assertSee('<link rel="alternate" type="application/rss+xml"', false)
        ->assertSee('<link rel="manifest"', false)
        ->assertSee('<meta property="og:image:alt"', false)
        ->assertSee('<meta name="twitter:image:alt"', false);

    preg_match('/<meta name="keywords" content="([^"]+)">/', $html, $kwMatch);
    expect($kwMatch)->toHaveCount(2);
    $keywords = array_map('trim', explode(',', $kwMatch[1]));
    expect(count($keywords))->toBe(count(array_unique($keywords)));

    $blocks = extractJsonLdBlocks($html);
    expect(count($blocks))->toBeGreaterThanOrEqual(1);
})->with([
    'beranda' => ['/'],
    'psikolog index' => ['/psikolog'],
    'psikolog detail' => ['/psikolog/sitti-rahmah-marsidi'],
    'hipnoterapis index' => ['/hipnoterapis'],
    'hipnoterapis detail' => ['/hipnoterapis/yusron-afinanto'],
    'layanan index' => ['/layanan-psikologi'],
    'layanan psikolog anak' => ['/layanan-psikologi/psikolog-anak'],
    'layanan remaja dewasa' => ['/layanan-psikologi/remaja-dewasa'],
    'layanan pasangan keluarga' => ['/layanan-psikologi/pasangan-keluarga'],
    'layanan pendidikan' => ['/layanan-psikologi/pendidikan'],
    'layanan industri organisasi' => ['/layanan-psikologi/industri-organisasi'],
    'layanan pengembangan diri' => ['/layanan-psikologi/pengembangan-diri'],
    'layanan holiday camp' => ['/layanan-psikologi/holiday-camp'],
    'pendaftaran' => ['/pendaftaran'],
    'kontak' => ['/kontak'],
    'artikel index' => ['/artikel'],
    'artikel detail' => ['/artikel/perkembangan-emosi-anak'],
]);

test('beranda renders website, local business, and faq schemas plus article links', function () {
    $response = $this->get('/');
    $response->assertStatus(200)
        ->assertSee(route('artikel.mengembangkan-kepercayaan-diri'), false)
        ->assertSee('id="faq-p2japsi"', false);

    $blocks = extractJsonLdBlocks($response->getContent());
    $graph = $blocks[0]['@graph'] ?? [];

    expect($graph)->toHaveCount(2);
    expect($graph[0]['@type'])->toBe('WebSite');
    expect($graph[1]['@type'])->toBe(['ProfessionalService', 'MedicalBusiness']);
    expect($graph[1]['hasOfferCatalog']['itemListElement'])->toHaveCount(8);

    $types = collect($blocks)->pluck('@type')->all();
    expect($types)->toContain('FAQPage');
});

test('pendaftaran renders faqpage schema and registration faq', function () {
    $response = $this->get('/pendaftaran');
    $response->assertStatus(200)
        ->assertSee('FAQ Pendaftaran');

    $blocks = extractJsonLdBlocks($response->getContent());
    $types = collect($blocks)->pluck('@type')->all();
    expect($types)->toContain('FAQPage')->toContain('BreadcrumbList');
});

test('service and hipnoterapis pages render breadcrumb, service, and faq schemas', function (string $url) {
    $response = $this->get($url);
    $response->assertStatus(200);

    $blocks = extractJsonLdBlocks($response->getContent());
    $types = collect($blocks)->pluck('@type')->all();

    expect($types)
        ->toContain('Service')
        ->toContain('FAQPage')
        ->toContain('BreadcrumbList');
})->with([
    '/hipnoterapis',
    '/layanan-psikologi/psikolog-anak',
    '/layanan-psikologi/remaja-dewasa',
    '/layanan-psikologi/pasangan-keluarga',
    '/layanan-psikologi/pendidikan',
    '/layanan-psikologi/industri-organisasi',
    '/layanan-psikologi/pengembangan-diri',
    '/layanan-psikologi/holiday-camp',
]);

test('directory and contact pages render collection and contact schemas', function () {
    foreach (['/psikolog', '/layanan-psikologi', '/artikel'] as $url) {
        $blocks = extractJsonLdBlocks($this->get($url)->getContent());
        $types = collect($blocks)->pluck('@type')->all();
        expect($types)->toContain('CollectionPage')->toContain('BreadcrumbList');
    }

    $contactBlocks = extractJsonLdBlocks($this->get('/kontak')->getContent());
    $contactTypes = collect($contactBlocks)->pluck('@type')->all();
    expect($contactTypes)->toContain('ContactPage')->toContain('BreadcrumbList');
});

test('practitioner and article detail pages render enriched person and article schemas', function () {
    $personResponse = $this->get('/psikolog/sitti-rahmah-marsidi');
    $personResponse->assertStatus(200);
    $personBlocks = extractJsonLdBlocks($personResponse->getContent());
    $personSchema = collect($personBlocks)->firstWhere('@type', 'Person');

    expect($personSchema)->not->toBeNull();
    expect($personSchema['alumniOf'])->not->toBeEmpty();
    expect($personSchema['knowsAbout'])->not->toBeEmpty();
    expect($personSchema['identifier'])->toContain('SIPP: 20150132-2025-04-2002');

    $articleResponse = $this->get('/artikel/perkembangan-emosi-anak');
    $articleResponse->assertStatus(200)
        ->assertSee('<meta property="article:published_time" content="2026-10-05">', false)
        ->assertSee('<meta property="article:section" content="Psikologi Anak">', false);

    $articleBlocks = extractJsonLdBlocks($articleResponse->getContent());
    $articleSchema = collect($articleBlocks)->firstWhere('@type', 'Article');

    expect($articleSchema)->not->toBeNull();
    expect($articleSchema['inLanguage'])->toBe('id-ID');
    expect($articleSchema['articleSection'])->toBe('Psikologi Anak');
});
