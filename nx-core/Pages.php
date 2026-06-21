<?php

namespace Nexus\Core;

use Nexus\Core\Components\Builder;
use PDO;

class Pages
{
    /**
     * @return array{
     *   items: array<int, array<string, mixed>>,
     *   total: int,
     *   page: int,
     *   per_page: int,
     *   total_pages: int,
     *   search: string,
     *   search_active: bool
     * }
     */
    public static function paginate(string $search = '', int $page = 1, int $perPage = 10, ?string $folderFilter = null): array
    {
        $page = max(1, $page);
        $perPage = max(1, min($perPage, 100));
        $search = trim($search);
        $searchActive = mb_strlen($search) >= 3;
        $params = [];
        $whereParts = [];

        if ($folderFilter === 'root') {
            $whereParts[] = 'pages.folder_id IS NULL';
        } elseif ($folderFilter !== null && ctype_digit($folderFilter) && (int) $folderFilter > 0) {
            $whereParts[] = 'pages.folder_id = :folder_id';
            $params['folder_id'] = (int) $folderFilter;
        }

        if ($searchActive) {
            $whereParts[] = '(
                LOWER(pages.title) LIKE :search
                OR LOWER(pages.slug) LIKE :search
                OR LOWER(COALESCE(folders.name, \'\')) LIKE :search
                OR LOWER(COALESCE(folders.slug, \'\')) LIKE :search
            )';
            $params['search'] = '%' . mb_strtolower($search) . '%';
        }

        $where = $whereParts !== [] ? 'WHERE ' . implode(' AND ', $whereParts) : '';

        $countRow = Database::one(
            'SELECT COUNT(*) AS total
             FROM pages
             LEFT JOIN folders ON folders.id = pages.folder_id
             ' . $where,
            $params
        );

        $total = (int) ($countRow['total'] ?? 0);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $items = Database::all(
            'SELECT pages.id, pages.folder_id, pages.parent_id, pages.title, pages.slug, pages.body, pages.excerpt, pages.featured_image, pages.seo_title, pages.seo_description, pages.discussion_status, pages.content_mode, pages.page_layout, pages.status, pages.created_by, pages.created_at, pages.updated_at,
                    folders.name AS folder_name, folders.slug AS folder_slug,
                    users.name AS author_name
             FROM pages
             LEFT JOIN folders ON folders.id = pages.folder_id
             LEFT JOIN users ON users.id = pages.created_by
             ' . $where . '
             ORDER BY pages.updated_at DESC, pages.id DESC
             LIMIT ' . $perPage . ' OFFSET ' . $offset,
            $params
        );

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
            'search' => $search,
            'search_active' => $searchActive,
        ];
    }

    public static function all(): array
    {
        return Database::all(
            'SELECT pages.id, pages.folder_id, pages.parent_id, pages.title, pages.slug, pages.body, pages.excerpt, pages.featured_image, pages.seo_title, pages.seo_description, pages.discussion_status, pages.content_mode, pages.page_layout, pages.status, pages.created_by, pages.created_at, pages.updated_at,
                    folders.name AS folder_name, folders.slug AS folder_slug,
                    users.name AS author_name
             FROM pages
             LEFT JOIN folders ON folders.id = pages.folder_id
             LEFT JOIN users ON users.id = pages.created_by
             ORDER BY pages.updated_at DESC, pages.id DESC'
        );
    }

    public static function count(): int
    {
        $row = Database::one('SELECT COUNT(*) AS total FROM pages');

        return (int) ($row['total'] ?? 0);
    }

    public static function findById(int $id): ?array
    {
        return Database::one(
            'SELECT pages.id, pages.folder_id, pages.parent_id, pages.title, pages.slug, pages.body, pages.excerpt, pages.featured_image, pages.seo_title, pages.seo_description, pages.discussion_status, pages.content_mode, pages.page_layout, pages.status, pages.created_by, pages.created_at, pages.updated_at,
                    folders.name AS folder_name, folders.slug AS folder_slug,
                    users.name AS author_name
             FROM pages
             LEFT JOIN folders ON folders.id = pages.folder_id
             LEFT JOIN users ON users.id = pages.created_by
             WHERE pages.id = :id
             LIMIT 1',
            ['id' => $id]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one(
            'SELECT pages.id, pages.folder_id, pages.parent_id, pages.title, pages.slug, pages.body, pages.excerpt, pages.featured_image, pages.seo_title, pages.seo_description, pages.discussion_status, pages.content_mode, pages.page_layout, pages.status, pages.created_by, pages.created_at, pages.updated_at,
                    folders.name AS folder_name, folders.slug AS folder_slug,
                    users.name AS author_name
             FROM pages
             LEFT JOIN folders ON folders.id = pages.folder_id
             LEFT JOIN users ON users.id = pages.created_by
             WHERE pages.slug = :slug
             LIMIT 1',
            ['slug' => $slug]
        );
    }

    public static function save(array $data, ?int $id = null): int
    {
        $title = trim((string) ($data['title'] ?? ''));
        $slugSource = trim((string) ($data['slug'] ?? ''));
        $slug = self::uniqueSlug(self::slugify($slugSource !== '' ? $slugSource : $title), $id);
        $body = (string) ($data['body'] ?? '');
        $excerpt = trim((string) ($data['excerpt'] ?? ''));
        $featuredImage = trim((string) ($data['featured_image'] ?? ''));
        $seoTitle = trim((string) ($data['seo_title'] ?? ''));
        $seoDescription = trim((string) ($data['seo_description'] ?? ''));
        $discussionStatus = in_array(($data['discussion_status'] ?? 'closed'), ['open', 'closed'], true) ? (string) $data['discussion_status'] : 'closed';
        $contentMode = in_array(($data['content_mode'] ?? 'text'), ['text', 'builder'], true) ? $data['content_mode'] : 'text';
        $pageLayout = in_array(($data['page_layout'] ?? 'full'), ['full', 'sidebar_left'], true) ? $data['page_layout'] : 'full';
        $status = in_array(($data['status'] ?? 'draft'), ['draft', 'published'], true) ? $data['status'] : 'draft';
        $folderId = isset($data['folder_id']) && (int) $data['folder_id'] > 0 ? (int) $data['folder_id'] : null;
        $parentId = isset($data['parent_id']) && (int) $data['parent_id'] > 0 ? (int) $data['parent_id'] : null;
        $authorId = isset($data['created_by']) ? (int) $data['created_by'] : null;

        if ($title === '') {
            $title = 'Untitled';
        }

        if ($contentMode === 'builder') {
            $body = Builder::encodeDocument($body, $title, [
                'layout' => $pageLayout,
            ]);
        }

        if ($id === null) {
            Database::execute(
                'INSERT INTO pages (folder_id, parent_id, title, slug, body, excerpt, featured_image, seo_title, seo_description, discussion_status, content_mode, page_layout, status, created_by, created_at, updated_at)
                 VALUES (:folder_id, :parent_id, :title, :slug, :body, :excerpt, :featured_image, :seo_title, :seo_description, :discussion_status, :content_mode, :page_layout, :status, :created_by, NOW(), NOW())',
                [
                    'folder_id' => $folderId,
                    'parent_id' => $parentId,
                    'title' => $title,
                    'slug' => $slug,
                    'body' => $body,
                    'excerpt' => $excerpt !== '' ? $excerpt : null,
                    'featured_image' => $featuredImage !== '' ? $featuredImage : null,
                    'seo_title' => $seoTitle !== '' ? $seoTitle : null,
                    'seo_description' => $seoDescription !== '' ? $seoDescription : null,
                    'discussion_status' => $discussionStatus,
                    'content_mode' => $contentMode,
                    'page_layout' => $pageLayout,
                    'status' => $status,
                    'created_by' => $authorId,
                ]
            );

            return (int) (Database::pdo()?->lastInsertId() ?? 0);
        }

        Database::execute(
            'UPDATE pages
             SET folder_id = :folder_id,
                 parent_id = :parent_id,
                 title = :title,
                 slug = :slug,
                 body = :body,
                 excerpt = :excerpt,
                 featured_image = :featured_image,
                 seo_title = :seo_title,
                 seo_description = :seo_description,
                 discussion_status = :discussion_status,
                 content_mode = :content_mode,
                 page_layout = :page_layout,
                 status = :status,
                 updated_at = NOW()
             WHERE id = :id',
            [
                'id' => $id,
                'folder_id' => $folderId,
                'parent_id' => $parentId,
                'title' => $title,
                'slug' => $slug,
                'body' => $body,
                'excerpt' => $excerpt !== '' ? $excerpt : null,
                'featured_image' => $featuredImage !== '' ? $featuredImage : null,
                'seo_title' => $seoTitle !== '' ? $seoTitle : null,
                'seo_description' => $seoDescription !== '' ? $seoDescription : null,
                'discussion_status' => $discussionStatus,
                'content_mode' => $contentMode,
                'page_layout' => $pageLayout,
                'status' => $status,
            ]
        );

        return $id;
    }

    public static function delete(int $id): bool
    {
        return Database::execute('DELETE FROM pages WHERE id = :id', ['id' => $id]);
    }

    public static function slugify(string $value): string
    {
        $value = trim(mb_strtolower($value));
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        $value = trim($value, '-');

        return $value !== '' ? $value : 'page';
    }

    private static function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug !== '' ? $slug : 'page';
        $candidate = $base;
        $suffix = 2;

        while (true) {
            $sql = 'SELECT id FROM pages WHERE slug = :slug';
            $params = ['slug' => $candidate];

            if ($ignoreId !== null) {
                $sql .= ' AND id <> :id';
                $params['id'] = $ignoreId;
            }

            $exists = Database::one($sql . ' LIMIT 1', $params);
            if ($exists === null) {
                return $candidate;
            }

            $candidate = $base . '-' . $suffix;
            $suffix++;
        }
    }
}
