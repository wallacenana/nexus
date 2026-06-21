<?php

namespace Nexus\Core;

class Folders
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(string $scope = 'content'): array
    {
        return Database::all(
            'SELECT id, parent_id, name, slug, scope, description, created_by, created_at, updated_at
             FROM folders
             WHERE scope = :scope
             ORDER BY parent_id IS NOT NULL, parent_id ASC, name ASC, id ASC',
            ['scope' => $scope]
        );
    }

    public static function findById(int $id): ?array
    {
        return Database::one(
            'SELECT id, parent_id, name, slug, scope, description, created_by, created_at, updated_at
             FROM folders
             WHERE id = :id
             LIMIT 1',
            ['id' => $id]
        );
    }

    public static function save(array $data, ?int $id = null): int
    {
        $name = trim((string) ($data['name'] ?? ''));
        $scope = self::scope((string) ($data['scope'] ?? 'content'));
        $description = trim((string) ($data['description'] ?? ''));
        $parentId = isset($data['parent_id']) && (int) $data['parent_id'] > 0 ? (int) $data['parent_id'] : null;
        $slugSource = trim((string) ($data['slug'] ?? ''));
        $slug = self::uniqueSlug(self::slugify($slugSource !== '' ? $slugSource : $name), $id);
        $authorId = isset($data['created_by']) ? (int) $data['created_by'] : null;

        if ($name === '') {
            $name = 'Nova pasta';
        }

        if ($id === null) {
            Database::execute(
                'INSERT INTO folders (parent_id, name, slug, scope, description, created_by, created_at, updated_at)
                 VALUES (:parent_id, :name, :slug, :scope, :description, :created_by, NOW(), NOW())',
                [
                    'parent_id' => $parentId,
                    'name' => $name,
                    'slug' => $slug,
                    'scope' => $scope,
                    'description' => $description,
                    'created_by' => $authorId,
                ]
            );

            return (int) (Database::pdo()?->lastInsertId() ?? 0);
        }

        Database::execute(
            'UPDATE folders
             SET parent_id = :parent_id,
                 name = :name,
                 slug = :slug,
                 scope = :scope,
                 description = :description,
                 updated_at = NOW()
             WHERE id = :id',
            [
                'id' => $id,
                'parent_id' => $parentId,
                'name' => $name,
                'slug' => $slug,
                'scope' => $scope,
                'description' => $description,
            ]
        );

        return $id;
    }

    public static function delete(int $id): bool
    {
        Database::execute('UPDATE pages SET folder_id = NULL WHERE folder_id = :id', ['id' => $id]);
        Database::execute('UPDATE folders SET parent_id = NULL WHERE parent_id = :id', ['id' => $id]);

        return Database::execute('DELETE FROM folders WHERE id = :id', ['id' => $id]);
    }

    /**
     * @return array<int, array{value:string,label:string}>
     */
    public static function options(string $scope = 'content', ?int $excludeId = null): array
    {
        $items = self::all($scope);
        if ($excludeId !== null) {
            $items = self::pruneItems($items, $excludeId);
        }
        $tree = self::tree($items);
        $options = [
            ['value' => '', 'label' => 'Sem pasta'],
        ];

        self::flattenTree($tree, $options, 0);

        return $options;
    }

    /**
     * @param array<int, array<string, mixed>>|null $items
     * @return array<int, array<string, mixed>>
     */
    public static function tree(?array $items = null): array
    {
        $items = $items ?? self::all();
        $byParent = [];

        foreach ($items as $item) {
            $parentKey = (int) ($item['parent_id'] ?? 0);
            $byParent[$parentKey][] = $item;
        }

        return self::buildTree($byParent, 0);
    }

    public static function slugify(string $value): string
    {
        $value = trim(mb_strtolower($value));
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        $value = trim($value, '-');

        return $value !== '' ? $value : 'folder';
    }

    private static function scope(string $scope): string
    {
        $scope = trim(mb_strtolower($scope));

        return $scope !== '' ? $scope : 'content';
    }

    private static function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug !== '' ? $slug : 'folder';
        $candidate = $base;
        $suffix = 2;

        while (true) {
            $sql = 'SELECT id FROM folders WHERE slug = :slug';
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

    /**
     * @param array<int, array<int, array<string, mixed>>> $byParent
     * @return array<int, array<string, mixed>>
     */
    private static function buildTree(array $byParent, int $parentId): array
    {
        $branch = [];

        foreach ($byParent[$parentId] ?? [] as $item) {
            $item['children'] = self::buildTree($byParent, (int) $item['id']);
            $branch[] = $item;
        }

        return $branch;
    }

    /**
     * @param array<int, array<string, mixed>> $tree
     * @param array<int, array{value:string,label:string}> $options
     */
    private static function pruneItems(array $items, int $excludeId): array
    {
        $blocked = [$excludeId => true];
        $changed = true;

        while ($changed) {
            $changed = false;
            foreach ($items as $item) {
                $itemId = (int) ($item['id'] ?? 0);
                $parentId = (int) ($item['parent_id'] ?? 0);
                if (!isset($blocked[$itemId]) && $parentId > 0 && isset($blocked[$parentId])) {
                    $blocked[$itemId] = true;
                    $changed = true;
                }
            }
        }

        return array_values(array_filter($items, static function (array $item) use ($blocked): bool {
            return !isset($blocked[(int) ($item['id'] ?? 0)]);
        }));
    }

    /**
     * @param array<int, array<string, mixed>> $tree
     * @param array<int, array{value:string,label:string}> $options
     */
    private static function flattenTree(array $tree, array &$options, int $depth): void
    {
        foreach ($tree as $item) {
            $label = str_repeat('  - ', $depth) . (string) ($item['name'] ?? 'Pasta');
            $options[] = [
                'value' => (string) $item['id'],
                'label' => $label,
            ];

            if (!empty($item['children'])) {
                self::flattenTree($item['children'], $options, $depth + 1);
            }
        }
    }
}
