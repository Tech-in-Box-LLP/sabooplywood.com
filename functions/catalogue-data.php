<?php
/**
 * Loads the catalogue managed in the admin and shapes it into the arrays the pages use:
 *   $brands, $categories (every visible category), $categoryGroups (main → sub), $products.
 * Hidden categories/brands and draft products never reach the website.
 */
function loadCatalogue(): array
{
    $rows = dbAll('SELECT * FROM product_categories WHERE is_active = 1 ORDER BY sort_order, name');
    $toCategory = fn (array $r): array => [
        'id' => (int) $r['id'],
        'parent_id' => (int) $r['parent_id'],
        'name' => $r['name'],
        'slug' => $r['slug'],
        'description' => (string) $r['description'],
        'image' => mediaUrl($r['image']),
        'image_alt' => $r['image_alt'] ?: $r['name'],
        'icon' => $r['icon'] ?: 'layers',
        'show_on_home' => (bool) $r['show_on_home'],
        'meta_title' => (string) $r['meta_title'],
        'meta_description' => (string) $r['meta_description'],
    ];

    $categories = [];
    $categoryGroups = [];
    foreach ($rows as $row) {
        if ($row['parent_id'] !== null) {
            continue;
        }
        $group = $toCategory($row);
        $categories[] = $group;
        $group['items'] = [];
        foreach ($rows as $child) {
            if ((int) $child['parent_id'] !== $group['id']) {
                continue;
            }
            $item = $toCategory($child);
            $categories[] = $item;
            $group['items'][] = $item;
        }
        $categoryGroups[] = $group;
    }
    $visibleCategoryIds = array_column($categories, 'id');

    $brands = array_map(fn (array $r): array => [
        'id' => (int) $r['id'],
        'name' => $r['name'],
        'slug' => $r['slug'],
        'description' => (string) $r['description'],
        'logo' => $r['logo'] ? mediaUrl($r['logo']) : '',
        'show_on_home' => (bool) $r['show_on_home'],
        'meta_title' => (string) $r['meta_title'],
        'meta_description' => (string) $r['meta_description'],
    ], dbAll('SELECT * FROM brands WHERE is_active = 1 ORDER BY sort_order, name'));
    $visibleBrandIds = array_column($brands, 'id');

    $list = fn (?string $json): array => is_array($value = json_decode((string) $json, true)) ? $value : [];
    $products = [];
    foreach (dbAll("SELECT * FROM products WHERE status = 'published' ORDER BY sort_order, id DESC") as $r) {
        if (!in_array((int) $r['category_id'], $visibleCategoryIds, true)) {
            continue;
        }
        $image = mediaUrl($r['image']);
        $brandId = (int) $r['brand_id'];
        $products[] = [
            'id' => (int) $r['id'],
            'category_id' => (int) $r['category_id'],
            'brand_id' => in_array($brandId, $visibleBrandIds, true) ? $brandId : 0,
            'name' => $r['name'],
            'slug' => $r['slug'],
            'sku' => (string) $r['sku'],
            'short_description' => (string) $r['short_description'],
            'description' => (string) $r['description'],
            'image' => $image,
            'images' => array_merge([$image], array_map('mediaUrl', $list($r['gallery']))),
            'image_alt' => $r['image_alt'] ?: $r['name'],
            'unit' => $r['unit'] ?: 'Units',
            'price_text' => (string) $r['price_text'],
            'variants' => $list($r['variants']),
            'features' => $list($r['features']),
            'applications' => $list($r['applications']),
            'specifications' => $list($r['specifications']),
            'is_featured' => (bool) $r['is_featured'],
            'is_illustrative' => (bool) $r['is_illustrative'],
            'created_at' => $r['created_at'],
            'meta_title' => (string) $r['meta_title'],
            'meta_description' => (string) $r['meta_description'],
        ];
    }

    return compact('brands', 'categories', 'categoryGroups', 'products');
}
