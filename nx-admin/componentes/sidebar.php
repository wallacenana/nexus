<?php

namespace Nexus\Admin\Componentes;

use Nexus\Core\Components\Icons;

if (!function_exists('nexus_admin_icon')) {
    function nexus_admin_icon(string $name): string
    {
        return Icons::markup($name);
    }
}

if (!function_exists('nexus_dash_icon')) {
    function nexus_dash_icon(string $name): string
    {
        return Icons::markup($name);
    }
}

if (!function_exists('nexus_pages_icon')) {
    function nexus_pages_icon(string $name): string
    {
        return Icons::markup($name);
    }
}

class Sidebar
{
    /**
     * @param array<string, mixed> $context
     * @param array<string, mixed> $config
     */
    public static function render(array $context = [], array $config = []): string
    {
        $siteName = (string) ($context['site_name'] ?? 'Nexus');
        $hostName = (string) ($context['host_name'] ?? 'site local');
        $activeNav = (string) ($context['active_nav'] ?? 'overview');
        $pageCount = (int) ($context['page_count'] ?? 0);
        $apiBaseUrl = (string) ($context['api_base_url'] ?? '');
        $showSearch = (bool) ($config['show_search'] ?? true);
        $searchPlaceholder = (string) ($config['search_placeholder'] ?? nx__('Pesquisar opcoes...'));
        $sidebarHeader = (string) ($config['sidebar_header'] ?? '');
        $sidebarAfterMenu = (string) ($config['sidebar_after_menu'] ?? '');
        $sidebarFooter = (string) ($config['sidebar_footer'] ?? '');

        ob_start();
        ?>
        <div class="brand">
            <div class="brand-mark"><?= e(strtoupper(substr($siteName, 0, 1))) ?></div>
            <div class="brand-copy">
                <div class="brand-name"><?= e($siteName) ?></div>
                <div class="brand-meta">
                    <span><?= e($hostName) ?></span>
                    <span class="status-dot"></span>
                </div>
            </div>
        </div>

        <?= nexus_render_region('admin.layout.sidebar.before', $context) ?>
        <?= $sidebarHeader ?>

        <?php if ($showSearch): ?>
            <label class="search" for="sidebar-search">
                <?= nexus_admin_icon('search') ?>
                <input class="nx-input search-input" id="sidebar-search" type="search" placeholder="<?= e($searchPlaceholder) ?>" autocomplete="off" data-sidebar-search>
                <span class="search-shortcut">ctrl+k</span>
            </label>
        <?php endif; ?>

        <div class="menu-title"><?= nx_esc_html__('Menu de ferramentas') ?></div>
        <nav class="nav" aria-label="<?= nx_esc_attr__('Menu principal') ?>">
            <a class="nav-item<?= $activeNav === 'overview' ? ' active' : '' ?>" data-nav-entry href="<?= e(site_path('/dash')) ?>">
                <span class="nav-ic"><?= nexus_admin_icon('overview') ?></span>
                <span><?= nx_esc_html__('Visao geral') ?></span>
            </a>
            <a class="nav-item<?= $activeNav === 'pages' ? ' active' : '' ?>" data-nav-entry href="<?= e(site_path('/page?type=page')) ?>">
                <span class="nav-ic"><?= nexus_admin_icon('pages') ?></span>
                <span><?= nx_esc_html__('Paginas') ?></span>
                <span class="nav-count"><?= e((string) $pageCount) ?></span>
            </a>
            <div class="nav-entry<?= in_array($activeNav, ['posts', 'posts-all', 'posts-categories', 'posts-tags'], true) ? ' is-open' : '' ?>" data-nav-entry data-nav-section="posts">
                <button class="nav-item nav-toggle<?= in_array($activeNav, ['posts', 'posts-all', 'posts-categories', 'posts-tags'], true) ? ' active' : '' ?>" type="button" data-nav-toggle aria-expanded="<?= in_array($activeNav, ['posts', 'posts-all', 'posts-categories', 'posts-tags'], true) ? 'true' : 'false' ?>">
                    <span class="nav-ic"><?= nexus_admin_icon('posts') ?></span>
                    <span><?= nx_esc_html__('Posts de blog') ?></span>
                    <span class="nav-ic nav-chevron"><?= nexus_admin_icon('arrow') ?></span>
                </button>
                <div class="nav-group">
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Todos os posts') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Categorias') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Tags') ?></a>
                </div>
            </div>
            <div class="nav-entry<?= in_array($activeNav, ['templates', 'templates-header', 'templates-footer', 'templates-single-post', 'templates-single-page'], true) ? ' is-open' : '' ?>" data-nav-entry data-nav-section="templates">
                <button class="nav-item nav-toggle<?= in_array($activeNav, ['templates', 'templates-header', 'templates-footer', 'templates-single-post', 'templates-single-page'], true) ? ' active' : '' ?>" type="button" data-nav-toggle aria-expanded="<?= in_array($activeNav, ['templates', 'templates-header', 'templates-footer', 'templates-single-post', 'templates-single-page'], true) ? 'true' : 'false' ?>">
                    <span class="nav-ic"><?= nexus_admin_icon('templates') ?></span>
                    <span><?= nx_esc_html__('Modelos de design') ?></span>
                    <span class="nav-ic nav-chevron"><?= nexus_admin_icon('arrow') ?></span>
                </button>
                <div class="nav-group">
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Todos os modelos') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Header') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Footer') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Single post') ?></a>
                    <a class="nav-sub" href="#"><?= nx_esc_html__('Single page') ?></a>
                </div>
            </div>
            <a class="nav-item<?= $activeNav === 'plugins' ? ' active' : '' ?>" data-nav-entry href="#">
                <span class="nav-ic"><?= nexus_admin_icon('plugins') ?></span>
                <span><?= nx_esc_html__('Plugins') ?></span>
            </a>
            <div class="nav-entry<?= in_array($activeNav, ['settings', 'settings-styles'], true) ? ' is-open' : '' ?>" data-nav-entry data-nav-section="settings">
                <button class="nav-item nav-toggle<?= in_array($activeNav, ['settings', 'settings-styles'], true) ? ' active' : '' ?>" type="button" data-nav-toggle aria-expanded="<?= in_array($activeNav, ['settings', 'settings-styles'], true) ? 'true' : 'false' ?>">
                    <span class="nav-ic"><?= nexus_admin_icon('settings') ?></span>
                    <span><?= nx_esc_html__('Configuracoes') ?></span>
                    <span class="nav-ic nav-chevron"><?= nexus_admin_icon('arrow') ?></span>
                </button>
                <div class="nav-group">
                    <a class="nav-sub<?= $activeNav === 'settings' ? ' active' : '' ?>" href="<?= e(site_path('/dash/settings')) ?>"><?= nx_esc_html__('Estilos') ?></a>
                </div>
            </div>
        </nav>

        <?= $sidebarAfterMenu ?>
        <?= nexus_render_region('admin.layout.sidebar.after_menu', $context) ?>

        <div class="sidebar-spacer"></div>

        <div class="api-card">
            <div class="title"><span class="dot"></span><span><?= nx_esc_html__('nx-json api') ?></span></div>
            <div class="url"><?= e($apiBaseUrl) ?></div>
            <div class="status"><?= nx_esc_html__('Conexao pronta') ?></div>
        </div>

        <?= $sidebarFooter ?>
        <?= nexus_render_region('admin.layout.sidebar.after', $context) ?>
        <?php

        return (string) ob_get_clean();
    }
}

if (!class_exists('NX_Sidebar', false)) {
    class_alias(Sidebar::class, 'NX_Sidebar');
}
