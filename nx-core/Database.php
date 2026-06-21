<?php

namespace Nexus\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;
    private static ?string $error = null;

    public static function boot(): void
    {
        if (!is_installed()) {
            self::$error = null;
            return;
        }

        try {
            self::pdo();
            self::migrate();
            self::ensureFolderSchema();
            self::ensurePageSchema();
            self::ensureSystemSchema();
            self::seedAdmin();
            self::seedStarterContent();
        } catch (PDOException $exception) {
            self::$pdo = null;
            self::$error = $exception->getMessage();
        }
    }

    public static function pdo(): ?PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $db = setting('database');

        $dsnBase = sprintf(
            'mysql:host=%s;port=%s;charset=%s',
            $db['host'],
            $db['port'],
            $db['charset']
        );

        if (($db['driver'] ?? 'mysql') !== 'mysql') {
            self::$error = 'Unsupported database driver: ' . ($db['driver'] ?? 'unknown');
            return null;
        }

        try {
            $bootstrap = new PDO($dsnBase, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $bootstrap->exec(sprintf(
                'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s',
                $db['name'],
                $db['charset'],
                $db['collation']
            ));

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $db['host'],
                $db['port'],
                $db['name'],
                $db['charset']
            );

            self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $exception) {
            self::$error = $exception->getMessage();
            return null;
        }

        return self::$pdo;
    }

    private static function migrate(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        $schema = base_path('core/schema.sql');
        if (is_file($schema)) {
            self::$pdo->exec(file_get_contents($schema));
        }
    }

    private static function ensurePageSchema(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        $columns = [];
        $stmt = self::$pdo->query('SHOW COLUMNS FROM pages');
        if ($stmt !== false) {
            foreach ($stmt->fetchAll() as $row) {
                if (isset($row['Field'])) {
                    $columns[(string) $row['Field']] = true;
                }
            }
        }

        if (!isset($columns['folder_id'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN folder_id INT UNSIGNED NULL AFTER id");
            self::$pdo->exec("CREATE INDEX idx_pages_folder ON pages (folder_id)");
        }

        if (!isset($columns['excerpt'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN excerpt LONGTEXT NULL AFTER body");
        }

        if (!isset($columns['featured_image'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN featured_image LONGTEXT NULL AFTER excerpt");
        }

        if (!isset($columns['seo_title'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN seo_title VARCHAR(190) NULL AFTER featured_image");
        }

        if (!isset($columns['seo_description'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN seo_description LONGTEXT NULL AFTER seo_title");
        }

        if (!isset($columns['discussion_status'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN discussion_status VARCHAR(20) NOT NULL DEFAULT 'closed' AFTER seo_description");
        }

        if (!isset($columns['parent_id'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN parent_id INT UNSIGNED NULL AFTER folder_id");
            self::$pdo->exec("CREATE INDEX idx_pages_parent ON pages (parent_id)");
        }

        if (!isset($columns['content_mode'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN content_mode VARCHAR(20) NOT NULL DEFAULT 'text' AFTER body");
        }

        if (!isset($columns['page_layout'])) {
            self::$pdo->exec("ALTER TABLE pages ADD COLUMN page_layout VARCHAR(20) NOT NULL DEFAULT 'full' AFTER content_mode");
        }
    }

    private static function ensureFolderSchema(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        self::$pdo->exec(
            'CREATE TABLE IF NOT EXISTS folders (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                parent_id INT UNSIGNED NULL,
                name VARCHAR(190) NOT NULL,
                slug VARCHAR(190) NOT NULL UNIQUE,
                scope VARCHAR(30) NOT NULL DEFAULT \'content\',
                description LONGTEXT NULL,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                INDEX idx_folders_scope (scope),
                INDEX idx_folders_parent (parent_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private static function ensureSystemSchema(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        self::$pdo->exec(
            'CREATE TABLE IF NOT EXISTS system_flags (
                flag_key VARCHAR(120) NOT NULL,
                flag_value LONGTEXT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (flag_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private static function seedAdmin(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        $count = (int) self::$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $admin = setting('auth.default_admin', []);

        $stmt = self::$pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role, status, created_at, updated_at)
             VALUES (:name, :email, :password_hash, :role, :status, NOW(), NOW())'
        );

        $stmt->execute([
            'name' => $admin['name'] ?? 'Admin',
            'email' => $admin['email'] ?? 'admin@nexus.local',
            'password_hash' => password_hash($admin['password'] ?? 'admin123', setting('crypto.password_algo', PASSWORD_DEFAULT)),
            'role' => setting('permissions.default_role', 'admin'),
            'status' => 'active',
        ]);
    }

    private static function seedStarterContent(): void
    {
        if (!self::$pdo instanceof PDO) {
            return;
        }

        $count = (int) self::$pdo->query('SELECT COUNT(*) FROM pages')->fetchColumn();
        $flag = self::one('SELECT flag_value FROM system_flags WHERE flag_key = :flag_key LIMIT 1', [
            'flag_key' => 'starter_content_seeded',
        ]);

        if ($count > 0) {
            if ($flag === null) {
                self::execute(
                    'REPLACE INTO system_flags (flag_key, flag_value, created_at, updated_at)
                     VALUES (:flag_key, :flag_value, NOW(), NOW())',
                    [
                        'flag_key' => 'starter_content_seeded',
                        'flag_value' => '1',
                    ]
                );
            }

            return;
        }

        if ($flag !== null) {
            return;
        }

        $adminId = (int) self::$pdo->query('SELECT id FROM users ORDER BY id ASC LIMIT 1')->fetchColumn();

        $stmt = self::$pdo->prepare(
            'INSERT INTO pages (folder_id, title, slug, body, content_mode, page_layout, status, created_by, created_at, updated_at)
             VALUES (:folder_id, :title, :slug, :body, :content_mode, :page_layout, :status, :created_by, NOW(), NOW())'
        );

        $starterDocument = [
            'version' => 1,
            'type' => 'page',
            'settings' => [
                'layout' => 'full',
                'amp' => true,
            ],
            'blocks' => [
                [
                    'type' => 'heading',
                    'level' => 1,
                    'text' => 'Bem-vindo ao Nexus',
                ],
                [
                    'type' => 'text',
                    'content' => 'Comece a montar sua pagina com blocos JSON e deixe o render publico AMP-friendly.',
                ],
            ],
        ];

        $stmt->execute([
            'folder_id' => null,
            'title' => 'Home',
            'slug' => 'home',
            'body' => json_encode($starterDocument, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            'content_mode' => 'builder',
            'page_layout' => 'full',
            'status' => 'published',
            'created_by' => $adminId > 0 ? $adminId : null,
        ]);

        self::execute(
            'REPLACE INTO system_flags (flag_key, flag_value, created_at, updated_at)
             VALUES (:flag_key, :flag_value, NOW(), NOW())',
            [
                'flag_key' => 'starter_content_seeded',
                'flag_value' => '1',
            ]
        );
    }

    public static function one(string $sql, array $params = []): ?array
    {
        if (!self::$pdo instanceof PDO) {
            return null;
        }

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function all(string $sql, array $params = []): array
    {
        if (!self::$pdo instanceof PDO) {
            return [];
        }

        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function execute(string $sql, array $params = []): bool
    {
        if (!self::$pdo instanceof PDO) {
            return false;
        }

        $stmt = self::pdo()->prepare($sql);

        return $stmt->execute($params);
    }

    public static function isReady(): bool
    {
        return self::$pdo instanceof PDO;
    }

    public static function error(): ?string
    {
        return self::$error;
    }
}
