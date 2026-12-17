<?php
/**
 * Local development only. PHP's built-in server sends every file uncompressed and with no caching,
 * which makes the site look much slower in Lighthouse than it is on a real web host.
 * This router makes the built-in server behave like one: it gzips text files and sets cache headers.
 *
 * Start the site with:   php -S localhost:8000 dev-router.php     (or double-click start-server.bat)
 * It is not used on the live website, where Apache/LiteSpeed does this through .htaccess.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . rawurldecode($path);

// Same rules as .htaccess: never serve the git history or internal PHP folders, and map sitemap.xml to sitemap.php.
if (preg_match('#(^|/)\.git(/|$)#', $path) || preg_match('#^/(includes|functions|config|database|scripts|resources)/#', $path)
    || preg_match('#^/(package(-lock)?\.json|dev-router\.php|start-server\.bat|tailwind\.config\.js|README\.md|\.gitignore|\.env)$#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
if ($path === '/sitemap.xml') {
    $path = '/sitemap.php';
    $_SERVER['SCRIPT_NAME'] = $path;
    $file = __DIR__ . $path;
}

if ($path !== '/' && is_file($file) && strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php') {
    $types = [
        'css' => 'text/css', 'js' => 'application/javascript', 'svg' => 'image/svg+xml', 'json' => 'application/json',
        'txt' => 'text/plain', 'xml' => 'application/xml', 'html' => 'text/html',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'gif' => 'image/gif',
        'ico' => 'image/x-icon', 'woff2' => 'font/woff2', 'woff' => 'font/woff',
    ];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (isset($types[$ext]) && !str_contains($file, '/.git/')) {
        $versioned = isset($_GET['v']);
        header('Content-Type: ' . $types[$ext]);
        header('Cache-Control: public, max-age=' . ($versioned ? 31536000 : 604800));
        $body = (string) file_get_contents($file);
        $text = in_array($ext, ['css', 'js', 'svg', 'json', 'txt', 'xml', 'html'], true);
        if ($text && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
            header('Content-Encoding: gzip');
            header('Vary: Accept-Encoding');
            $body = gzencode($body, 6);
        }
        header('Content-Length: ' . strlen($body));
        echo $body;
        return true;
    }
}

// PHP pages (and the admin): compress the HTML too. Only when a PHP script will really run
// (an existing .php file, a folder with index.php, or the front controller of the admin).
$runsPhp = $path === '/' || (is_file($file) && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'php')
    || (is_dir($file) && is_file(rtrim($file, '/') . '/index.php'))
    || (str_starts_with($path, '/admin/public/') && is_file(__DIR__ . '/admin/public/index.php') && !is_file($file));
if ($runsPhp && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
    ob_start('ob_gzhandler');
}
if ($path === '/sitemap.php' && ($_SERVER['REQUEST_URI'] ?? '') === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}
return false;
