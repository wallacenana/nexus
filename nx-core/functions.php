<?php

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $base = dirname(__DIR__);

        return $path === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (!function_exists('setting')) {
    function setting(?string $key = null, mixed $default = null): mixed
    {
        static $settings = null;

        if ($settings === null) {
            $settingsFile = base_path('n-setting.php');
            if (!is_file($settingsFile)) {
                $settingsFile = base_path('nx-setting.php');
            }

            $settings = require $settingsFile;
        }

        if ($key === null) {
            return $settings;
        }

        $value = $settings;

        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('nexus_builder_defaults')) {
    function nexus_builder_defaults(?string $group = null, mixed $default = []): mixed
    {
        $key = 'builder.defaults';

        if ($group !== null && trim($group) !== '') {
            $key .= '.' . trim($group);
        }

        return setting($key, $default);
    }
}

if (!function_exists('nexus_write_settings')) {
    function nexus_write_settings(array $settings, ?string $file = null): bool
    {
        $settingsFile = $file !== null && trim($file) !== ''
            ? base_path(trim($file))
            : base_path('n-setting.php');

        $php = "<?php\n\nreturn " . var_export($settings, true) . ";\n";

        return file_put_contents($settingsFile, $php) !== false;
    }
}

if (!function_exists('nexus_debug_enabled')) {
    function nexus_debug_enabled(): bool
    {
        return (bool) setting('app.debug', false);
    }
}

if (!function_exists('nexus_log_errors_enabled')) {
    function nexus_log_errors_enabled(): bool
    {
        return (bool) setting('app.log_errors', nexus_debug_enabled());
    }
}

if (!function_exists('nexus_error_log_path')) {
    function nexus_error_log_path(): string
    {
        $path = trim((string) setting('app.error_log', 'nx-core/logs/error.log'));

        if ($path === '') {
            $path = 'nx-core/logs/error.log';
        }

        if (preg_match('#^(?:[A-Za-z]:[\\\\/]|/|\\\\)#', $path) === 1) {
            return $path;
        }

        return base_path($path);
    }
}

if (!function_exists('nexus_log')) {
    function nexus_log(string $message, array $context = [], string $level = 'INFO'): void
    {
        $line = '[' . date('c') . '] [' . strtoupper($level) . '] ' . $message;

        if ($context !== []) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        error_log($line);
    }
}

if (!function_exists('is_installed')) {
    function is_installed(): bool
    {
        return (bool) setting('install.completed', false);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return nx_esc_html($value);
    }
}

if (!function_exists('request_path')) {
    function request_path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = site_base_path();

        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

if (!function_exists('redirect_to')) {
    function redirect_to(string $location): never
    {
        header('Location: ' . resolve_site_location($location));
        exit;
    }
}

if (!function_exists('json_response')) {
    function json_response(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

if (!function_exists('render_setup_screen')) {
    function render_setup_screen(string $headline, string $message, array $details = []): never
    {
        http_response_code(503);
        $currentUrl = current_site_url();
        $theme = theme_mode();
?>
        <!doctype html>
        <html lang="pt-BR" data-theme="<?= e($theme) ?>">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= e($headline) ?> - Nexus</title>
            <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
            <link rel="stylesheet" href="<?= e(site_path('/nx-core/assets/css/setup.css')) ?>">
            <style><?= \Nexus\Core\Components\Icons::stylesheet() ?></style>
        </head>

        <body>
            <main class="setup-shell">
                <section class="setup-card">
                    <div class="setup-top">
                        <div>
                            <p class="setup-kicker">Nexus</p>
                            <h1><?= nx_esc_html($headline) ?></h1>
                        </div>
                        <?= theme_toggle_button($currentUrl) ?>
                    </div>
                    <p class="setup-message"><?= nx_esc_html($message) ?></p>
                    <?php if ($details): ?>
                        <pre class="setup-code"><?php foreach ($details as $line) {
                                                    echo nx_esc_html($line) . "\n";
                                                } ?></pre>
                    <?php endif; ?>
                </section>
            </main>
        </body>

        </html>
<?php
        exit;
    }
}

if (!function_exists('asset_path')) {
    function asset_path(string $path): string
    {
        return base_path($path);
    }
}

if (!function_exists('current_site_url')) {
    function current_site_url(): string
    {
        if (PHP_SAPI === 'cli' || empty($_SERVER['HTTP_HOST'])) {
            return 'http://localhost' . site_base_path();
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];

        return $scheme . '://' . $host . site_base_path();
    }
}

if (!function_exists('site_base_path')) {
    function site_base_path(): string
    {
        $documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        if ($documentRoot !== '' && defined('NEXUS_ROOT')) {
            $rootPath = str_replace('\\', '/', realpath(NEXUS_ROOT) ?: NEXUS_ROOT);
            $docRootPath = str_replace('\\', '/', realpath($documentRoot) ?: $documentRoot);

            if ($docRootPath !== '' && str_starts_with($rootPath, $docRootPath)) {
                $relative = substr($rootPath, strlen($docRootPath));
                $relative = '/' . trim($relative, '/');

                return $relative === '/' ? '' : $relative;
            }
        }

        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        if ($script === '' || !str_starts_with($script, '/')) {
            return '';
        }

        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');

        return $base === '/' ? '' : $base;
    }
}

if (!function_exists('site_path')) {
    function site_path(string $path = ''): string
    {
        $base = site_base_path();
        $path = $path === '' ? '/' : '/' . ltrim($path, '/');

        if ($base === '') {
            return $path;
        }

        return rtrim($base, '/') . $path;
    }
}

if (!function_exists('resolve_site_location')) {
    function resolve_site_location(string $location): string
    {
        if ($location === '' || preg_match('#^[a-z][a-z0-9+\-.]*://#i', $location) === 1 || str_starts_with($location, '//')) {
            return $location;
        }

        $parts = parse_url($location);
        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        $base = site_base_path();
        if ($base !== '' && (str_starts_with($path, $base . '/') || $path === $base)) {
            return $path . $query . $fragment;
        }

        return site_path($path) . $query . $fragment;
    }
}

if (!function_exists('site_cookie_path')) {
    function site_cookie_path(): string
    {
        $base = site_base_path();

        return $base === '' ? '/' : $base;
    }
}

if (!function_exists('theme_mode')) {
    function theme_mode(): string
    {
        $default = (string) setting('ui.default_theme', 'light');
        $cookie = $_COOKIE['nexus_theme'] ?? '';

        if (in_array($cookie, ['dark', 'light'], true)) {
            return $cookie;
        }

        return in_array($default, ['dark', 'light'], true) ? $default : 'dark';
    }
}

if (!function_exists('theme_is_dark')) {
    function theme_is_dark(): bool
    {
        return theme_mode() === 'dark';
    }
}

if (!function_exists('theme_toggle_mode')) {
    function theme_toggle_mode(): string
    {
        return theme_is_dark() ? 'light' : 'dark';
    }
}

if (!function_exists('theme_toggle_button')) {
    function theme_toggle_button(string $redirect, string $class = ''): string
    {
        $mode = theme_toggle_mode();
        $title = theme_is_dark() ? nx__('Mudar para tema claro', 'ui') : nx__('Mudar para tema escuro', 'ui');
        $icon = theme_is_dark()
            ? \Nexus\Core\Components\Icons::markup('sun')
            : \Nexus\Core\Components\Icons::markup('moon');
        $classes = trim('theme-toggle ' . $class);

        return '<a class="' . nx_esc_attr($classes) . '" href="' . nx_esc_url(site_path('/theme?mode=' . $mode . '&redirect=' . rawurlencode($redirect))) . '" aria-label="' . nx_esc_attr($title) . '" title="' . nx_esc_attr($title) . '">' . $icon . '</a>';
    }
}

if (!function_exists('nexus_register_region')) {
    function nexus_register_region(string $region, callable $callback, int $priority = 10): void
    {
        \Nexus\Core\Plugins::registerRegion($region, $callback, $priority);
    }
}

if (!function_exists('nexus_render_region')) {
    function nexus_render_region(string $region, array $context = []): string
    {
        return \Nexus\Core\Plugins::renderRegion($region, $context);
    }
}

if (!function_exists('nexus_registered_regions')) {
    function nexus_registered_regions(): array
    {
        return \Nexus\Core\Plugins::regions();
    }
}

if (!function_exists('nexus_region_catalog')) {
    function nexus_region_catalog(): array
    {
        return \Nexus\Core\Plugins::regionCatalog();
    }
}

if (!function_exists('nexus_screen_layout')) {
    function nexus_screen_defaults(string $screen): array
    {
        static $cache = [];

        if (array_key_exists($screen, $cache)) {
            return $cache[$screen];
        }

        $screenFile = base_path('nx-admin/screens/' . $screen . '.php');
        if (!is_file($screenFile)) {
            $cache[$screen] = [];

            return $cache[$screen];
        }

        $loaded = require $screenFile;
        $cache[$screen] = is_array($loaded) ? $loaded : [];

        return $cache[$screen];
    }

    function nexus_screen_layout(string $screen, array $default = []): array
    {
        $layout = nexus_screen_defaults($screen);

        if ($layout === []) {
            $layout = $default;
        } elseif ($default !== []) {
            $layout = array_replace($layout, $default);
        }

        $configured = setting('screens.' . $screen);
        if (!is_array($configured) || $configured === []) {
            return $layout;
        }

        foreach ($configured as $region => $components) {
            if ($components === null) {
                unset($layout[$region]);
                continue;
            }

            if (is_array($components)) {
                $layout[$region] = $components;
                continue;
            }

            $layout[$region] = $components;
        }

        return $layout;
    }
}

if (!function_exists('render_screen')) {
    function render_screen(string $screen, array $default = []): array
    {
        return nexus_screen_layout($screen, $default);
    }
}

if (!function_exists('nexus_screen_header')) {
    function nexus_screen_header(?string $title = null, ?string $subtitle = null, ?string $buttonText = null, ?string $buttonAction = null): string
    {
        if ($title === null || trim($title) === '') {
            return '';
        }

        ob_start();
        ?>
        <header class="page-screen-top">
            <div class="page-copy">
                <h1 class="page-title"><?= nx_esc_html($title) ?></h1>
                <?php if ($subtitle !== null && trim($subtitle) !== ''): ?>
                    <p class="page-text"><?= nx_esc_html($subtitle) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($buttonText !== null && trim($buttonText) !== '' && $buttonAction !== null && trim($buttonAction) !== ''): ?>
                <a class="hero-cta" href="<?= nx_esc_url($buttonAction) ?>">
                    <span><?= nx_esc_html($buttonText) ?></span>
                    <?= \Nexus\Core\Components\Icons::markup('plus') ?>
                </a>
            <?php endif; ?>
        </header>
        <?php
        return (string) ob_get_clean();
    }
}
