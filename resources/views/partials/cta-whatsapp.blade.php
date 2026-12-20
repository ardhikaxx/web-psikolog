@php
    $ctaId = $id ?? null;
    $ctaSurface = $surface ?? 'white';
    $ctaTone = $tone ?? 'green';
    $ctaTitle = $title ?? 'Butuh Bantuan Memilih Layanan Psikologi yang Tepat?';
    $ctaText = $text ?? 'Hubungi admin resmi P2JAPSI melalui WhatsApp untuk menanyakan jadwal konsultasi, pilihan layanan, maupun informasi pendaftaran.';
    $ctaButtonText = $buttonText ?? 'Chat WhatsApp Sekarang';
    $ctaWaMessage = $waMessage ?? 'Halo Admin P2JAPSI, saya ingin berkonsultasi mengenai layanan psikologi.';
    $ctaWaUrl = 'https://wa.me/6281901122321?text=' . urlencode($ctaWaMessage);
    $ctaNote = $note ?? '081901122321 (Senin–Sabtu, 08.00–19.00 WIB)';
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
        .p2-wa-cta-section {
            padding: 0 0 56px;
        }
        .p2-wa-cta-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            padding: 28px 34px;
            border-radius: var(--p2-radius-xl, 28px);
            border: 1px solid rgba(31, 50, 71, 0.10);
            box-shadow: 0 10px 26px -8px rgba(31, 50, 71, 0.09);
            transition: transform 0.34s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .p2-wa-cta-card:hover {
            transform: translate3d(0, -3px, 0);
            box-shadow: 0 20px 44px -14px rgba(31, 50, 71, 0.13);
        }
        .p2-wa-cta-card--green {
            background: linear-gradient(135deg, #F2FAF0 0%, #FFFFFF 100%);
            border-color: rgba(27, 135, 63, 0.18);
            color: #1B873F;
        }
        .p2-wa-cta-card--blue {
            background: linear-gradient(135deg, #FFFFFF 0%, #EDF6FD 100%);
            border-color: rgba(30, 127, 195, 0.18);
            color: #1E7FC3;
        }
        .p2-wa-cta-card--warm {
            background: linear-gradient(135deg, #FFFFFF 0%, #F2FAF0 100%);
            border-color: rgba(77, 138, 34, 0.18);
            color: #4D8A22;
        }
        .p2-wa-cta-orbit {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        .p2-wa-cta-body {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            flex: 1 1 auto;
            min-width: 0;
        }
        .p2-wa-cta-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background-color: #E4F5EA;
            border: 1px solid rgba(27, 135, 63, 0.16);
            color: #1B873F;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .p2-wa-cta-copy {
            min-width: 0;
        }
        .p2-wa-cta-title {
            font-size: clamp(1.18rem, 1.75vw, 1.44rem);
            font-weight: 800;
            color: var(--p2-ink, #1F3247);
            line-height: 1.28;
            margin-bottom: 0.35rem;
        }
        .p2-wa-cta-desc {
            font-size: 0.94rem;
            color: var(--p2-muted, #4A5A6B);
            line-height: 1.6;
            max-width: 60ch;
            margin-bottom: 0;
        }
        .p2-wa-cta-action {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            flex-shrink: 0;
        }
        .p2-wa-cta-note {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--p2-subtle, #667788);
        }
        .p2-wa-cta-note svg {
            flex-shrink: 0;
        }
        @media (max-width: 991.98px) {
            .p2-wa-cta-section {
                padding: 0 0 42px;
            }
            .p2-wa-cta-card {
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
                padding: 24px 22px;
                border-radius: var(--p2-radius-lg, 22px);
            }
            .p2-wa-cta-body {
                gap: 14px;
            }
            .p2-wa-cta-icon {
                width: 46px;
                height: 46px;
                border-radius: 14px;
            }
            .p2-wa-cta-action {
                align-items: stretch;
            }
            .p2-wa-cta-action .btn-p2-wa {
                width: 100%;
            }
            .p2-wa-cta-note {
                justify-content: center;
                text-align: center;
                font-size: 0.75rem;
            }
            .p2-wa-cta-orbit {
                opacity: 0.45;
            }
        }
    </style>
    @endpush
@endonce

<section
    @if ($ctaId) id="{{ $ctaId }}" @endif
    class="p2-wa-cta-section p2-surface-{{ $ctaSurface }}"
    aria-label="{{ $ctaTitle }}">
    <div class="container">
        <div class="p2-wa-cta-card p2-wa-cta-card--{{ $ctaTone }}">
            <svg class="p2-wa-cta-orbit" viewBox="0 0 360 180" fill="none" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
                <circle cx="310" cy="24" r="118" stroke="currentColor" stroke-width="1.2" opacity="0.14"/>
                <circle cx="330" cy="145" r="84" stroke="currentColor" stroke-width="1.2" opacity="0.10"/>
            </svg>

            <div class="p2-wa-cta-body">
                <div class="p2-wa-cta-icon" aria-hidden="true">
                    <i data-lucide="message-circle" width="24" height="24"></i>
                </div>
                <div class="p2-wa-cta-copy">
                    <h2 class="p2-wa-cta-title">{{ $ctaTitle }}</h2>
                    <p class="p2-wa-cta-desc">{{ $ctaText }}</p>
                </div>
            </div>

            <div class="p2-wa-cta-action">
                <a
                    href="{{ $ctaWaUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-p2-wa">
                    <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                    <span>{{ $ctaButtonText }}</span>
                    <i data-lucide="arrow-up-right" width="17" height="17" aria-hidden="true"></i>
                </a>
                <span class="p2-wa-cta-note tabular-nums">
                    <i data-lucide="clock" width="13" height="13" aria-hidden="true"></i>
                    <span>{{ $ctaNote }}</span>
                </span>
            </div>
        </div>
    </div>
</section>
