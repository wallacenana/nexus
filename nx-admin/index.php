<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

use Nexus\Core\Auth;
use Nexus\Core\Database;
use Nexus\Admin\Componentes\Layout;
use function Nexus\Admin\Componentes\nexus_admin_icon;

if (!is_installed()) {
    redirect_to('/install');
}

if (!Database::isReady()) {
    render_setup_screen(
        nx__('Nexus ainda nao esta pronto'),
        nx__('Inicie o MySQL do XAMPP para habilitar o painel.'),
        [
            'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
        ]
    );
}

Auth::requireLogin();

$user = Auth::user();
$pagesRow = Database::one('SELECT COUNT(*) AS total FROM pages');
$trackerRow = Database::one('SELECT COUNT(*) AS total FROM tracker_events');

$stats = [
    'pages' => max(1, (int) ($pagesRow['total'] ?? 0)),
    'models' => 4,
    'plugins' => 3,
    'sessions' => (int) ($trackerRow['total'] ?? 0),
];

$siteName = setting('app.name', 'Nexus');
$hostName = parse_url(setting('app.url', current_site_url()), PHP_URL_HOST) ?: 'site local';
$apiVersion = preg_replace('#^api/#', '', trim(setting('api.prefix', 'api/v1'), '/'));
$apiVersion = $apiVersion !== '' ? $apiVersion : 'v1';
$apiName = trim((string) setting('api.name', 'nx-json'), '/');
$apiBaseUrl = rtrim(current_site_url(), '/') . '/' . $apiVersion . '/' . $apiName;
$displayName = $user['name'] ?? 'admin';

$activePlugins = (array) setting('plugins.active', []);
$activePluginCount = count(array_filter(array_map('trim', $activePlugins)));
$pluginMeta = $activePluginCount > 0
    ? ($activePluginCount === 1 ? '1 ativo - 1 disponivel' : $activePluginCount . ' ativos - 1 disponivel')
    : '2 ativos - 1 disponivel';

$topActions = nexus_render_region('dashboard.topbar.right', ['user' => $user, 'theme' => theme_mode()]);
$sidebarHeader = nexus_render_region('dashboard.sidebar.header', ['user' => $user, 'theme' => theme_mode()]);
$sidebarAfterMenu = nexus_render_region('dashboard.sidebar.menu.after', ['user' => $user, 'theme' => theme_mode()]);
$sidebarFooter = nexus_render_region('dashboard.sidebar.footer', ['user' => $user, 'theme' => theme_mode()]);
$heroAfter = nexus_render_region('dashboard.hero.after', ['user' => $user, 'theme' => theme_mode()]);
$statsAfter = nexus_render_region('dashboard.stats.after', ['user' => $user, 'theme' => theme_mode()]);
$quickAfter = nexus_render_region('dashboard.quick_actions.after', ['user' => $user, 'theme' => theme_mode()]);
$rightAfter = nexus_render_region('dashboard.right_panel.after', ['user' => $user, 'theme' => theme_mode()]);

