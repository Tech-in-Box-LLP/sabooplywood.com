<?php
/**
 * Applies database/seed/content-2026.php to the catalogue: text, images and SEO fields.
 * Run from the command line:  php database/update-content.php
 * Back up the database first. It overwrites content edited in the admin for the same items,
 * and clears indicative price ranges (the site then shows "Price on request").
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../functions/db.php';

$data = require __DIR__.'/seed/content-2026.php';
['images' => $images, 'categories' => $categories, 'plyTypes' => $plyTypes, 'products' => $singles, 'brands' => $brands] = $data;
$json = fn ($value) => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$img = function (string $key) use ($images): array {
    if (!isset($images[$key])) { throw new RuntimeException("Unknown image '$key'"); }
    return $images[$key];
};

$pdo = db();
$pdo->beginTransaction();
try {
    /* Categories */
    $find = $pdo->prepare('SELECT id FROM product_categories WHERE slug = ?');
    $save = $pdo->prepare('UPDATE product_categories SET description=?, long_description=?, faqs=?, image=?, image_alt=?, meta_title=?, meta_description=? WHERE id=?');
    $done = ['categories' => 0, 'products' => 0, 'brands' => 0];
    foreach ($categories as $slug => $c) {
        $find->execute([$slug]);
        if (!($id = $find->fetchColumn())) { echo "skipped category $slug (not found)\n"; continue; }
        [$url, $alt] = $img($c['img']);
        $save->execute([$c['desc'], $c['long'], $json($c['faqs']), $url, $alt, $c['mt'], $c['md'], $id]);
        $done['categories']++;
    }

    /* Products */
    $save = $pdo->prepare('UPDATE products SET short_description=?, description=?, image=?, image_alt=?, gallery=?, features=?, applications=?, specifications=?, meta_title=?, meta_description=?, price_text=NULL WHERE id=?');
    $seen = [];
    foreach ($pdo->query('SELECT id, name FROM products')->fetchAll() as $row) {
        $name = $row['name'];
        if (preg_match('/^(\d+)mm (.+)$/', $name, $m) && isset($plyTypes[$m[2]]['use'][$m[1]])) {
            [, $mm, $type] = $m;
            $t = $plyTypes[$type];
            // Thickness variants of one type share photographs but lead with a different one.
            $order = array_keys($t['use']);
            $keys = $t['imgs'];
            for ($i = array_search((int) $mm, $order, false); $i > 0; $i--) { $keys[] = array_shift($keys); }
            $lower = strtolower($type);
            $sizes = '8 × 4 ft, 7 × 4 ft, 6 × 4 ft';
            $short = "$mm mm $lower in $sizes. ".$t['use'][$mm];
            $description = "$mm mm $lower {$t['intro']}\n\n{$t['use'][$mm]} Tell us the sheet size and quantity, and we will confirm brand options and the current rate at our Gandhibagh, Nagpur shop.";
            $features = $t['features'];
            $apps = $t['apps'];
            $specs = ['Product type' => $type, 'Thickness' => "$mm mm", 'Available sizes' => $sizes, 'Grade / relevant standard' => $t['grade'], 'Bonding' => $t['bond']];
            $title = "$mm mm $type in Nagpur | {$t['mt']}";
            $metaDescription = "$mm mm $lower ({$t['grade']}) in 8×4, 7×4 and 6×4 ft at Saboo Plywood, Gandhibagh, Nagpur. Get today's rate on WhatsApp.";
            if ($type === 'Calibrated Plywood') { $metaDescription = "$mm mm calibrated plywood with uniform thickness for modular work. 8×4, 7×4 and 6×4 ft at Saboo Plywood, Nagpur."; }
        } elseif (isset($singles[$name])) {
            [$keys, $short, $description, $features, $apps, $specs, $title, $metaDescription] = $singles[$name];
        } else {
            echo "skipped product $name (no content)\n";
            continue;
        }
        $photos = array_map($img, $keys);
        $gallery = array_column(array_slice($photos, 1), 0);
        $save->execute([$short, $description, $photos[0][0], $photos[0][1], $json($gallery), $json($features), $json($apps), $json($specs), $title, $metaDescription, $row['id']]);
        $seen[$name] = true;
        $done['products']++;
    }

    /* Brands */
    $save = $pdo->prepare('UPDATE brands SET description=?, meta_title=?, meta_description=? WHERE name=?');
    foreach ($brands as $name => $text) {
        $short = mb_strlen($text) > 155 ? rtrim(mb_substr($text, 0, mb_strrpos(mb_substr($text, 0, 153), ' ')), ' ,.').'…' : $text;
        $save->execute([$text, $name.' in Nagpur – Ask for a Quote', $short, $name]);
        $done['brands'] += $save->rowCount();
    }

    /* Blog posts: a matching lead photograph */
    $save = $pdo->prepare('UPDATE posts SET featured_image_url=? WHERE slug=?');
    foreach ([
        'how-to-choose-plywood' => 'ply_stack',
        'plywood-specifications-explained' => 'ply_spruce',
        'how-to-get-plywood-quote' => 'lam_swatches',
        'marine-vs-commercial-plywood' => 'ply_birch',
        'plywood-sheet-size-guide' => 'ply_warehouse',
        'plywood-ordering-checklist' => 'ply_offcuts',
    ] as $slug => $key) {
        $save->execute([$img($key)[0], $slug]);
    }
    $pdo->commit();
    echo $json($done), PHP_EOL;
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, 'Nothing changed: '.$e->getMessage().PHP_EOL);
    exit(1);
}
