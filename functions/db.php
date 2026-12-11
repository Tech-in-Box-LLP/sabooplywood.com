<?php
/**
 * Website ⇄ admin connection.
 * Both read the same MySQL database; the credentials live in ONE place: admin/config/database.php.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = require __DIR__ . '/../admin/config/database.php';
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $c['host'], $c['port'], $c['database'], $c['charset']);
        $pdo = new PDO($dsn, $c['username'], $c['password'], $c['options']);
    }
    return $pdo;
}

function dbAll(string $sql, array $params = []): array
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/** Admin images are stored either as a full web address or as a path inside the media library. */
function mediaUrl(?string $value): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return 'assets/images/placeholder.svg';
    }
    if (preg_match('#^https?://#i', $value) || str_starts_with($value, 'assets/')) {
        return $value;
    }
    return 'admin/public/uploads/' . str_replace('%2F', '/', rawurlencode(ltrim($value, '/')));
}
