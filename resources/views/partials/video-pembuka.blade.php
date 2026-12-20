@php
    $videoUrl = asset('assets/videos/video-pembuka.mp4');
    $posterUrl = asset('assets/videos/video-pembuka-poster.webp');
    $waVideoUrl = 'https://wa.me/6281901122321?text=' . urlencode('Halo Admin P2JAPSI, saya baru menonton video perkenalan P2JAPSI dan ingin berkonsultasi mengenai layanan yang tersedia.');

    $videoHighlights = [
        [
            'title' => 'Konsultasi, Psikoterapi & Hipnoterapi',
            'desc' => 'Pendampingan anak, remaja, dewasa, pasangan, dan keluarga oleh psikolog terdaftar di HIMPSI serta hipnoterapis tersertifikasi PRAHIPTI.',
            'icon' => 'heart-handshake',
            'tone' => 'blue',
        ],
        [
            'title' => 'Psikotes & Asesmen Lengkap',
            'desc' => 'Pemeriksaan kecerdasan (IQ), kesiapan masuk sekolah, minat bakat, kepribadian, hingga penentuan arah pendidikan dan karier.',
            'icon' => 'clipboard-check',
            'tone' => 'green',
        ],
        [
            'title' => 'Pengembangan Diri & Layanan Perusahaan',
            'desc' => 'Kelas kepercayaan diri, kelola kecemasan, public speaking, art therapy, Holiday Camp, hingga asesmen SDM dan rekrutmen korporasi.',
            'icon' => 'sparkles',
            'tone' => 'orange',
        ],
    ];

    $videoSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'VideoObject',
        'name' => 'Video Perkenalan P2JAPSI – Layanan Jasa Psikologi Bekasi',
        'description' => 'Sapaan pembuka dari Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog (Founder P2JAPSI) mengenai layanan konsultasi psikologi, psikoterapi, hipnoterapi, psikotes, pengembangan diri, dan layanan perusahaan di Harapan Indah, Bekasi.',
        'thumbnailUrl' => [$posterUrl],
        'uploadDate' => '2026-12-20T00:00:00+07:00',
        'duration' => 'PT1M45S',
        'contentUrl' => $videoUrl,
        'inLanguage' => 'id-ID',
        'publisher' => [
            '@id' => url('/') . '#organization',
        ],
    ];
@endphp

