<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

use Nexus\Core\Pages;
use Nexus\Core\Components\Builder;

if (!is_installed()) {
    redirect_to('/install');
}

$theme = theme_mode();
$setupMessage = \Nexus\Core\Database::error();
$uploadDir = \Nexus\Core\Upload::monthUrlPath();
$requestPath = trim(request_path(), '/');
$requestedPageId = isset($_GET['p']) ? max(0, (int) $_GET['p']) : 0;

$page = null;
if ($requestedPageId > 0) {
    $page = Pages::findById($requestedPageId);
    if (is_array($page)) {
        $canonicalSlug = trim((string) ($page['slug'] ?? ''), '/');
        if ($canonicalSlug !== '' && ($requestPath === '' || $requestPath === 'index.php')) {
            header('Location: ' . site_path('/' . $canonicalSlug), true, 301);
            exit;
        }
    }
}

if ($page === null && ($requestPath === '' || $requestPath === 'index.php')) {
    $page = Pages::findBySlug('home');
} elseif ($page === null) {
    $page = Pages::findBySlug($requestPath);
}

$isCustomPage = is_array($page);
$isNotFound = !$isCustomPage && $requestPath !== '';

if ($isNotFound) {
    http_response_code(404);
}

$siteName = setting('app.name', 'Nexus');
$pageTitle = $isCustomPage ? (string) ($page['title'] ?? $siteName) : ($isNotFound ? 'Pagina nao encontrada' : $siteName);
$pageSeoTitle = $isCustomPage ? trim((string) ($page['seo_title'] ?? '')) : '';
$pageSeoDescription = $isCustomPage ? trim((string) ($page['seo_description'] ?? '')) : '';
$pageExcerpt = $isCustomPage ? trim((string) ($page['excerpt'] ?? '')) : '';
$pageFeaturedImage = $isCustomPage ? trim((string) ($page['featured_image'] ?? '')) : '';
$pageFeaturedImageUrl = $pageFeaturedImage !== ''
    ? (preg_match('#^https?://#i', $pageFeaturedImage) === 1 ? $pageFeaturedImage : site_path('/' . ltrim($pageFeaturedImage, '/')))
    : '';
$pageBody = $isCustomPage ? (string) ($page['body'] ?? '') : '';
$pageLayout = $isCustomPage ? (string) ($page['page_layout'] ?? 'full') : 'full';
$contentMode = $isCustomPage ? (string) ($page['content_mode'] ?? 'text') : 'text';
$currentUrl = site_path('/' . ltrim($requestPath, '/'));
$apiName = trim((string) setting('api.name', 'nx-json'), '/');
$apiVersion = preg_replace('#^api/#', '', trim((string) setting('api.prefix', 'api/v1'), '/'));
$apiVersion = $apiVersion !== '' ? $apiVersion : 'v1';
$looksLikeHtml = $pageBody !== '' && preg_match('/<[^>]+>/', $pageBody) === 1;
$renderedBody = $pageBody !== ''
    ? ($contentMode === 'builder'
        ? Builder::renderDocument($pageBody, ['page' => $page, 'theme' => $theme, 'title' => $pageTitle])
        : (($contentMode === 'text' && !$looksLikeHtml) ? nl2br(e($pageBody)) : $pageBody))
    : '<p>Sem conteudo ainda. Edite esta pagina no painel.</p>';

$pageContentBefore = nexus_render_region('page.content.before', ['page' => $page, 'theme' => $theme]);
$pageContentAfter = nexus_render_region('page.content.after', ['page' => $page, 'theme' => $theme]);
$pageSidebarLeft = nexus_render_region('page.sidebar.left', ['page' => $page, 'theme' => $theme]);
?>
<!doctype html>
<html lang="pt-BR" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($pageSeoTitle !== '' ? $pageSeoTitle : $pageTitle) . ' - ' . $siteName) ?></title>
    <?php if ($pageSeoDescription !== '' || $pageExcerpt !== ''): ?>
        <meta name="description" content="<?= e($pageSeoDescription !== '' ? $pageSeoDescription : $pageExcerpt) ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@8..144,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
    <link rel="stylesheet" href="<?= e(site_path('/nx-user/assets/css/public.css')) ?>">
</head>

