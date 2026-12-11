<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SeoController extends Controller
{
    /**
     * Render dynamic XML sitemap including pages, practitioners, services, and articles.
     */
    public function sitemap(): Response
    {
        $timData = require resource_path('views/partials/tim-data.php');
        $artikelData = require resource_path('views/partials/artikel-data.php');

        $today = now()->toDateString();

        /** @var array<int, array{loc: string, lastmod: string, changefreq: string, priority: string, image?: string, image_title?: string}> $urls */
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '1.0',
                'image' => asset('assets/images/hero-konsultasi.webp'),
                'image_title' => 'P2JAPSI – Layanan Jasa Psikologi Harapan Indah Bekasi',
            ],
            [
                'loc' => route('layanan.index'),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('layanan.psikolog-anak'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-anak-remaja.webp'),
                'image_title' => 'Layanan Psikolog Anak P2JAPSI Bekasi',
            ],
            [
                'loc' => route('layanan.remaja-dewasa'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/hero-konsultasi.webp'),
                'image_title' => 'Layanan Psikolog Remaja dan Dewasa P2JAPSI Bekasi',
            ],
            [
                'loc' => route('layanan.pasangan-keluarga'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-dewasa-pasangan.webp'),
                'image_title' => 'Layanan Psikolog Pasangan dan Keluarga P2JAPSI Bekasi',
            ],
            [
                'loc' => route('layanan.pendidikan'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-pendidikan.webp'),
                'image_title' => 'Layanan Psikologi Pendidikan dan Psikotes P2JAPSI Bekasi',
            ],
            [
                'loc' => route('layanan.industri-organisasi'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-industri-organisasi.webp'),
                'image_title' => 'Layanan Psikologi Industri dan Organisasi P2JAPSI Bekasi',
            ],
            [
                'loc' => route('layanan.pengembangan-diri'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-pengembangan-diri.webp'),
                'image_title' => 'Program Pengembangan Diri Evaforia Academy P2JAPSI',
            ],
            [
                'loc' => route('layanan.holiday-camp'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/layanan-holiday-camp.webp'),
                'image_title' => 'Holiday Camp Anak 4-15 Tahun P2JAPSI Bekasi',
            ],
            [
                'loc' => route('psikolog.index'),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('hipnoterapis'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'image' => asset('assets/images/hipnoterapis-sesi.webp'),
                'image_title' => 'Layanan Hipnoterapi Profesional P2JAPSI Bekasi',
            ],
            [
                'loc' => route('pendaftaran'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('kontak'),
                'lastmod' => $today,
                'changefreq' => 'monthly',
                'priority' => '0.85',
            ],
            [
                'loc' => route('artikel.index'),
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ],
        ];

        $addedUrls = collect($urls)->pluck('loc')->flip()->all();

        foreach ($timData['psychologists'] as $member) {
            if (! isset($addedUrls[$member['detail_url']])) {
                $urls[] = [
                    'loc' => $member['detail_url'],
                    'lastmod' => $today,
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                    'image' => $member['image'],
                    'image_title' => $member['name'],
                ];
                $addedUrls[$member['detail_url']] = true;
            }
        }

        foreach ($timData['hypnotherapists'] as $member) {
            if (! isset($addedUrls[$member['detail_url']])) {
                $urls[] = [
                    'loc' => $member['detail_url'],
                    'lastmod' => $today,
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                    'image' => $member['image'],
                    'image_title' => $member['name'],
                ];
                $addedUrls[$member['detail_url']] = true;
            }
        }

        foreach ($artikelData['articles'] as $article) {
            $articleUrl = route('artikel.'.$article['slug']);
            if (! isset($addedUrls[$articleUrl])) {
                $urls[] = [
                    'loc' => $articleUrl,
                    'lastmod' => $article['date_iso'] ?? $today,
                    'changefreq' => 'monthly',
                    'priority' => '0.75',
                    'image' => $article['image'],
                    'image_title' => $article['title'],
                ];
                $addedUrls[$articleUrl] = true;
            }
        }

        $xmlLines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">',
        ];

        foreach ($urls as $item) {
            $xmlLines[] = '    <url>';
            $xmlLines[] = '        <loc>'.e($item['loc']).'</loc>';
            $xmlLines[] = '        <lastmod>'.e($item['lastmod']).'</lastmod>';
            $xmlLines[] = '        <changefreq>'.e($item['changefreq']).'</changefreq>';
            $xmlLines[] = '        <priority>'.e($item['priority']).'</priority>';
            if (! empty($item['image'])) {
                $xmlLines[] = '        <image:image>';
                $xmlLines[] = '            <image:loc>'.e($item['image']).'</image:loc>';
                if (! empty($item['image_title'])) {
                    $xmlLines[] = '            <image:title>'.e($item['image_title']).'</image:title>';
                }
                $xmlLines[] = '        </image:image>';
            }
            $xmlLines[] = '    </url>';
        }

        $xmlLines[] = '</urlset>';

        return response(implode("\n", $xmlLines), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'all',
        ]);
    }

    /**
     * Render dynamic RSS 2.0 feed of P2JAPSI educational psychology articles.
     */
    public function feed(): Response
    {
        $artikelData = require resource_path('views/partials/artikel-data.php');
        $articles = collect($artikelData['articles'])
            ->sortByDesc('date_iso')
            ->values();

        $lastBuildDate = now()->toRssString();
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">',
            '    <channel>',
            '        <title>'.e('P2JAPSI – Artikel Edukasi Psikologi Bekasi').'</title>',
            '        <link>'.e(route('artikel.index')).'</link>',
            '        <atom:link href="'.e(route('feed')).'" rel="self" type="application/rss+xml" />',
            '        <description>'.e('Artikel edukasi psikologi anak, remaja, dewasa, pasangan, pendidikan, dunia kerja, dan kesehatan mental dari P2JAPSI Harapan Indah, Bekasi.').'</description>',
            '        <language>id-ID</language>',
            '        <lastBuildDate>'.e($lastBuildDate).'</lastBuildDate>',
        ];

        foreach ($articles as $article) {
            $articleUrl = route('artikel.'.$article['slug']);
            $pubDate = Carbon::parse($article['date_iso'])->toRssString();

            $lines[] = '        <item>';
            $lines[] = '            <title>'.e($article['title']).'</title>';
            $lines[] = '            <link>'.e($articleUrl).'</link>';
            $lines[] = '            <guid isPermaLink="true">'.e($articleUrl).'</guid>';
            $lines[] = '            <category>'.e($article['category']).'</category>';
            $lines[] = '            <pubDate>'.e($pubDate).'</pubDate>';
            $lines[] = '            <description>'.e($article['summary']).'</description>';
            $lines[] = '        </item>';
        }

        $lines[] = '    </channel>';
        $lines[] = '</rss>';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'all',
        ]);
    }

    /**
     * Render dynamic robots.txt referencing the live sitemap URL.
     */
    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /storage/',
            'Disallow: /vendor/',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'all',
        ]);
    }
}
