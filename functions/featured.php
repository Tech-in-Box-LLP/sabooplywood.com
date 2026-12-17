<?php
/**
 * Home page "Featured Materials": text and order are managed in the admin (Catalogue > Featured Materials).
 * The on/off flag is products.is_featured; the rest sits in one row of site_settings.
 * Works without that table (a database that has not been through the admin yet): the defaults are used.
 */
function featuredSettings(): array
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }
    $settings = [
        'eyebrow' => 'FEATURED MATERIALS',
        'heading' => 'Featured materials for your project',
        'intro'   => 'Our most requested plywood, boards, doors, laminates and hardware, supplied in the grades, thicknesses and sizes you specify. Select a material, share your quantity and requirement, and we will confirm price and availability.',
        'speed'   => 5,
        'order'   => [],
    ];
    try {
        $rows = dbAll("SELECT setting_value FROM site_settings WHERE setting_key = 'featured_materials'");
        $saved = $rows ? json_decode((string) $rows[0]['setting_value'], true) : null;
        if (is_array($saved)) {
            $settings = array_merge($settings, $saved);
        }
    } catch (Throwable $e) {
        // table not created yet: keep the defaults
    }
    $settings['speed'] = max(3, min(15, (int) $settings['speed']));
    return $settings;
}

/** Featured products in the order chosen in the admin (anything not in that order goes last). */
function featuredProducts(array $products, int $limit = 12): array
{
    $items = array_values(array_filter($products, fn ($p) => !empty($p['is_featured'])));
    $pos = array_flip(array_map('intval', featuredSettings()['order']));
    usort($items, fn ($a, $b) => ($pos[$a['id']] ?? PHP_INT_MAX) <=> ($pos[$b['id']] ?? PHP_INT_MAX));
    return array_slice($items, 0, $limit);
}
