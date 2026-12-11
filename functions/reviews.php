<?php
/*
 * Customer reviews for the home page. Only real reviews belong here: edit database/reviews.json.
 * The section stays hidden while that list is empty.
 */
function loadReviews(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $file = __DIR__ . '/../database/reviews.json';
    $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    $data = is_array($data) ? $data : [];
    $url = static fn ($v): string => (is_string($v) && preg_match('#^https://#i', trim($v))) ? trim($v) : '';

    $list = [];
    foreach (($data['reviews'] ?? []) as $r) {
        if (!is_array($r) || !empty($r['hidden'])) {
            continue;
        }
        $name = trim((string) ($r['name'] ?? ''));
        $text = trim((string) ($r['text'] ?? ''));
        $rating = (int) ($r['rating'] ?? 0);
        if ($name === '' || $text === '' || $rating < 1 || $rating > 5) {
            continue;
        }
        $date = (isset($r['date']) && is_string($r['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $r['date'])) ? $r['date'] : null;
        $list[] = [
            'name' => mb_substr($name, 0, 60),
            'text' => mb_substr($text, 0, 1200),
            'rating' => $rating,
            'date' => $date,
            'source' => strtolower(trim((string) ($r['source'] ?? 'google'))),
        ];
    }
    usort($list, static fn ($a, $b) => strcmp((string) $b['date'], (string) $a['date']));

    // The summary can be set to the real total shown on the business profile; otherwise it is worked out from the list.
    $sum = is_array($data['summary'] ?? null) ? $data['summary'] : [];
    $count = (is_numeric($sum['count'] ?? null) && (int) $sum['count'] >= count($list)) ? (int) $sum['count'] : count($list);
    $rating = is_numeric($sum['rating'] ?? null) && $sum['rating'] >= 1 && $sum['rating'] <= 5
        ? (float) $sum['rating']
        : ($list ? array_sum(array_column($list, 'rating')) / count($list) : 0.0);
    $source = trim((string) ($sum['source'] ?? 'Google'));

    return $cache = [
        'reviews' => $list,
        'rating' => round($rating, 1),
        'count' => $count,
        'source' => $source,
        'profile_url' => $url($data['profile_url'] ?? ''),
        'write_url' => $url($data['write_url'] ?? ''),
    ];
}

/** "2 weeks ago" style label, like the one on Google reviews. */
function reviewAge(?string $date): string
{
    if (!$date) {
        return '';
    }
    $days = (int) floor((time() - (strtotime($date . ' 12:00:00') ?: time())) / 86400);
    if ($days < 1) {
        return 'Today';
    }
    if ($days < 7) {
        return $days === 1 ? 'A day ago' : $days . ' days ago';
    }
    if ($days < 30) {
        $w = (int) floor($days / 7);
        return $w === 1 ? 'A week ago' : $w . ' weeks ago';
    }
    if ($days < 365) {
        $m = (int) floor($days / 30);
        return $m === 1 ? 'A month ago' : $m . ' months ago';
    }
    $y = (int) floor($days / 365);
    return $y === 1 ? 'A year ago' : $y . ' years ago';
}

/** Five star shapes; the first $filled are coloured. */
function reviewStars(float $filled, string $class = 'rv-stars'): string
{
    $path = 'M12 2.5l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6L2.5 9.5l6.6-.9z';
    $out = '<span class="' . e($class) . '" role="img" aria-label="Rated ' . e(rtrim(rtrim(number_format($filled, 1), '0'), '.')) . ' out of 5">';
    for ($i = 1; $i <= 5; $i++) {
        $on = $filled >= $i - 0.25;
        $out .= '<svg viewBox="0 0 24 24" aria-hidden="true"' . ($on ? '' : ' class="is-off"') . '><path d="' . $path . '"/></svg>';
    }
    return $out . '</span>';
}

/** Round avatar colour, steady for the same name. */
function reviewHue(string $name): int
{
    return crc32(mb_strtolower($name)) % 360;
}
