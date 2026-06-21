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

if (!is_installed()) {
    redirect_to('/install');
}

if (!Database::isReady()) {
    render_setup_screen(
        nx__('Nexus ainda nao esta pronto'),
        nx__('Inicie o MySQL do XAMPP para habilitar o acesso ao painel.'),
        [
            'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
        ]
    );
}

$error = null;

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (Auth::attempt($email, $password)) {
        redirect_to('/dash');
    }

    $error = nx__('Email ou senha invalidos.');
}

$theme = theme_mode();
?>
<!doctype html>
<html lang="pt-BR" data-theme="<?= e($theme) ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= nx_esc_html__('Entrar') ?> - <?= e(setting('app.name', 'Nexus')) ?></title>
    <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/nx-style.css')) ?>">
    <link rel="stylesheet" href="<?= e(site_path('/nx-admin/assets/css/login.css')) ?>">
    <style><?= \Nexus\Core\Components\Icons::stylesheet() ?></style>
</head>

<body>
    <form class="card" method="post" action="<?= e(site_path('/dash/login')) ?>">
        <div class="topline">
            <div>
                <div class="eyebrow"><?= nx_esc_html__('Nexus / Dash') ?></div>
                <h1><?= nx_esc_html__('Acessar painel') ?></h1>
                <p class="subtle"><?= nx_esc_html__('Login nativo do CMS.') ?></p>
            </div>
            <?= theme_toggle_button(site_path('/dash/login')) ?>
        </div>
        <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
        <div class="field nx-field">
            <label class="nx-label" for="email"><?= nx_esc_html__('Email') ?></label>
            <input class="nx-input" id="email" name="email" type="email" required>
        </div>
        <div class="field nx-field">
            <label class="nx-label" for="password"><?= nx_esc_html__('Senha') ?></label>
            <input class="nx-input" id="password" name="password" type="password" required>
        </div>
        <button type="submit"><?= nx_esc_html__('Entrar') ?></button>
    </form>
</body>

</html>
