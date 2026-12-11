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
    $org = ['@type' => 'Organization', '@id' => $site['url'].'/#organization', 'name' => $site['name'], 'url' => $site['url'],
        'description' => 'Supplier of plywood, block board, doors, laminates, veneers, HDHMR, MDF and kitchen hardware.'];
    if ($site['phone']) { $org['telephone'] = $site['phone']; $org['contactPoint'] = [['@type' => 'ContactPoint', 'telephone' => $site['phone'], 'contactType' => 'sales', 'availableLanguage' => ['English', 'Hindi']]]; }
    if ($site['email']) { $org['email'] = $site['email']; }
    if ($site['address']) { $org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $site['address'], 'addressCountry' => 'IN']; }
    return $org;
}
