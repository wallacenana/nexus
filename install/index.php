<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

require_once NEXUS_ROOT . '/n-core/bootstrap.php';

use Nexus\Core\Database;

if (is_installed()) {
    redirect_to('/dash/login');
}

$sessionKey = 'nexus_install_wizard';
$steps = [
    'welcome' => ['index' => 1, 'title' => 'Site', 'label' => 'Informacoes do site'],
    'database' => ['index' => 2, 'title' => 'Banco', 'label' => 'Conexao com o banco'],
    'admin' => ['index' => 3, 'title' => 'Admin', 'label' => 'Conta administrativa'],
    'review' => ['index' => 4, 'title' => 'Revisao', 'label' => 'Confirmar e instalar'],
];

$defaults = [
    'site_name' => 'Nexus',
    'site_url' => current_site_url(),
    'timezone' => 'America/Sao_Paulo',
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_name' => 'nexus',
    'db_user' => 'root',
    'db_pass' => '',
    'admin_username' => 'admin',
    'admin_email' => 'admin@nexus.local',
    'admin_password' => '',
    'two_factor_method' => 'none',
];

$_SESSION[$sessionKey] = array_merge($defaults, $_SESSION[$sessionKey] ?? []);
$wizard = $_SESSION[$sessionKey];

$step = $_GET['step'] ?? 'welcome';
if (!array_key_exists($step, $steps)) {
    $step = 'welcome';
}

$error = null;

$stepFields = [
    'welcome' => ['site_name', 'site_url', 'timezone'],
    'database' => ['db_host', 'db_port', 'db_name', 'db_user', 'db_pass'],
    'admin' => ['admin_username', 'admin_email', 'admin_password', 'two_factor_method'],
];

$sanitize = static fn (mixed $value): string => trim((string) $value);

$validateRequired = static function (array $fields, array $values): ?string {
    foreach ($fields as $field) {
        if (($values[$field] ?? '') === '') {
            return 'Preencha todos os campos obrigatorios.';
        }
    }

    return null;
};

$finalizeInstall = static function (array $values): void {
    $host = $values['db_host'];
    $port = (int) $values['db_port'];
    $dbName = $values['db_name'];
    $dbUser = $values['db_user'];
    $dbPass = $values['db_pass'];
    $charset = 'utf8mb4';
    $collation = 'utf8mb4_unicode_ci';

    $server = new PDO(
        sprintf('mysql:host=%s;port=%d;charset=%s', $host, $port, $charset),
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $server->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s',
        $dbName,
        $charset,
        $collation
    ));

    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $dbName, $charset),
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );

    $schema = file_get_contents(base_path('n-core/schema.sql'));
    foreach (array_filter(array_map('trim', explode(';', (string) $schema))) as $statement) {
        $pdo->exec($statement);
    }

    $insert = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role, status, created_at, updated_at)
         VALUES (:name, :email, :password_hash, :role, :status, NOW(), NOW())'
    );
    $insert->execute([
        'name' => $values['admin_username'],
        'email' => $values['admin_email'],
        'password_hash' => password_hash($values['admin_password'], PASSWORD_DEFAULT),
        'role' => 'admin',
        'status' => 'active',
    ]);

    $adminId = (int) $pdo->lastInsertId();

    $homePage = $pdo->prepare(
        'INSERT INTO pages (title, slug, body, content_mode, page_layout, status, created_by, created_at, updated_at)
         VALUES (:title, :slug, :body, :content_mode, :page_layout, :status, :created_by, NOW(), NOW())'
    );
    $homePage->execute([
        'title' => 'Home',
        'slug' => 'home',
        'body' => '<p>Bem-vindo ao Nexus.</p>',
        'content_mode' => 'builder',
        'page_layout' => 'full',
        'status' => 'published',
        'created_by' => $adminId > 0 ? $adminId : null,
    ]);

    $settings = [
        'app' => [
            'name' => $values['site_name'],
            'url' => $values['site_url'],
            'timezone' => $values['timezone'],
            'debug' => true,
            'log_errors' => true,
            'error_log' => 'nx-core/logs/error.log',
            'version' => '0.1.0',
        ],
        'database' => [
            'driver' => 'mysql',
            'host' => $host,
            'port' => $port,
            'name' => $dbName,
            'user' => $dbUser,
            'pass' => $dbPass,
            'charset' => $charset,
            'collation' => $collation,
        ],
        'auth' => [
            'session_key' => 'nexus_user_id',
            'cookie_name' => 'nexus_session',
            'two_factor_method' => $values['two_factor_method'],
            'default_admin' => [
                'name' => $values['admin_username'],
                'email' => $values['admin_email'],
                'password' => $values['admin_password'],
            ],
        ],
        'crypto' => [
            'key' => bin2hex(random_bytes(32)),
            'cipher' => 'AES-256-CBC',
            'password_algo' => PASSWORD_DEFAULT,
        ],
        'permissions' => [
            'default_role' => 'admin',
            'roles' => ['admin', 'editor', 'author', 'user'],
        ],
        'uploads' => [
            'base_dir' => 'n-user/uploads',
            'month_format' => 'Y/m',
        ],
        'api' => [
            'prefix' => 'api/v1',
            'name' => 'nx-json',
        ],
        'plugins' => [
            'active' => [],
            'regions' => [
                'dashboard.topbar.right',
                'dashboard.sidebar.header',
                'dashboard.sidebar.menu.after',
                'dashboard.sidebar.footer',
                'dashboard.hero.after',
                'dashboard.stats.after',
                'dashboard.quick_actions.after',
                'dashboard.right_panel.after',
                'page.sidebar.left',
                'page.content.before',
                'page.content.after',
                'editor.toolbar.after',
                'editor.sidebar',
                'editor.below_content',
                'editor.after_content',
                'pages.list.toolbar',
                'pages.list.after',
                'posts.list.toolbar',
                'posts.list.after',
                'templates.list.toolbar',
                'templates.list.after',
                'menu.editor.sidebar',
                'settings.sidebar',
                'settings.after_content',
                'plugins.screen.header',
                'plugins.screen.after_cards',
            ],
        ],
        'ui' => [
            'default_theme' => 'light',
            'allow_theme_toggle' => true,
        ],
        'install' => [
            'completed' => true,
            'installed_at' => date(DATE_ATOM),
        ],
    ];

    $php = "<?php\n\nreturn " . var_export($settings, true) . ";\n";
    if (file_put_contents(base_path('n-setting.php'), $php) === false) {
        throw new RuntimeException('Nao foi possivel gravar n-setting.php.');
    }
};

