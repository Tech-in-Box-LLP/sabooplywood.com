<?php
/** Structured data (JSON-LD) helpers. Schemas are collected during the request and printed before </body>. */
function jsonLd(array $data): void { $GLOBALS['jsonLd'][] = $data + ['@context' => 'https://schema.org']; }

function renderJsonLd(): string
{
    $out = '';
    foreach ($GLOBALS['jsonLd'] ?? [] as $data) {
        $out .= '<script type="application/ld+json">'.json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP).'</script>';
    }
    return $out;
}

/** "₹1,600 – ₹2,200" => [1600, 2200] */
function priceBounds(?string $text): ?array
{
    if (!$text || !preg_match_all('/\d[\d,]*/', $text, $m) || !$m[0]) { return null; }
    $nums = array_map(fn($n) => (int) str_replace(',', '', $n), $m[0]);
    return [min($nums), max($nums)];
}

function faqSchema(array $faqs): ?array
{
    if (!$faqs) { return null; }
    $items = [];
    foreach ($faqs as $q => $a) { $items[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]]; }
    return ['@type' => 'FAQPage', 'mainEntity' => $items];
}

function organizationSchema(): array
{
    global $site;
    $org = ['@type' => 'HardwareStore', '@id' => $site['url'].'/#organization', 'name' => $site['name'], 'url' => $site['url'],
        'description' => 'Plywood, block board, doors, laminates, veneers, HDHMR, MDF and kitchen hardware dealer in Gandhibagh, Nagpur.',
        'image' => 'https://images.pexels.com/photos/7479035/pexels-photo-7479035.jpeg?auto=compress&cs=tinysrgb&w=1200&h=1000&fit=crop',
        'founder' => ['@type' => 'Person', 'name' => $site['owner']], 'foundingDate' => $site['established'], 'areaServed' => $site['city'],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $site['latitude'], 'longitude' => $site['longitude']],
        'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $site['open_days'], 'opens' => $site['opens'], 'closes' => $site['closes']]]];
    if ($site['phone']) { $org['telephone'] = $site['phone']; $org['contactPoint'] = [['@type' => 'ContactPoint', 'telephone' => $site['phone'], 'contactType' => 'sales', 'availableLanguage' => ['English', 'Hindi']]]; }
    if ($site['email']) { $org['email'] = $site['email']; }
    if ($site['address']) { $org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => 'Paliwal Bhawan, Gandhibagh, near Kali Mata Mandir', 'addressLocality' => $site['city'], 'addressRegion' => $site['region'], 'postalCode' => $site['postal_code'], 'addressCountry' => 'IN']; }
    return $org;
}