@once
    @push('styles')
    <style>
        .btn-p2-wa {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 24px;
            border-radius: 9999px;
            background-color: #1B873F;
            color: #FFFFFF;
            font-family: var(--p2-font-display, 'Plus Jakarta Sans', sans-serif);
            font-weight: 700;
            font-size: 0.94rem;
            border: 1.5px solid #1B873F;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            box-shadow: 0 10px 22px -8px rgba(27, 135, 63, 0.44);
            transition: background-color 0.28s ease, border-color 0.28s ease, color 0.28s ease, transform 0.32s ease, box-shadow 0.28s ease;
        }
        .btn-p2-wa:hover,
        .btn-p2-wa:focus-visible {
            background-color: #146E32;
            border-color: #146E32;
            color: #FFFFFF;
            transform: translate3d(0, -2px, 0);
            box-shadow: 0 14px 28px -10px rgba(20, 110, 50, 0.52);
        }
        .p2-video-intro-section {
            border-bottom: 1px solid rgba(31, 50, 71, 0.10);
        }
        .p2-video-stage {
            position: relative;
            display: flex;
            justify-content: center;
            padding: 8px 0;
        }
        .p2-video-orbit {
            position: absolute;
            inset: -18px;
            width: calc(100% + 36px);
            height: calc(100% + 36px);
            pointer-events: none;
            z-index: 0;
        }
        .p2-video-frame {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 344px;
            aspect-ratio: 9 / 16;
            border-radius: var(--p2-radius-xl, 28px);
            overflow: hidden;
            background-color: var(--p2-ink, #1F3247);
            border: 4px solid #FFFFFF;
            box-shadow: 0 20px 44px -14px rgba(31, 50, 71, 0.16), 0 0 0 1px rgba(31, 50, 71, 0.10);
        }
        .p2-video-el {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            background-color: var(--p2-ink, #1F3247);
        }
        .p2-video-cover {
            position: absolute;
            inset: 0;
            z-index: 2;
            width: 100%;
            height: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
            transition: opacity 0.34s ease, visibility 0.34s ease;
        }
        .p2-video-frame.is-playing .p2-video-cover {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .p2-video-poster-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .p2-video-cover:hover .p2-video-poster-img,
        .p2-video-cover:focus-visible .p2-video-poster-img {
            transform: scale(1.03);
        }
        .p2-video-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(31, 50, 71, 0.04) 0%, rgba(31, 50, 71, 0.14) 55%, rgba(21, 36, 53, 0.84) 100%);
            pointer-events: none;
        }
        .p2-video-play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 72px;
            height: 72px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96);
            color: var(--p2-blue-dark, #16679F);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 16px 34px -8px rgba(15, 32, 51, 0.48), 0 0 0 8px rgba(255, 255, 255, 0.24);
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.28s ease, color 0.28s ease, box-shadow 0.28s ease;
        }
        .p2-video-play-btn svg {
            fill: currentColor;
            transform: translateX(2px);
        }
        .p2-video-cover:hover .p2-video-play-btn,
        .p2-video-cover:focus-visible .p2-video-play-btn {
            transform: translate(-50%, -50%) scale(1.09);
            background-color: var(--p2-blue, #1E7FC3);
            color: #FFFFFF;
            box-shadow: 0 20px 40px -8px rgba(30, 127, 195, 0.56), 0 0 0 11px rgba(255, 255, 255, 0.28);
        }
        .p2-video-caption {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 16px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            color: #FFFFFF;
            pointer-events: none;
        }
        .p2-video-caption-meta {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .p2-video-caption-name {
            font-family: var(--p2-font-display, 'Plus Jakarta Sans', sans-serif);
            font-size: 0.9rem;
            font-weight: 700;
            line-height: 1.3;
            color: #FFFFFF;
        }
        .p2-video-caption-role {
            font-size: 0.76rem;
            color: rgba(255, 255, 255, 0.84);
            line-height: 1.35;
        }
        .p2-video-duration {
            flex-shrink: 0;
            padding: 4px 10px;
            border-radius: 9999px;
            background: rgba(15, 32, 51, 0.68);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-family: var(--p2-font-display, 'Plus Jakarta Sans', sans-serif);
            font-size: 0.76rem;
            font-weight: 700;
            color: #FFFFFF;
        }
        .p2-video-highlights {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .p2-video-highlight-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 18px;
            border-radius: var(--p2-radius-md, 16px);
            background-color: #FFFFFF;
            border: 1px solid rgba(31, 50, 71, 0.10);
            box-shadow: 0 2px 8px rgba(31, 50, 71, 0.05);
        }
        .p2-video-highlight-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        @media (max-width: 991.98px) {
            .p2-video-frame {
                max-width: 320px;
                border-radius: 24px;
            }
            .p2-video-play-btn {
                width: 64px;
                height: 64px;
            }
            .p2-video-highlight-item {
                padding: 13px 15px;
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        (function () {
            function bindIntroVideoPlayers() {
                document.querySelectorAll('[data-intro-video-player]').forEach(function (player) {
                    if (player.dataset.introVideoBound === '1') {
                        return;
                    }
                    var video = player.querySelector('video');
                    var trigger = player.querySelector('[data-intro-video-trigger]');
                    if (!video || !trigger) {
                        return;
                    }
                    player.dataset.introVideoBound = '1';
                    trigger.addEventListener('click', function () {
                        player.classList.add('is-playing');
                        var playPromise = video.play();
                        if (playPromise && typeof playPromise.catch === 'function') {
                            playPromise.catch(function () {
                                video.focus();
                            });
                        }
                    });
                    video.addEventListener('play', function () {
                        player.classList.add('is-playing');
                    });
                    video.addEventListener('ended', function () {
                        player.classList.remove('is-playing');
                        video.currentTime = 0;
                    });
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bindIntroVideoPlayers);
            } else {
                bindIntroVideoPlayers();
            }
        })();
    </script>
    @endpush
@endonce

@push('schema')
<script type="application/ld+json">{!! json_encode($videoSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<section class="p2-section p2-surface-soft-blue p2-video-intro-section" id="video-pembuka" aria-labelledby="videoPembukaHeading">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="p2-video-stage">
                    <svg class="p2-video-orbit" viewBox="0 0 420 560" fill="none" aria-hidden="true">
                        <circle cx="72" cy="96" r="108" stroke="rgba(30, 127, 195, 0.16)" stroke-width="1.4"/>
                        <circle cx="352" cy="468" r="118" stroke="rgba(124, 193, 66, 0.22)" stroke-width="1.4"/>
                    </svg>

                    <div class="p2-video-frame" data-intro-video-player>
                        <video
                            class="p2-video-el"
                            controls
                            playsinline
                            preload="none"
                            poster="{{ $posterUrl }}"
                            width="720"
                            height="1280"
                            aria-label="Video pembuka P2JAPSI bersama Sitti Rahmah Marsidi, M.Psi., Psikolog">
                            <source src="{{ $videoUrl }}" type="video/mp4">
                            Browser Anda belum mendukung pemutaran video HTML5.
                            <a href="{{ $videoUrl }}">Unduh video pembuka P2JAPSI</a>.
                        </video>

                        <button
                            type="button"
                            class="p2-video-cover"
                            data-intro-video-trigger
                            aria-label="Putar video pembuka P2JAPSI berdurasi 1 menit 45 detik">
                            <img
                                src="{{ $posterUrl }}"
                                alt="Sitti Rahmah Marsidi, M.Psi., Psikolog menyambut pengunjung dalam video pembuka P2JAPSI"
                                class="p2-video-poster-img"
                                width="720"
                                height="1280"
                                loading="lazy"
                                decoding="async">
                            <span class="p2-video-scrim" aria-hidden="true"></span>
                            <span class="p2-video-play-btn" aria-hidden="true">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                </svg>
                            </span>
                            <span class="p2-video-caption">
                                <span class="p2-video-caption-meta">
                                    <span class="p2-video-caption-name">Sitti Rahmah Marsidi, M.Psi., Psikolog</span>
                                    <span class="p2-video-caption-role">Founder P2JAPSI &bull; Harapan Indah, Bekasi</span>
                                </span>
                                <span class="p2-video-duration tabular-nums">01:45</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <span class="p2-pill-tag mb-3">Video Perkenalan P2JAPSI</span>
                <h2 class="p2-section-title mb-3" id="videoPembukaHeading">
                    Psikologi Bukan Hanya Saat Ada Masalah, tetapi Juga untuk Memahami Diri &amp; Tumbuh Lebih Baik
                </h2>
                <p class="mb-4" style="max-width: 60ch;">
                    Simak sapaan singkat dari Founder P2JAPSI, <strong>Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</strong>, mengenai bagaimana ruang layanan kami di Harapan Indah, Bekasi hadir mendampingi berbagai tahap kehidupan Anda, keluarga, sekolah, hingga perusahaan.
                </p>

                <div class="p2-video-highlights mb-4">
                    @foreach ($videoHighlights as $item)
                        <div class="p2-video-highlight-item">
                            <div class="p2-video-highlight-icon p2-icon-box--{{ $item['tone'] }}" aria-hidden="true">
                                <i data-lucide="{{ $item['icon'] }}" width="20" height="20"></i>
                            </div>
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $item['title'] }}</h3>
                                <p class="small mb-0">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a
                        href="{{ $waVideoUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-wa">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>Konsultasi via WhatsApp</span>
                        <i data-lucide="arrow-up-right" width="17" height="17" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-outline">
                        <span>Jadwalkan Sesi</span>
                        <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
