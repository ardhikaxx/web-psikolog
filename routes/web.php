<?php

use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/feed.xml', [SeoController::class, 'feed'])->name('feed');

Route::view('/', 'pages.beranda')->name('home');

Route::prefix('psikolog')->name('psikolog.')->group(function () {
    Route::view('/', 'pages.psikolog.index')->name('index');
    Route::view('/sitti-rahmah-marsidi', 'pages.psikolog.sitti-rahmah-marsidi')->name('show.sitti-rahmah-marsidi');
    Route::view('/hanum-swandarini', 'pages.psikolog.hanum-swandarini')->name('show.hanum-swandarini');
    Route::view('/wiwin-setyawati', 'pages.psikolog.wiwin-setyawati')->name('show.wiwin-setyawati');
    Route::view('/muhammad-rizky-ramadhan', 'pages.psikolog.muhammad-rizky-ramadhan')->name('show.muhammad-rizky-ramadhan');
    Route::view('/dewi-indah-farazini', 'pages.psikolog.dewi-indah-farazini')->name('show.dewi-indah-farazini');
    Route::view('/durah-amajida', 'pages.psikolog.durah-amajida')->name('show.durah-amajida');
    Route::view('/erviana-yuliani', 'pages.psikolog.erviana-yuliani')->name('show.erviana-yuliani');
});

Route::view('/hipnoterapis', 'pages.hipnoterapis')->name('hipnoterapis');
Route::view('/hipnoterapis/yusron-afinanto', 'pages.hipnoterapis.yusron-afinanto')->name('hipnoterapis.show.yusron-afinanto');

Route::prefix('layanan-psikologi')->name('layanan.')->group(function () {
    Route::view('/', 'pages.layanan.index')->name('index');
    Route::view('/psikolog-anak', 'pages.layanan.psikolog-anak')->name('psikolog-anak');
    Route::view('/remaja-dewasa', 'pages.layanan.remaja-dewasa')->name('remaja-dewasa');
    Route::view('/pasangan-keluarga', 'pages.layanan.pasangan-keluarga')->name('pasangan-keluarga');
    Route::redirect('/anak-remaja', '/layanan-psikologi/psikolog-anak', 301)->name('anak-remaja');
    Route::redirect('/dewasa-pasangan', '/layanan-psikologi/remaja-dewasa', 301)->name('dewasa-pasangan');
    Route::view('/pendidikan', 'pages.layanan.pendidikan')->name('pendidikan');
    Route::view('/industri-organisasi', 'pages.layanan.industri-organisasi')->name('industri-organisasi');
    Route::view('/pengembangan-diri', 'pages.layanan.pengembangan-diri')->name('pengembangan-diri');
    Route::view('/holiday-camp', 'pages.layanan.holiday-camp')->name('holiday-camp');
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
