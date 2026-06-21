<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', __DIR__);
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

if (!is_installed()) {
    redirect_to('/install/');
}

if (!\Nexus\Core\Database::isReady()) {
    render_setup_screen(
        'Nexus em preparacao',
        'Inicie o MySQL do XAMPP para acessar a biblioteca nx-icons.',
        [
            'Erro: ' . (\Nexus\Core\Database::error() ?? 'conexao indisponivel'),
        ]
    );
}

$theme = theme_mode();
$icons = \Nexus\Core\Components\Icons::catalog();
$endpoints = \Nexus\Core\Endpoints::catalog();
$regions = nexus_region_catalog();
$siteName = setting('app.name', 'Nexus');
$currentUrl = site_path('/nx-icons');
$iconCount = count($icons);
$endpointCount = count($endpoints);
$regionCount = count($regions);

?>
<!doctype html>
<html lang="pt-BR" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>nx-icons - <?= e($siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@8..144,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
    <link rel="stylesheet" href="<?= e(site_path('/nx-core/assets/css/nx-icons.css')) ?>">
    <style><?= \Nexus\Core\Components\Icons::stylesheet() ?></style>
</head>
<body>
    <div class="wrap">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark">N</div>
                <div class="brand-copy">
                    <div class="brand-name"><?= e($siteName) ?> / nx-icons</div>
                    <div class="brand-meta">
                        <span>Biblioteca de ícones e endpoints</span>
                        <span class="status-dot"></span>
                    </div>
                </div>
            </div>
            <div class="top-actions">
                <?= theme_toggle_button($currentUrl) ?>
                <div class="api-pill">
                    <span class="chip">nx-json</span>
                    <span class="method">get</span>
                    <span>/nx-icons</span>
                </div>
                <div class="user-pill">
                    <span class="avatar">N</span>
                    <span><?= e($siteName) ?></span>
                </div>
            </div>
        </header>

        <section class="hero">
            <h1>nx-icons</h1>
            <p>Catálogo único para ícones com classe padronizada e lista viva de endpoints do Nexus.</p>
            <div class="meta">
                <span class="badge orange"><?= e((string) $iconCount) ?> ícones</span>
                <span class="badge green"><?= e((string) $endpointCount) ?> endpoints</span>
                <span class="badge orange"><?= e((string) $regionCount) ?> regiões</span>
                <span class="badge orange">Fonte única via catálogo central</span>
            </div>
        </section>

        <main class="page">
            <section class="panel">
                <div class="section-title">
                    <h2>Ícones</h2>
                    <small>Use a classe <code>nx-icon nx-icon--nome</code></small>
                </div>
                <input class="nx-input filter" type="search" placeholder="Filtrar ícones..." data-filter="icons">
                <div class="icon-list" data-list="icons">
                    <?php foreach ($icons as $name => $icon): ?>
                        <article class="icon-card" data-item="<?= e(strtolower($name . ' ' . $icon['label'] . ' ' . $icon['class'])) ?>">
                            <div class="icon-preview"><?= \Nexus\Core\Components\Icons::markup($name) ?></div>
                            <div class="icon-name"><?= e($icon['label']) ?></div>
                            <div class="icon-class"><?= e(\Nexus\Core\Components\Icons::className($name)) ?></div>
                            <div class="icon-snippet">&lt;span class="<?= e(\Nexus\Core\Components\Icons::className($name)) ?>"&gt;&lt;/span&gt;</div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="panel">
                <div class="section-title">
                    <h2>Endpoints</h2>
                    <small>Toda rota registrada aparece aqui</small>
                </div>
                <input class="nx-input filter" type="search" placeholder="Filtrar endpoints..." data-filter="endpoints">
                <div class="endpoint-list" data-list="endpoints">
                    <?php foreach ($endpoints as $endpoint): ?>
                        <?php $methodLabel = is_array($endpoint['method'] ?? null) ? implode(', ', $endpoint['method']) : (string) ($endpoint['method'] ?? 'GET'); ?>
                        <article class="endpoint-card" data-item="<?= e(strtolower(($endpoint['id'] ?? '') . ' ' . ($endpoint['label'] ?? '') . ' ' . ($endpoint['description'] ?? '') . ' ' . implode(' ', $endpoint['paths'] ?? []))) ?>">
                            <div class="endpoint-top">
                                <div>
                                    <div class="endpoint-name"><?= e($endpoint['label'] ?? $endpoint['id'] ?? 'Endpoint') ?></div>
                                    <div class="endpoint-desc"><?= e($endpoint['description'] ?? '') ?></div>
                                </div>
                                <div class="endpoint-meta">
                                    <span class="pill orange"><?= e($methodLabel) ?></span>
                                    <?php if (!empty($endpoint['public'])): ?><span class="pill green">public</span><?php endif; ?>
                                    <?php if (!empty($endpoint['preinstall'])): ?><span class="pill">preinstall</span><?php endif; ?>
                                    <?php if (!empty($endpoint['requires_db'])): ?><span class="pill">db</span><?php endif; ?>
                                </div>
                            </div>
                            <div class="endpoint-path"><?= e(implode(' | ', $endpoint['paths'] ?? [])) ?></div>
                            <div class="muted">ID: <?= e($endpoint['id'] ?? '-') ?> · Grupo: <?= e($endpoint['group'] ?? '-') ?></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="panel">
                <div class="section-title">
                    <h2>Regiões de plugins</h2>
                    <small>Pontos oficiais de encaixe do Nexus</small>
                </div>
                <p class="panel-sub">O sistema expõe regiões nomeadas para que plugins nativos e de terceiros se conectem sem criar menus soltos. A regra do Nexus é simples: uma área central por domínio, com rotas internas e pontos de extensão documentados aqui.</p>
                <div class="region-list">
                    <?php foreach ($regions as $name => $label): ?>
                        <article class="region-card" data-item="<?= e(strtolower($name . ' ' . $label)) ?>">
                            <div class="endpoint-name"><?= e($label) ?></div>
                            <div class="region-code"><?= e($name) ?></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>
    <script defer src="<?= e(site_path('/nx-core/assets/js/nx-icons.js')) ?>"></script>
</body>
</html>
