<?php

test('google tag manager script and noscript fallback are rendered on public pages', function (string $url) {
    $response = $this->get($url);

    $response->assertStatus(200)
        ->assertSee('<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-5WF6MXR5"></script>', false)
        ->assertSee('window.dataLayer = window.dataLayer || [];', false)
        ->assertSee('function gtag(){dataLayer.push(arguments);}', false)
        ->assertSee("gtag('js', new Date());", false)
        ->assertSee('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5WF6MXR5"', false);
})->with([
    'beranda' => ['/'],
    'layanan index' => ['/layanan-psikologi'],
    'psikolog index' => ['/psikolog'],
    'hipnoterapis' => ['/hipnoterapis'],
    'pendaftaran' => ['/pendaftaran'],
    'kontak' => ['/kontak'],
    'artikel index' => ['/artikel'],
]);

test('google tag manager scripts are omitted when container id is empty', function () {
    config(['services.google_tag_manager.id' => '']);

    $this->get('/')
        ->assertStatus(200)
        ->assertDontSee('googletagmanager.com/gtm.js', false)
        ->assertDontSee('googletagmanager.com/ns.html', false);
});
