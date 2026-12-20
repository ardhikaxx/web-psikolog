<?php

test('google tag script is rendered once immediately before closing head tag on all public pages', function (string $url) {
    $response = $this->get($url);

    $response->assertOk()
        ->assertSeeInOrder([
            '<!-- Google tag (gtag.js) -->',
            '<script async src="https://www.googletagmanager.com/gtag/js?id=AW-653803056"></script>',
            'window.dataLayer = window.dataLayer || [];',
            'function gtag(){dataLayer.push(arguments);}',
            "gtag('js', new Date());",
            "gtag('config', 'AW-653803056');",
            '</head>',
        ], false);

    $html = (string) $response->getContent();

    expect(substr_count($html, 'https://www.googletagmanager.com/gtag/js?id=AW-653803056'))->toBe(1);
    expect(substr_count($html, "gtag('config', 'AW-653803056');"))->toBe(1);
    expect($html)->toMatch(
        '/<!-- Google tag \(gtag\.js\) -->\s*'
        .'<script async src="https:\/\/www\.googletagmanager\.com\/gtag\/js\?id=AW-653803056">\s*<\/script>\s*'
        .'<script>\s*'
        .'window\.dataLayer = window\.dataLayer \|\| \[\];\s*'
        .'function gtag\(\)\{dataLayer\.push\(arguments\);\}\s*'
        .'gtag\(\'js\', new Date\(\)\);\s*'
        .'gtag\(\'config\', \'AW-653803056\'\);\s*'
        .'<\/script>\s*'
        .'<\/head>/s'
    );
})->with([
    'beranda' => ['/'],
    'psikolog index' => ['/psikolog'],
    'psikolog sitti detail' => ['/psikolog/sitti-rahmah-marsidi'],
    'psikolog hanum detail' => ['/psikolog/hanum-swandarini'],
    'psikolog wiwin detail' => ['/psikolog/wiwin-setyawati'],
    'psikolog rizky detail' => ['/psikolog/muhammad-rizky-ramadhan'],
    'psikolog dewi detail' => ['/psikolog/dewi-indah-farazini'],
    'psikolog durah detail' => ['/psikolog/durah-amajida'],
    'psikolog erviana detail' => ['/psikolog/erviana-yuliani'],
    'hipnoterapis index' => ['/hipnoterapis'],
    'hipnoterapis yusron detail' => ['/hipnoterapis/yusron-afinanto'],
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
    'artikel 1' => ['/artikel/perkembangan-emosi-anak'],
    'artikel 2' => ['/artikel/mendampingi-remaja'],
    'artikel 3' => ['/artikel/komunikasi-sehat-pasangan'],
    'artikel 4' => ['/artikel/mengenali-minat-bakat-anak'],
    'artikel 5' => ['/artikel/asesmen-psikologi-dunia-kerja'],
    'artikel 6' => ['/artikel/mengembangkan-kepercayaan-diri'],
    'artikel 7' => ['/artikel/mengenali-stres-sehari-hari'],
    'artikel 8' => ['/artikel/memahami-kesehatan-mental'],
]);
