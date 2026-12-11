@props([
    'name' => '',
    'description' => '',
    'serviceType' => 'Layanan Psikologi',
    'image' => null,
    'audience' => null,
])

@php
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $name,
        'description' => $description,
        'serviceType' => $serviceType,
        'url' => url()->current(),
        'provider' => [
            '@id' => url('/') . '#organization',
        ],
        'areaServed' => [
            ['@type' => 'Place', 'name' => 'Harapan Indah, Bekasi'],
            ['@type' => 'City', 'name' => 'Kota Bekasi'],
            ['@type' => 'AdministrativeArea', 'name' => 'Kabupaten Bekasi'],
        ],
    ];

    if (! empty($image)) {
        $serviceSchema['image'] = $image;
    }

    if (! empty($audience)) {
        $serviceSchema['audience'] = [
            '@type' => 'Audience',
            'audienceType' => $audience,
        ];
    }
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($serviceSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