if (is_post()) {
    $postedStep = $_POST['step'] ?? $step;
    $nav = $_POST['nav'] ?? 'next';

    if (!array_key_exists($postedStep, $steps)) {
        $postedStep = 'welcome';
    }

    foreach ($stepFields[$postedStep] ?? [] as $field) {
        $wizard[$field] = $sanitize($_POST[$field] ?? $wizard[$field] ?? '');
    }

    if ($nav === 'back') {
        $_SESSION[$sessionKey] = $wizard;
        $backIndex = max(1, $steps[$postedStep]['index'] - 1);
        $backStep = array_search($backIndex, array_column($steps, 'index'), true);
        $backStep = $backStep !== false ? array_keys($steps)[$backStep] : 'welcome';
        redirect_to(site_path('/install/?step=' . $backStep));
    }

    if ($postedStep === 'welcome') {
        $error = $validateRequired(['site_name', 'site_url', 'timezone'], $wizard);
        if ($error === null) {
            $_SESSION[$sessionKey] = $wizard;
            redirect_to(site_path('/install/?step=database'));
        }
    }

    if ($postedStep === 'database') {
        $error = $validateRequired(['db_host', 'db_port', 'db_name', 'db_user'], $wizard);
        if ($error === null) {
            $_SESSION[$sessionKey] = $wizard;
            redirect_to(site_path('/install/?step=admin'));
        }
    }

    if ($postedStep === 'admin') {
        $error = $validateRequired(['admin_username', 'admin_email', 'admin_password'], $wizard);
        if ($error === null) {
            $_SESSION[$sessionKey] = $wizard;
            redirect_to(site_path('/install/?step=review'));
        }
    }

    if ($postedStep === 'review' && $nav === 'install') {
        try {
            $finalizeInstall($wizard);
            unset($_SESSION[$sessionKey]);
            redirect_to('/dash/login?installed=1');
        } catch (Throwable $exception) {
            $error = $exception->getMessage();
        }
    }
}

$_SESSION[$sessionKey] = $wizard;

$theme = theme_mode();
$currentStepIndex = $steps[$step]['index'];
$prevStep = array_keys($steps)[max(0, $currentStepIndex - 2)] ?? 'welcome';
?>
<!doctype html>
<html lang="pt-BR" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Instalacao - Nexus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@8..144,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
    <link rel="stylesheet" href="<?= e(site_path('/install/assets/css/install.css')) ?>">
