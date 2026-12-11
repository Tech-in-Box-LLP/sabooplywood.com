<?php
/**
 * One-time (re-runnable) setup that connects the website to the admin database.
 *
 *   C:\xampp\php\php.exe database\setup.php
 *
 * 1. Creates the catalogue tables (schema.sql).
 * 2. Imports the starter categories, brands, products and articles from database/seed
 *    — only into empty tables, so it never overwrites what you edited in the admin.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line only.');
}

require __DIR__ . '/../functions/db.php';

$pdo = db();
$run = function (string $sql, array $params = []) use ($pdo): PDOStatement {
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement;
};
$insert = function (string $table, array $row) use ($pdo, $run): int {
    $columns = array_keys($row);
    $run(
        "INSERT INTO `$table` (`" . implode('`,`', $columns) . '`) VALUES (' . implode(',', array_fill(0, count($columns), '?')) . ')',
        array_values($row)
    );
    return (int) $pdo->lastInsertId();
};
$count = fn (string $table): int => (int) $run("SELECT COUNT(*) FROM `$table`")->fetchColumn();
$json = fn ($value): string => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if (!$run("SHOW TABLES LIKE 'posts'")->fetchColumn()) {
    exit("The admin CMS tables are missing. Import admin/database/migration.sql into your database first.\n");
}

// ── Tables ──────────────────────────────────────────────────────────────
$schema = preg_replace('/^\s*--.*$/m', '', file_get_contents(__DIR__ . '/schema.sql'));
foreach (array_filter(array_map('trim', explode(';', $schema))) as $sql) {
    $pdo->exec($sql);
}
if (!$run("SHOW COLUMNS FROM posts LIKE 'featured_image_url'")->fetch()) {
    $pdo->exec('ALTER TABLE posts ADD COLUMN featured_image_url VARCHAR(500) NULL AFTER featured_image_id');
}
if (!$run("SHOW COLUMNS FROM product_categories LIKE 'long_description'")->fetch()) {
    $pdo->exec('ALTER TABLE product_categories ADD COLUMN long_description TEXT NULL AFTER description, ADD COLUMN faqs TEXT NULL AFTER long_description');
}
echo "Tables ready.\n";

// ── Admin settings (applied once, so later changes in the admin are kept) ──
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'catalogue_setup_done'")->fetchColumn()) {
    $settings = [
        'permalink_structure' => '/blog-post.php?slug=%postname%',
        'destinations_enabled' => '0', 'packages_enabled' => '0', 'services_enabled' => '0',
        'projects_enabled' => '0', 'pages_enabled' => '0',
        'catalogue_setup_done' => '1',
    ];
    foreach ($settings as $key => $value) {
        $run('INSERT INTO global_seo_settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)', [$key, $value]);
    }
    echo "Admin settings updated.\n";
}

// ── Catalogue ───────────────────────────────────────────────────────────
if ($count('product_categories') === 0 && $count('products') === 0 && $count('brands') === 0) {
    $categories = require __DIR__ . '/seed/categories.php';
    $groups = require __DIR__ . '/seed/taxonomy.php';
    $brands = require __DIR__ . '/seed/brands.php';
    $products = require __DIR__ . '/seed/products.php';

    $pdo->beginTransaction();

    foreach ($brands as $i => $brand) {
        $insert('brands', [
            'id' => $brand['id'], 'name' => $brand['name'], 'slug' => $brand['slug'],
            'description' => $brand['description'], 'sort_order' => $i + 1,
        ]);
    }

    $icons = ['plywood-products' => 'layers', 'doors' => 'door-open', 'laminates' => 'panel-top', 'veneer' => 'layout-template', 'cement-board' => 'box', 'other-products' => 'boxes'];
    $groupImages = ['doors' => 'photo-1600607687939-ce8a6c25118c', 'laminates' => 'photo-1600566753086-00f18fb6b3ea', 'veneer' => 'photo-1620626011761-996317b8d101', 'cement-board' => 'photo-1600585154340-be6161a56a0c', 'other-products' => 'photo-1600210492486-724fe5c67fb0'];
    $bySlug = array_column($categories, null, 'slug');
    // Sub-categories keep their original ids (products point at them); main categories follow.
    $nextGroupId = max(array_column($categories, 'id')) + 1;

    foreach ($groups as $g => $group) {
        $groupId = $nextGroupId++;
        $insert('product_categories', [
            'id' => $groupId, 'name' => $group['name'], 'slug' => $group['slug'], 'description' => $group['description'],
            'image' => isset($groupImages[$group['slug']])
                ? 'https://images.unsplash.com/' . $groupImages[$group['slug']] . '?auto=format&fit=crop&w=1200&q=85'
                : $categories[0]['image'],
            'icon' => $icons[$group['slug']] ?? 'layers', 'sort_order' => $g + 1,
        ]);
        foreach ($group['items'] as $i => $item) {
            $category = $bySlug[$item['catalogue_slug']];
            $insert('product_categories', [
                'id' => $category['id'], 'parent_id' => $groupId, 'name' => $category['name'], 'slug' => $category['slug'],
                'description' => $category['description'], 'image' => $category['image'],
                'image_alt' => $category['image_alt'] ?? null, 'sort_order' => $i + 1,
            ]);
        }
    }

    foreach ($products as $i => $p) {
        $insert('products', [
            'id' => $p['id'], 'category_id' => $p['category_id'], 'brand_id' => $p['brand_id'] ?: null,
            'name' => $p['name'], 'slug' => $p['slug'], 'description' => $p['description'],
            'image' => $p['image'], 'image_alt' => $p['image_alt'] ?? null,
            'gallery' => $json(array_values(array_diff($p['images'], [$p['image']]))),
            'unit' => $p['unit'], 'variants' => $json($p['variants']), 'features' => $json($p['features']),
            'applications' => $json($p['applications']), 'specifications' => $json($p['specifications']),
            'status' => 'published', 'is_featured' => $i < 4 ? 1 : 0, 'is_illustrative' => 1, 'sort_order' => $i + 1,
        ]);
    }

    $pdo->commit();
    printf("Imported %d categories, %d brands, %d products.\n", $count('product_categories'), $count('brands'), $count('products'));
} else {
    echo "Catalogue already has data — left untouched.\n";
}

// ── Blog articles ───────────────────────────────────────────────────────
$articles = require __DIR__ . '/seed/blog.php';
$authorId = $run('SELECT id FROM users ORDER BY id LIMIT 1')->fetchColumn() ?: null;
$added = 0;
$blogRewritten = (bool) $run("SELECT 1 FROM global_seo_settings WHERE `key` = 'blog_content_v2'")->fetchColumn();
foreach ($articles as $i => $article) {
    if ($blogRewritten || $run('SELECT id FROM posts WHERE slug = ?', [$article['slug']])->fetchColumn()) {
        continue;
    }
    $topicSlug = strtolower(str_replace(' ', '-', $article['topic']));
    $topicId = $run('SELECT id FROM categories WHERE slug = ?', [$topicSlug])->fetchColumn()
        ?: $insert('categories', ['name' => $article['topic'], 'slug' => $topicSlug]);
    $postId = $insert('posts', [
        'title' => $article['title'], 'slug' => $article['slug'], 'excerpt' => $article['excerpt'],
        'content' => $article['content'], 'featured_image_url' => $article['image'], 'author_id' => $authorId,
        'status' => 'published', 'published_at' => date('Y-m-d 10:00:00', strtotime('-' . (($i + 1) * 3) . ' days')),
    ]);
    $insert('post_category', ['post_id' => $postId, 'category_id' => $topicId]);
    $faqs = [
        'Where can I confirm exact specifications?' => 'Ask the seller for current manufacturer product information and verify the details before purchase.',
        'Can this guide replace product documentation?' => 'No. Use it as a checklist and confirm product-specific requirements with the manufacturer or a qualified professional.',
    ];
    $order = 0;
    foreach ($faqs as $question => $answer) {
        $insert('faq_blocks', ['content_type' => 'post', 'content_id' => $postId, 'question' => $question, 'answer' => $answer, 'sort_order' => $order++]);
    }
    $added++;
}
// ── Indicative price ranges (only where no price is set yet) ────────────
$priced = 0;
foreach (require __DIR__ . '/seed/price-ranges.php' as $name => [$min, $max]) {
    $priced += $run("UPDATE products SET price_text = ? WHERE name = ? AND (price_text IS NULL OR price_text = '')",
        ['₹' . number_format($min) . ' – ₹' . number_format($max), $name])->rowCount();
}
echo "Prices: $priced product(s) given an indicative range.\n";
// ── Professional catalogue content (names, specs, variants, SEO) — applied once ─────
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'catalogue_content_v2'")->fetchColumn()) {
    $content = json_decode(file_get_contents(__DIR__ . '/seed/catalogue-content.json'), true);
    $encode = fn($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    foreach ($content['products'] as $name => $p) {
        $run('UPDATE products SET short_description=?, description=?, features=?, applications=?, specifications=?, variants=?, meta_title=?, meta_description=?, is_illustrative=0, slug=?, image_alt=? WHERE name=?',
            [$p['short_description'], $p['description'], $encode($p['features']), $encode($p['applications']), $encode($p['specifications']), $encode($p['variants']), $p['meta_title'], $p['meta_description'], trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-'), $name, $name]);
    }
    foreach ($content['categories'] as $slug => $c) {
        $run('UPDATE product_categories SET description=?, meta_title=?, meta_description=? WHERE slug=?', [$c['description'], $c['meta_title'], $c['meta_description'], $slug]);
    }
    foreach ($content['brands'] as $name => $b) {
        $run('UPDATE brands SET description=?, meta_title=?, meta_description=? WHERE name=?', [$b['description'], $b['meta_title'], $b['meta_description'], $name]);
    }
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('catalogue_content_v2', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Catalogue content applied.\n";
}
// ── Blog articles: SEO-friendly rewrite (applied once) ──────────────────
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'blog_content_v2'")->fetchColumn()) {
    $run("UPDATE product_categories SET slug = 'marine-plywood' WHERE slug = 'plywood' AND parent_id IS NOT NULL");
    foreach (json_decode(file_get_contents(__DIR__ . '/seed/blog-content.json'), true) as $a) {
        $id = $run('SELECT id FROM posts WHERE slug = ? OR slug = ?', [$a['old_slug'], $a['slug']])->fetchColumn();
        if (!$id) { continue; }
        $run('UPDATE posts SET slug=?, title=?, excerpt=?, content=?, featured_image_url=? WHERE id=?', [$a['slug'], $a['title'], $a['excerpt'], $a['content'], $a['image'], $id]);
        $run("DELETE FROM seo_meta WHERE content_type='post' AND content_id=?", [$id]);
        $run("INSERT INTO seo_meta (content_type, content_id, seo_title, meta_description) VALUES ('post', ?, ?, ?)", [$id, $a['seo_title'], $a['meta_description']]);
        $run("DELETE FROM faq_blocks WHERE content_type='post' AND content_id=?", [$id]);
        foreach ($a['faqs'] as $i => $f) {
            $run("INSERT INTO faq_blocks (content_type, content_id, question, answer, sort_order) VALUES ('post', ?, ?, ?, ?)", [$id, $f['question'], $f['answer'], $i]);
        }
    }
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('blog_content_v2', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Blog articles rewritten.\n";
}
// ── Category pages: long description + FAQs (applied once, so later edits are kept) ──
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'category_content_v3'")->fetchColumn()) {
    foreach (json_decode(file_get_contents(__DIR__ . '/seed/category-content.json'), true) as $slug => $c) {
        $run('UPDATE product_categories SET long_description=?, faqs=? WHERE slug=?', [implode("\n\n", $c['long_description']), json_encode($c['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $slug]);
    }
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('category_content_v3', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Category content applied.\n";
}
// ── Brands we supply, with logos (applied once; later changes in the admin are kept) ──
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'brands_v5'")->fetchColumn()) {
    foreach (json_decode(file_get_contents(__DIR__ . '/seed/brands.json'), true) as $b) {
        $exists = $run('SELECT id FROM brands WHERE slug = ?', [$b['slug']])->fetchColumn();
        if ($exists) {
            $run('UPDATE brands SET logo = ? WHERE id = ?', [$b['logo'], $exists]);
            continue;
        }
        $run('INSERT INTO brands (name, slug, description, logo, sort_order, is_active, show_on_home, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, 1, 1, ?, ?)',
            [$b['name'], $b['slug'], $b['description'], $b['logo'], $b['sort_order'], $b['meta_title'], $b['meta_description']]);
    }
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('brands_v5', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Brands added.\n";
}
// ── About text for each sub-category (only where empty, so edits are kept) ──
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'subcategory_content_v1'")->fetchColumn()) {
    $about = json_decode((string) file_get_contents(__DIR__ . '/seed/subcategory-content.json'), true)['content'] ?? [];
    $filled = 0;
    foreach ($about as $slug => $paragraphs) {
        $filled += $run(
            "UPDATE product_categories SET long_description = ? WHERE slug = ? AND parent_id IS NOT NULL AND (long_description IS NULL OR long_description = '')",
            [implode("\n\n", $paragraphs), $slug]
        )->rowCount();
    }
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('subcategory_content_v1', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Sub-category text: $filled categor(ies) filled.\n";
}

// ── Which brand sells which category (applied once; re-sync with sync-brand-categories.php) ──
if (!$run("SELECT 1 FROM global_seo_settings WHERE `key` = 'brand_categories_v6'")->fetchColumn()) {
    require_once __DIR__ . '/sync-brand-categories.php';
    $synced = syncBrandCategories($pdo);
    $run("INSERT INTO global_seo_settings (`key`, `value`) VALUES ('brand_categories_v6', '1') ON DUPLICATE KEY UPDATE `value` = '1'");
    echo "Brand categories: {$synced['links']} link(s) saved.\n";
    foreach ($synced['problems'] as $problem) {
        echo "  ! $problem\n";
    }
}
echo "Blog: $added article(s) imported.\nDone.\n";
