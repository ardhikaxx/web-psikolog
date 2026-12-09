@php
    $p2Clients = [
        ['name' => 'PT. Motasa Indonesia', 'file' => 'pt-motasa-indonesia.webp'],
        ['name' => 'PT. Kastara Teknologi Internasional', 'file' => 'pt-kastara-teknologi-internasional.webp'],
        ['name' => 'SWI Logistics', 'file' => 'swi-logistics.webp'],
        ['name' => 'ORI – a Composite Company', 'file' => 'ori-composite-company.webp'],
        ['name' => 'BSP', 'file' => 'bsp.webp'],
        ['name' => 'PT Denapella Lestari', 'file' => 'pt-denapella-lestari.webp'],
        ['name' => 'SEA – PT Sadhana Ekapraya Amitra', 'file' => 'pt-sadhana-ekapraya-amitra.webp'],
        ['name' => 'PT. Citra Vita Buana', 'file' => 'pt-citra-vita-buana.webp'],
        ['name' => 'KNCV', 'file' => 'kncv.webp'],
        ['name' => 'Berindo Jaya', 'file' => 'berindo-jaya.webp'],
        ['name' => 'PT Samamaju Prima', 'file' => 'pt-samamaju-prima.webp'],
        ['name' => 'OTT Logistics', 'file' => 'ott-logistics.webp'],
        ['name' => 'SMS – Semesta Mitra Sejahtera', 'file' => 'semesta-mitra-sejahtera.webp'],
        ['name' => 'LEGE Coffee & Toastie', 'file' => 'lege-coffee-toastie.webp'],
        ['name' => 'SakuraLand', 'file' => 'sakuraland.webp'],
    ];
@endphp

<!-- P2Japsi's Clients (Auto-Scrolling Circular Logo Marquee) -->
<section class="p2-section p2-clients-section" id="p2japsi-clients" aria-labelledby="p2japsi-clients-heading">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag mb-3">
                    <i data-lucide="handshake" width="15" height="15" aria-hidden="true"></i>
                    <span>Klien &amp; Mitra P2JAPSI</span>
                </span>
                <h2 class="p2-section-title mb-2" id="p2japsi-clients-heading">P2Japsi&rsquo;s Clients</h2>
                <p class="mb-0">
                    Dipercaya oleh berbagai perusahaan, institusi, dan mitra usaha dalam layanan asesmen psikologi, rekrutmen, serta pengembangan sumber daya manusia.
                </p>
            </div>
        </div>
    </div>

    <div class="p2-clients-marquee" data-marquee data-marquee-duration="38" aria-label="Daftar logo klien dan mitra P2JAPSI">
        <div class="p2-clients-track" data-marquee-track>
            @foreach ([1, 2] as $loopCopy)
                <div class="p2-clients-group" @if($loopCopy === 2) aria-hidden="true" @endif>
                    @foreach ($p2Clients as $client)
                        <div class="p2-client-item">
                            <div class="p2-client-circle" title="{{ $client['name'] }}">
                                <img
                                    src="{{ asset('assets/logo-partners/' . $client['file']) }}"
                                    alt="{{ $loopCopy === 1 ? 'Logo ' . $client['name'] : '' }}"
                                    class="p2-client-logo-img"
                                    width="512"
                                    height="512"
                                    decoding="async">
                            </div>
                            <span class="p2-client-name">{{ $client['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
