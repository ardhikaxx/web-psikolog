@props(['faqs' => []])

@if (! empty($faqs))
    @php
        $faqEntities = [];
        foreach ($faqs as $faq) {
            $question = trim(html_entity_decode(strip_tags((string) ($faq['q'] ?? '')), ENT_QUOTES, 'UTF-8'));
            $answer = trim(html_entity_decode(strip_tags((string) ($faq['a'] ?? '')), ENT_QUOTES, 'UTF-8'));
            if ($question !== '' && $answer !== '') {
                $faqEntities[] = [
                    '@type' => 'Question',
                    'name' => $question,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $answer,
                    ],
                ];
            }
        }

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ];
    @endphp
    @if (! empty($faqEntities))
        @push('schema')
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endpush
    @endif
@endif