Layout::render([
    'site_name' => $siteName,
    'host_name' => $hostName,
    'display_name' => $displayName,
    'page_title' => 'Painel - ' . $siteName,
    'page_label' => nx__('Visao geral'),
    'active_nav' => 'overview',
    'page_count' => $stats['pages'],
    'api_version' => $apiVersion,
    'api_name' => $apiName,
    'api_base_url' => $apiBaseUrl,
    'top_actions' => $topActions,
    'sidebar_header' => $sidebarHeader,
    'sidebar_after_menu' => $sidebarAfterMenu,
    'sidebar_footer' => $sidebarFooter,
    'content_class' => 'content',
    'theme_toggle_redirect' => site_path('/dash'),
], static function (array $ctx) use ($stats, $pluginMeta, $heroAfter, $statsAfter, $quickAfter, $rightAfter): void {
?>
    <div class="hero">
        <div class="hero-copy">
            <div class="hero-kicker"><?= nx_esc_html__('Visao geral') ?></div>
            <h1 class="hero-title"><?= nx_esc_html__('Bem-vindo de volta,') ?> <?= e($ctx['display_name']) ?></h1>
            <p class="hero-text"><?= nx_esc_html__('Painel de comando do seu site amp nativo, alimentado por json estruturado.') ?></p>
        </div>
        <a class="hero-cta alt" href="<?= nx_esc_url(site_path('/page?type=page')) ?>">
            <span><?= nx_esc_html__('Ir para paginas') ?></span>
            <?= nexus_admin_icon('arrow') ?>
        </a>
    </div>

    <?= $heroAfter ?>

    <section class="stats" aria-label="Resumo">
        <div class="stat-card">
            <div class="stat-label"><?= nx_esc_html__('Paginas') ?></div>
            <div class="stat-value"><?= e((string) $stats['pages']) ?></div>
            <div class="stat-meta"><?= nx_esc_html__('ativas no site') ?></div>
            <div class="stat-icon"><?= nexus_admin_icon('pages') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><?= nx_esc_html__('Modelos') ?></div>
            <div class="stat-value"><?= e((string) $stats['models']) ?></div>
            <div class="stat-meta"><?= nx_esc_html__('header/footer/single') ?></div>
            <div class="stat-icon"><?= nexus_admin_icon('templates') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><?= nx_esc_html__('Plugins') ?></div>
            <div class="stat-value"><?= e((string) $stats['plugins']) ?></div>
            <div class="stat-meta"><?= e($pluginMeta) ?></div>
            <div class="stat-icon"><?= nexus_admin_icon('plugins') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><?= nx_esc_html__('Sessoes') ?></div>
            <div class="stat-value"><?= e((string) $stats['sessions']) ?></div>
            <div class="stat-meta"><?= nx_esc_html__('conecte um tracker') ?></div>
            <div class="stat-icon"><?= nexus_admin_icon('overview') ?></div>
        </div>
    </section>

    <?= $statsAfter ?>

    <div class="workspace">
        <section class="panel">
            <h2><?= nx_esc_html__('Atalhos rapidos') ?></h2>
            <div class="quick-grid">
                <a class="quick-item" href="<?= nx_esc_url(site_path('/page?type=page')) ?>">
                    <div class="quick-left">
                        <span class="mini-icon"><?= nexus_admin_icon('pages') ?></span>
                        <span class="quick-text"><?= nx_esc_html__('Gerenciar paginas') ?></span>
                    </div>
                    <span class="quick-arrow"><?= nexus_admin_icon('arrow') ?></span>
                </a>
                <a class="quick-item" href="#">
                    <div class="quick-left">
                        <span class="mini-icon"><?= nexus_admin_icon('templates') ?></span>
                        <span class="quick-text"><?= nx_esc_html__('Editar modelos') ?></span>
                    </div>
                    <span class="quick-arrow"><?= nexus_admin_icon('arrow') ?></span>
                </a>
                <a class="quick-item" href="<?= nx_esc_url(site_path('/page/new?type=page')) ?>">
                    <div class="quick-left">
                        <span class="mini-icon"><?= nexus_admin_icon('plus') ?></span>
                        <span class="quick-text"><?= nx_esc_html__('Nova pagina') ?></span>
                    </div>
                    <span class="quick-arrow"><?= nexus_admin_icon('arrow') ?></span>
                </a>
                <a class="quick-item" href="#">
                    <div class="quick-left">
                        <span class="mini-icon"><?= nexus_admin_icon('plugins') ?></span>
                        <span class="quick-text"><?= nx_esc_html__('Explorar plugins') ?></span>
                    </div>
                    <span class="quick-arrow"><?= nexus_admin_icon('arrow') ?></span>
                </a>
            </div>
            <?= $quickAfter ?>
        </section>

        <div class="right-stack">
            <section class="panel api-panel">
            <h2><?= nx_esc_html__('API json') ?></h2>
            <p class="panel-sub"><?= nx_esc_html__('Sua API publica para alimentar canais externos e integracoes de IA.') ?></p>
            <div class="api-code"><code><?= nx_esc_html($ctx['api_base_url']) ?></code></div>
            <div class="hint"><?= nx_esc_html__('Base pronta para app, automacao e plugins nativos.') ?></div>
                <?= $rightAfter ?>
            </section>
        </div>
    </div>
<?php
});
