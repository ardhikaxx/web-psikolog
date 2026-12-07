<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.beranda')->name('home');

Route::prefix('psikolog')->name('psikolog.')->group(function () {
    Route::view('/', 'pages.psikolog.index')->name('index');
    Route::view('/sitti-rahmah-marsidi', 'pages.psikolog.sitti-rahmah-marsidi')->name('show.sitti-rahmah-marsidi');
});

Route::view('/hipnoterapis', 'pages.hipnoterapis')->name('hipnoterapis');

Route::prefix('layanan-psikologi')->name('layanan.')->group(function () {
    Route::view('/', 'pages.layanan.index')->name('index');
    Route::view('/anak-remaja', 'pages.layanan.anak-remaja')->name('anak-remaja');
    Route::view('/dewasa-pasangan', 'pages.layanan.dewasa-pasangan')->name('dewasa-pasangan');
    Route::view('/pendidikan', 'pages.layanan.pendidikan')->name('pendidikan');
    Route::view('/industri-organisasi', 'pages.layanan.industri-organisasi')->name('industri-organisasi');
});

Route::view('/pendaftaran', 'pages.pendaftaran')->name('pendaftaran');
Route::view('/kontak', 'pages.kontak')->name('kontak');

Route::prefix('artikel')->name('artikel.')->group(function () {
    Route::view('/', 'pages.artikel.index')->name('index');
    Route::view('/perkembangan-emosi-anak', 'pages.artikel.perkembangan-emosi-anak')->name('perkembangan-emosi-anak');
    Route::view('/mendampingi-remaja', 'pages.artikel.mendampingi-remaja')->name('mendampingi-remaja');
    Route::view('/komunikasi-sehat-pasangan', 'pages.artikel.komunikasi-sehat-pasangan')->name('komunikasi-sehat-pasangan');
    Route::view('/mengenali-minat-bakat-anak', 'pages.artikel.mengenali-minat-bakat-anak')->name('mengenali-minat-bakat-anak');
    Route::view('/asesmen-psikologi-dunia-kerja', 'pages.artikel.asesmen-psikologi-dunia-kerja')->name('asesmen-psikologi-dunia-kerja');
    Route::view('/mengembangkan-kepercayaan-diri', 'pages.artikel.mengembangkan-kepercayaan-diri')->name('mengembangkan-kepercayaan-diri');
    Route::view('/mengenali-stres-sehari-hari', 'pages.artikel.mengenali-stres-sehari-hari')->name('mengenali-stres-sehari-hari');
    Route::view('/memahami-kesehatan-mental', 'pages.artikel.memahami-kesehatan-mental')->name('memahami-kesehatan-mental');
});
