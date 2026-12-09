<?php
/**
 * Health check for the website ⇄ admin connection.
 *   C:\xampp\php\php.exe scripts\check.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line only.');
}
require __DIR__ . '/../functions/helpers.php';

$problems = [];
foreach ($products as $p) {
    if (str_ends_with($p['image'], 'placeholder.svg')) {
        $problems[] = "No photo: {$p['name']}";
    }
}
foreach ($categories as $c) {
    if (str_ends_with($c['image'], 'placeholder.svg')) {
        $problems[] = "No photo for category: {$c['name']}";
    }
}
foreach (array_merge($products, $categories) as $item) {
    $path = rawurldecode($item['image']);
    if (str_starts_with($path, 'admin/public/uploads/') && !is_file(__DIR__ . '/../admin/storage/uploads/' . substr($path, 21))) {
        $problems[] = "Missing image file for {$item['name']}: {$path}";
    }
}

$hidden = (int) dbAll("SELECT COUNT(*) AS n FROM products WHERE status = 'published'")[0]['n'] - count($products);
if ($hidden > 0) {
    $problems[] = "$hidden published product(s) are not shown because their category is hidden.";
}

printf(
    "Connected. Website shows %d products, %d categories, %d brands and %d articles.\n",
    count($products), count($categories), count($brands), blogPosts()['total']
);
echo $problems ? "Things to look at:\n - " . implode("\n - ", $problems) . "\n" : "No problems found.\n";
