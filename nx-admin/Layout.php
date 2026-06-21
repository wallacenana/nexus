<?php

namespace Nexus\Admin\Componentes;

use Nexus\Admin\Componentes\Sidebar;
use Nexus\Core\Components\Feedback;

class Layout
{
    /**
     * @param array<string, mixed> $config
     */
    public static function render(array $config, callable $pageRenderer): void
    {
        $theme = theme_mode();
        $siteName = (string) ($config['site_name'] ?? setting('app.name', 'Nexus'));
        $hostName = (string) ($config['host_name'] ?? (parse_url(setting('app.url', current_site_url()), PHP_URL_HOST) ?: 'site local'));
        $displayName = (string) ($config['display_name'] ?? 'admin');
        $displayInitial = strtoupper(substr($displayName, 0, 1));
        $pageLabel = (string) ($config['page_label'] ?? nx__('Visao geral'));
        $pageTitle = (string) ($config['page_title'] ?? $siteName);
        $showSidebar = (bool) ($config['show_sidebar'] ?? true);
        $activeNav = (string) ($config['active_nav'] ?? 'overview');
        $pageCount = (int) ($config['page_count'] ?? 0);
        $apiVersion = (string) ($config['api_version'] ?? 'v1');
        $apiName = trim((string) ($config['api_name'] ?? 'nx-json'), '/');
        $apiBaseUrl = (string) ($config['api_base_url'] ?? (rtrim(current_site_url(), '/') . '/' . $apiVersion . '/' . $apiName));
        $topActionsLeft = (string) ($config['top_actions_left'] ?? '');
        $topActionsBeforeTheme = (string) ($config['top_actions_before_theme_toggle'] ?? '');
        $topActionsCenter = (string) ($config['top_actions_center'] ?? '');
        $topActions = (string) ($config['top_actions'] ?? '');
        $contentClass = trim((string) ($config['content_class'] ?? 'content'));
        $bodyClass = trim((string) ($config['body_class'] ?? ''));
        $searchPlaceholder = (string) ($config['search_placeholder'] ?? nx__('Pesquisar opcoes...'));
        $showSearch = (bool) ($config['show_search'] ?? $showSidebar);
        $showSidebarToggle = (bool) ($config['show_sidebar_toggle'] ?? $showSidebar);
        $themeToggleRedirect = (string) ($config['theme_toggle_redirect'] ?? site_path('/dash'));
        $headHtml = (string) ($config['head'] ?? '');
        $bodyBefore = (string) ($config['body_before'] ?? '');
        $bodyAfter = (string) ($config['body_after'] ?? '');
        $scriptHtml = (string) ($config['scripts'] ?? '');
        $sidebarHeader = (string) ($config['sidebar_header'] ?? '');
        $sidebarAfterMenu = (string) ($config['sidebar_after_menu'] ?? '');
        $sidebarFooter = (string) ($config['sidebar_footer'] ?? '');
        $showUserPill = (bool) ($config['show_user_pill'] ?? true);
        $showThemeToggle = (bool) ($config['show_theme_toggle'] ?? true);

        $context = [
            'theme' => $theme,
            'site_name' => $siteName,
            'host_name' => $hostName,
            'display_name' => $displayName,
            'display_initial' => $displayInitial,
            'page_title' => $pageTitle,
            'page_label' => $pageLabel,
            'page_count' => $pageCount,
            'api_version' => $apiVersion,
            'api_name' => $apiName,
            'api_base_url' => $apiBaseUrl,
            'active_nav' => $activeNav,
            'screen_class' => 'Nexus\\Admin\\Pages',
        ];

        ob_start();
        $renderedPage = $pageRenderer($context);
        $pageHtml = (string) ob_get_clean();

        if (is_string($renderedPage)) {
            $pageHtml .= $renderedPage;
        } elseif ($renderedPage !== null) {
            $pageHtml .= (string) $renderedPage;
        }

        $layoutClass = $showSidebar ? 'app' : 'app shell-no-sidebar';

        ?>
        <!doctype html>
        <html lang="pt-BR" data-theme="<?= e($theme) ?>">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= e($pageTitle) ?></title>
            <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
            <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/admin-shell.css')) ?>">
            <link rel="stylesheet" href="<?= e(site_path('/nx-core/assets/css/nx-feedback.css')) ?>">
            <style><?= \Nexus\Core\Components\Icons::stylesheet() ?></style>
            <?= nexus_render_region('admin.layout.head.before', $context) ?>
            <?= $headHtml ?>
            <?= nexus_render_region('admin.layout.head.after', $context) ?>
        </head>
        <body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
            <?= nexus_render_region('admin.layout.body.before', $context) ?>
            <div class="<?= e($layoutClass) ?>" <?= $showSidebar ? ' data-sidebar-shell' : '' ?>>
                <?php if ($showSidebar): ?>
                    <aside class="sidebar">
                        <?= Sidebar::render($context, [
                            'sidebar_header' => $sidebarHeader,
                            'sidebar_after_menu' => $sidebarAfterMenu,
                            'sidebar_footer' => $sidebarFooter,
                            'search_placeholder' => $searchPlaceholder,
                            'show_search' => $showSearch,
                        ]) ?>
                    </aside>
                <?php endif; ?>

                <main class="main">
                    <div class="topbar">
                        <div class="topbar-left">
                            <?php if ($showSidebarToggle): ?>
                                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="<?= nx_esc_attr__('Ocultar lateral') ?>" title="<?= nx_esc_attr__('Ocultar lateral') ?>">
                                    <?= nexus_admin_icon('menu') ?>
                                </button>
                            <?php endif; ?>
                            <?php if (trim($pageLabel) !== ''): ?>
                                <div class="topbar-label"><?= e($pageLabel) ?></div>
                            <?php endif; ?>
                            <?php if (trim($topActionsLeft) !== ''): ?>
                                <div class="topbar-left-actions"><?= $topActionsLeft ?></div>
                            <?php endif; ?>
                        </div>
                        <?php if (trim($topActionsCenter) !== ''): ?>
                            <div class="topbar-center"><?= $topActionsCenter ?></div>
                        <?php endif; ?>
                        <div class="topbar-actions">
                            <?= $topActionsBeforeTheme ?>
                            <?php if ($showThemeToggle): ?>
                                <?= theme_toggle_button($themeToggleRedirect) ?>
                            <?php endif; ?>
                            <?= $topActions ?>
                            <?php if ($showUserPill): ?>
                                <div class="user-pill">
                                    <span class="avatar"><?= e($displayInitial) ?></span>
                                    <span><?= e($displayName) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?= nexus_render_region('admin.layout.page.before', $context) ?>
                    <section class="<?= e($contentClass) ?>">
                        <?= $bodyBefore ?>
                        <?= $pageHtml ?>
                        <?= $bodyAfter ?>
                    </section>
                    <?= nexus_render_region('admin.layout.page.after', $context) ?>
                </main>
            </div>
            <?= nexus_render_region('admin.layout.body.after', $context) ?>
            <?= Feedback::renderShell((array) ($config['feedback'] ?? [])) ?>
            <script defer src="<?= e(site_path('/nx-admin/assets/js/admin-shell.js')) ?>"></script>
            <script defer src="<?= e(site_path('/nx-core/assets/js/nx-feedback.js')) ?>"></script>
            <?= nexus_render_region('admin.layout.scripts.after', $context) ?>
            <?= $scriptHtml ?>
        </body>
        </html>
        <?php
        exit;
    }

}

if (!function_exists('nexus_admin_layout')) {
    function nexus_admin_layout(array $config, callable $pageRenderer): void
    {
        Layout::render($config, $pageRenderer);
    }
}

if (!function_exists('nexus_admin_shell')) {
    function nexus_admin_shell(array $config, callable $contentRenderer): void
    {
        Layout::render($config, $contentRenderer);
    }
}

if (!class_exists('NX_Layout', false)) {
    class_alias(Layout::class, 'NX_Layout');
}
