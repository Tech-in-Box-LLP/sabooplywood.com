<?php
/**
 * Which brand sells which category / sub-category.
 *
 * The mapping lives in database/seed/brand-categories.json (brand slug → sub-category slugs).
 * A brand can sit under many categories, and a category can have many brands.
 *
 *   php database/sync-brand-categories.php
 *
 * Replaces the whole brand_categories table with the file, so the file is the single source of truth.
 */
function syncBrandCategories(PDO $pdo): array
{
    $data = json_decode((string) file_get_contents(__DIR__ . '/seed/brand-categories.json'), true);
    $map = is_array($data['brands'] ?? null) ? $data['brands'] : [];

    $brandIds = $pdo->query('SELECT slug, id FROM brands')->fetchAll(PDO::FETCH_KEY_PAIR);
    $categoryIds = $pdo->query('SELECT slug, id FROM product_categories')->fetchAll(PDO::FETCH_KEY_PAIR);

    $rows = [];
    $problems = [];
    foreach ($map as $brandSlug => $categorySlugs) {
        if (!isset($brandIds[$brandSlug])) {
            $problems[] = "Unknown brand: $brandSlug";
            continue;
        }
        foreach (array_values(array_unique((array) $categorySlugs)) as $order => $categorySlug) {
            if (!isset($categoryIds[$categorySlug])) {
                $problems[] = "Unknown category for $brandSlug: $categorySlug";
                continue;
            }
            $rows[] = [(int) $brandIds[$brandSlug], (int) $categoryIds[$categorySlug], $order];
        }
    }

    $pdo->beginTransaction();
    $pdo->exec('DELETE FROM brand_categories');
    $insert = $pdo->prepare('INSERT INTO brand_categories (brand_id, category_id, sort_order) VALUES (?, ?, ?)');
    foreach ($rows as $row) {
        $insert->execute($row);
    }
    $pdo->commit();

    return ['links' => count($rows), 'problems' => $problems];
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    require __DIR__ . '/../functions/db.php';
    $result = syncBrandCategories(db());
    echo "Brand → category links saved: {$result['links']}\n";
    foreach ($result['problems'] as $problem) {
        echo "  ! $problem\n";
    }
}