<body>
    <div class="wrap">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark"><?= e(strtoupper(substr($siteName, 0, 1))) ?></div>
                <div class="brand-copy">
                    <div class="brand-name"><?= e($siteName) ?></div>
                    <div class="brand-meta">
                        <span><?= e($requestPath === '' ? 'home' : $requestPath) ?></span>
                        <span class="status-dot"></span>
                    </div>
                </div>
            </div>
            <div class="top-actions">
                <?= theme_toggle_button($currentUrl) ?>
                <div class="api-pill">
                    <span class="chip">nx-json</span>
                    <span class="method">get</span>
                    <span>/<?= e($apiVersion) ?>/<?= e($apiName) ?></span>
                </div>
                <div class="user-pill">
                    <span class="avatar"><?= e(strtoupper(substr($siteName, 0, 1))) ?></span>
                    <span>Home</span>
                </div>
            </div>
        </header>

        <section class="hero">
            <h1><?= e($pageTitle) ?></h1>
            <p><?= $isCustomPage ? 'Pagina publica renderizada a partir da tabela pages.' : 'CMS PHP leve, com pagina publica dinamica e editor full width.' ?></p>
            <div class="meta">
                <?php if ($isCustomPage): ?>
                    <span class="badge orange">/<?= e($page['slug']) ?></span>
                    <span class="badge green"><?= e($contentMode === 'builder' ? 'builder' : 'texto') ?></span>
                    <span class="badge orange"><?= e($pageLayout === 'sidebar_left' ? 'sidebar esquerda' : 'full') ?></span>
                <?php endif; ?>
                <?php if ($setupMessage): ?>
                    <span class="badge orange">Banco: <?= e($setupMessage) ?></span>
                <?php endif; ?>
                <span class="badge green">Uploads: <?= e($uploadDir) ?></span>
            </div>
        </section>

        <?php if ($isNotFound): ?>
            <section class="page">
                <div class="empty-state">
                    <h2>Pagina nao encontrada</h2>
                    <p>O slug solicitado nao existe. Volte para a home ou crie a pagina no painel.</p>
                    <div class="cta-row">
                        <a class="btn primary" href="<?= e(site_path('/')) ?>">Ir para home</a>
                        <a class="btn" href="<?= e(site_path('/dash/login')) ?>">Abrir admin</a>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <section class="page <?= e($pageLayout === 'sidebar_left' ? 'sidebar-left' : 'full') ?>" data-page-content-mode="<?= e($contentMode) ?>" data-page-layout="<?= e($pageLayout) ?>">
                <?php if ($pageLayout === 'sidebar_left'): ?>
                    <aside class="card sidebar-card">
                        <h2>Sidebar esquerda</h2>
                        <div class="page-sidebar-region">
                            <?= $pageSidebarLeft ?>
                            <div class="mini-card">
                                <strong>Layout</strong>
                                <div class="page-meta">Exibido quando a pagina pede sidebar esquerda.</div>
                            </div>
                            <div class="mini-card">
                                <strong>Modo</strong>
                                <div class="page-meta"><?= e($contentMode === 'builder' ? 'Page builder' : 'Texto simples') ?></div>
                            </div>
                        </div>
                    </aside>
                <?php endif; ?>

                <article class="content-card page-content" data-page-content-mode="<?= e($contentMode) ?>" data-page-layout="<?= e($pageLayout) ?>">
                    <h2 class="page-title"><?= e($pageTitle) ?></h2>
                    <p class="page-lead"><?= e($pageExcerpt !== '' ? $pageExcerpt : 'Slug: /' . (string) ($page['slug'] ?? 'home')) ?><?php if ($contentMode === 'builder'): ?> - page builder ativo<?php endif; ?></p>
                    <?php if ($pageFeaturedImageUrl !== ''): ?>
                        <figure class="page-featured-image">
                            <img src="<?= e($pageFeaturedImageUrl) ?>" alt="<?= e($pageTitle) ?>" loading="lazy">
                        </figure>
                    <?php endif; ?>
                    <?= $pageContentBefore ?>
                    <div class="page-render-target" data-render-mode="<?= e($contentMode) ?>">
                        <?= $renderedBody ?>
                    </div>
                    <?= $pageContentAfter ?>
                </article>
            </section>
        <?php endif; ?>

        <footer class="page-footer">
            <span>Nexus</span>
            <span>·</span>
            <a href="<?= e(site_path('/dash/login')) ?>">Entrar no admin</a>
        </footer>
    </div>
</body>

</html>
