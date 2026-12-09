<?php
/**
 * Blog articles written in the admin. Only published articles (and scheduled ones whose
 * time has come) are ever returned.
 */
const BLOG_VISIBLE = "((p.status = 'published' AND (p.published_at IS NULL OR p.published_at <= :now1))
    OR (p.status = 'scheduled' AND p.scheduled_at <= :now2))";

function blogNow(): array
{
    // The admin stores dates in its own timezone (UTC unless changed), so compare in the same one.
    static $zone = null;
    $zone ??= new DateTimeZone((require __DIR__ . '/../admin/config/app.php')['timezone'] ?? 'UTC');
    $now = (new DateTime('now', $zone))->format('Y-m-d H:i:s');
    return [':now1' => $now, ':now2' => $now];
}

function blogShape(array $row): array
{
    $words = str_word_count(strip_tags((string) $row['content']));
    $date = $row['published_at'] ?: ($row['scheduled_at'] ?: $row['created_at']);
    return [
        'id' => (int) $row['id'],
        'slug' => $row['slug'],
        'title' => $row['title'],
        'excerpt' => trim((string) $row['excerpt']) ?: mb_strimwidth(trim(html_entity_decode(strip_tags((string) $row['content']))), 0, 160, '…'),
        'content' => (string) $row['content'],
        'image' => mediaUrl($row['media_path'] ?: $row['featured_image_url']),
        'image_alt' => $row['media_alt'] ?: $row['title'],
        'topic' => (string) ($row['topic'] ?? ''),
        'author' => (string) ($row['author_name'] ?? ''),
        'date' => date('j M Y', strtotime((string) $date)),
        'reading' => max(1, (int) ceil($words / 200)) . ' min read',
    ];
}

function blogSelect(string $where): string
{
    return "SELECT p.*, COALESCE(m.webp_path, m.path) AS media_path, m.alt_text AS media_alt, u.name AS author_name,
            (SELECT c.name FROM post_category pc JOIN categories c ON c.id = pc.category_id
             WHERE pc.post_id = p.id ORDER BY c.name LIMIT 1) AS topic
        FROM posts p
        LEFT JOIN media m ON m.id = p.featured_image_id
        LEFT JOIN users u ON u.id = p.author_id
        WHERE " . BLOG_VISIBLE . $where . "
        ORDER BY COALESCE(p.published_at, p.scheduled_at, p.created_at) DESC, p.id DESC";
}

/** @return array{posts: array, total: int, page: int, pages: int} */
function blogPosts(string $search = '', string $topic = '', int $page = 1, int $perPage = 9): array
{
    $where = '';
    $params = blogNow();
    if ($search !== '') {
        $where .= ' AND (p.title LIKE :q1 OR p.excerpt LIKE :q2 OR p.content LIKE :q3)';
        $like = '%' . addcslashes($search, '%_\\') . '%';
        $params += [':q1' => $like, ':q2' => $like, ':q3' => $like];
    }
    if ($topic !== '') {
        $where .= ' AND EXISTS (SELECT 1 FROM post_category x JOIN categories t ON t.id = x.category_id WHERE x.post_id = p.id AND t.slug = :topic)';
        $params[':topic'] = $topic;
    }
    $count = db()->prepare('SELECT COUNT(*) FROM posts p WHERE ' . BLOG_VISIBLE . $where);
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $rows = dbAll(blogSelect($where) . sprintf(' LIMIT %d OFFSET %d', $perPage, ($page - 1) * $perPage), $params);

    return ['posts' => array_map('blogShape', $rows), 'total' => $total, 'page' => $page, 'pages' => $pages];
}

function latestPosts(int $limit = 3): array
{
    return blogPosts('', '', 1, $limit)['posts'];
}

/** Topics that currently have at least one visible article: slug => name. */
function blogTopics(): array
{
    $rows = dbAll(
        'SELECT DISTINCT c.slug, c.name FROM categories c
         JOIN post_category pc ON pc.category_id = c.id JOIN posts p ON p.id = pc.post_id
         WHERE ' . BLOG_VISIBLE . ' ORDER BY c.name',
        blogNow()
    );
    return array_column($rows, 'name', 'slug');
}

/** One article with its tags, FAQs and search-engine fields, or null. */
function blogPost(string $slug): ?array
{
    $rows = dbAll(blogSelect(' AND p.slug = :slug') . ' LIMIT 1', blogNow() + [':slug' => $slug]);
    if (!$rows) {
        return null;
    }
    $post = blogShape($rows[0]);
    $id = [':id' => $post['id']];
    $post['tags'] = array_column(dbAll('SELECT t.name FROM tags t JOIN post_tag pt ON pt.tag_id = t.id WHERE pt.post_id = :id ORDER BY t.name', $id), 'name');
    $post['faqs'] = dbAll("SELECT question, answer FROM faq_blocks WHERE content_type = 'post' AND content_id = :id ORDER BY sort_order, id", $id);
    $seo = dbAll("SELECT seo_title, meta_description FROM seo_meta WHERE content_type = 'post' AND content_id = :id LIMIT 1", $id)[0] ?? [];
    // Titles containing SEO placeholders such as %title% are not meant to be shown as they are.
    $post['seo_title'] = str_contains((string) ($seo['seo_title'] ?? ''), '%') ? '' : (string) ($seo['seo_title'] ?? '');
    $post['meta_description'] = (string) ($seo['meta_description'] ?? '');

    // Editor content is cleaned again before it is printed on the public site.
    require_once __DIR__ . '/../admin/app/Core/Sanitizer.php';
    $post['content'] = \App\Core\Sanitizer::clean($post['content']);
    return $post;
}
