<?php

test('google tag manager script and noscript fallback are rendered on public pages', function (string $url) {
    $response = $this->get($url);

    $response->assertStatus(200)
        ->assertSee('<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WDTRLZ3S"></script>', false)
        ->assertSee('window.dataLayer = window.dataLayer || [];', false)
        ->assertSee('function gtag(){dataLayer.push(arguments);}', false)
        ->assertSee("gtag('js', new Date());", false)
        ->assertSee('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WDTRLZ3S"', false);
})->with([
    'beranda' => ['/'],
    'layanan index' => ['/layanan-psikologi'],
    'psikolog index' => ['/psikolog'],
    'hipnoterapis' => ['/hipnoterapis'],
    'pendaftaran' => ['/pendaftaran'],
    'kontak' => ['/kontak'],
    'artikel index' => ['/artikel'],
]);
