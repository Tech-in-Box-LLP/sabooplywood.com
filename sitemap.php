<?php
// Served as /sitemap.xml (see .htaccess). Built from the database, so new items appear by themselves.
require 'functions/helpers.php';

$paths = ['', ...($hasProducts ? ['products.php'] : []), 'categories.php', 'brands.php', 'projects.php', 'about.php', 'blog.php', 'contact.php', 'privacy-policy.php'];
foreach ($categoryGroups as $group) {
    $paths[] = categoryUrl($group);
    foreach ($group['items'] as $item) {
        $paths[] = categoryUrl($item);
    }
}
foreach ($brands as $brand) {
    // A brand page with neither categories nor products is an enquiry page that stays out of search results.
    if (!empty($brand['category_ids']) || array_filter($products, fn ($p) => $p['brand_id'] === $brand['id'])) {
        $paths[] = 'brand.php?slug=' . rawurlencode($brand['slug']);
    }
}
foreach ($products as $product) {
    $paths[] = 'product.php?slug=' . rawurlencode($product['slug']);
}
foreach (blogPosts('', '', 1, 5000)['posts'] as $post) {
    $paths[] = 'blog-post.php?slug=' . rawurlencode($post['slug']);
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($paths as $path) {
    echo '  <url><loc>', e($site['url'] . '/' . $path), "</loc></url>\n";
}
echo "</urlset>\n";