</head>
<body>
    <div class="install-wrap">
        <section class="install-hero">
            <?= theme_toggle_button(site_path('/install/?step=' . $step)) ?>
            <h1>Instalar Nexus</h1>
            <p class="muted hero-subtitle">Wizard em etapas para configurar site, banco e conta administrativa.</p>
            <div class="install-progress step-<?= (int) $currentStepIndex ?>"><span></span></div>
        </section>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="install-grid">
            <aside class="card">
                <div class="step-list">
                    <?php foreach ($steps as $slug => $meta): ?>
                        <div class="step-item <?= $step === $slug ? 'active' : '' ?>">
                            <div class="step-num"><?= (int) $meta['index'] ?></div>
                            <div>
                                <strong><?= e($meta['title']) ?></strong>
                                <span class="muted"><?= e($meta['label']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </aside>

            <form class="card" method="post" action="<?= e(site_path('/install/?step=' . $step)) ?>">
                <input type="hidden" name="step" value="<?= e($step) ?>">

                <?php if ($step === 'welcome'): ?>
                    <h2>Passo 1. Site</h2>
                    <label class="nx-label" for="site_name">Nome do site</label>
                    <input class="nx-input" id="site_name" name="site_name" value="<?= e($wizard['site_name']) ?>" required>
                    <label class="nx-label" for="site_url">Endereco do site</label>
                    <input class="nx-input" id="site_url" name="site_url" value="<?= e($wizard['site_url']) ?>" required>
                    <label class="nx-label" for="timezone">Timezone</label>
                    <input class="nx-input" id="timezone" name="timezone" value="<?= e($wizard['timezone']) ?>" required>
                    <div class="actions"><span></span><button type="submit" name="nav" value="next">Continuar</button></div>
                <?php elseif ($step === 'database'): ?>
                    <h2>Passo 2. Banco de dados</h2>
                    <label class="nx-label" for="db_host">Host</label>
                    <input class="nx-input" id="db_host" name="db_host" value="<?= e($wizard['db_host']) ?>" required>
                    <label class="nx-label" for="db_port">Porta</label>
                    <input class="nx-input" id="db_port" name="db_port" type="number" value="<?= e($wizard['db_port']) ?>" required>
                    <label class="nx-label" for="db_name">Nome do banco</label>
                    <input class="nx-input" id="db_name" name="db_name" value="<?= e($wizard['db_name']) ?>" required>
                    <label class="nx-label" for="db_user">Usuario</label>
                    <input class="nx-input" id="db_user" name="db_user" value="<?= e($wizard['db_user']) ?>" required>
                    <label class="nx-label" for="db_pass">Senha</label>
                    <input class="nx-input" id="db_pass" name="db_pass" type="password" value="<?= e($wizard['db_pass']) ?>">
                    <div class="actions">
                        <button type="submit" name="nav" value="back" class="secondary">Voltar</button>
                        <button type="submit" name="nav" value="next">Continuar</button>
                    </div>
                <?php elseif ($step === 'admin'): ?>
                    <h2>Passo 3. Conta administrativa</h2>
                    <label class="nx-label" for="admin_username">Username</label>
                    <input class="nx-input" id="admin_username" name="admin_username" value="<?= e($wizard['admin_username']) ?>" required>
                    <label class="nx-label" for="admin_email">Email</label>
                    <input class="nx-input" id="admin_email" name="admin_email" type="email" value="<?= e($wizard['admin_email']) ?>" required>
                    <label class="nx-label" for="admin_password">Senha</label>
                    <input class="nx-input" id="admin_password" name="admin_password" type="password" value="<?= e($wizard['admin_password']) ?>" required minlength="8">
                    <label class="nx-label" for="two_factor_method">Metodo de 2 fatores</label>
                    <select class="nx-select" id="two_factor_method" name="two_factor_method">
                        <option value="none" <?= $wizard['two_factor_method'] === 'none' ? 'selected' : '' ?>>Nenhum</option>
                        <option value="email" <?= $wizard['two_factor_method'] === 'email' ? 'selected' : '' ?>>Email</option>
                        <option value="authenticator" <?= $wizard['two_factor_method'] === 'authenticator' ? 'selected' : '' ?>>App autenticador</option>
                    </select>
                    <div class="actions">
                        <button type="submit" name="nav" value="back" class="secondary">Voltar</button>
                        <button type="submit" name="nav" value="next">Continuar</button>
                    </div>
                <?php else: ?>
                    <h2>Passo 4. Revisao</h2>
                    <p class="muted">Confirme os dados antes de concluir a instalacao.</p>
                    <div class="summary">
                        <div>
                            <h3>Site</h3>
                            <code><?= e($wizard['site_name']) . "\n" . e($wizard['site_url']) . "\n" . e($wizard['timezone']) ?></code>
                        </div>
                        <div>
                            <h3>Banco</h3>
                            <code><?= e($wizard['db_host']) . ':' . e($wizard['db_port']) . "\n" . e($wizard['db_name']) . "\n" . e($wizard['db_user']) ?></code>
                        </div>
                        <div>
                            <h3>Admin</h3>
                            <code><?= e($wizard['admin_username']) . "\n" . e($wizard['admin_email']) . "\n2FA: " . e($wizard['two_factor_method']) ?></code>
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" name="nav" value="back" class="secondary">Voltar</button>
                        <button type="submit" name="nav" value="install">Concluir instalacao</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>
