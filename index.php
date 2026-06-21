<?php

define('NEXUS_ROOT', __DIR__);

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', false);
}

require_once NEXUS_ROOT . '/nx-core/functions.php';
require_once NEXUS_ROOT . '/nx-core/I18n.php';
require_once NEXUS_ROOT . '/nx-core/Pages.php';
require_once NEXUS_ROOT . '/nx-core/Components/Folders.php';
require_once NEXUS_ROOT . '/nx-core/Plugins.php';
require_once NEXUS_ROOT . '/nx-core/Components/Header.php';
require_once NEXUS_ROOT . '/nx-core/Components/Collapse.php';
require_once NEXUS_ROOT . '/nx-core/Components/Icons.php';
require_once NEXUS_ROOT . '/nx-core/Components/Background.php';
require_once NEXUS_ROOT . '/nx-core/Components/Spacing.php';
require_once NEXUS_ROOT . '/nx-core/Components/Tipografia.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Widget.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Prepare.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Registry.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Div.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Heading.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Text.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Html.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Image.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Button.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder/Widgets/Spacer.php';
require_once NEXUS_ROOT . '/nx-core/Components/Builder.php';
require_once NEXUS_ROOT . '/nx-core/Components/Toast.php';
require_once NEXUS_ROOT . '/nx-core/Components/Screen.php';
require_once NEXUS_ROOT . '/nx-core/Components/Table.php';
require_once NEXUS_ROOT . '/nx-core/Components/Feedback.php';
require_once NEXUS_ROOT . '/nx-core/Endpoints.php';
require_once NEXUS_ROOT . '/nx-admin/Layout.php';
require_once NEXUS_ROOT . '/nx-admin/componentes/sidebar.php';
require_once NEXUS_ROOT . '/nx-admin/componentes/editor/sidebar.php';
require_once NEXUS_ROOT . '/nx-admin/componentes/editor.php';

if (!function_exists('nexus_icon')) {
    function nexus_icon(string $name, string $class = ''): string
    {
        return \Nexus\Core\Components\Icons::markup($name, $class);
    }
}

if (!function_exists('nexus_icon_class')) {
    function nexus_icon_class(string $name): string
    {
        return \Nexus\Core\Components\Icons::className($name);
    }
}

if (!function_exists('nexus_icon_catalog')) {
    function nexus_icon_catalog(): array
    {
        return \Nexus\Core\Components\Icons::catalog();
    }
}

if (!function_exists('nexus_admin_icon')) {
    function nexus_admin_icon(string $name): string
    {
        return \Nexus\Core\Components\Icons::markup($name);
    }
}

if (!function_exists('nexus_dash_icon')) {
    function nexus_dash_icon(string $name): string
    {
        return \Nexus\Core\Components\Icons::markup($name);
    }
}

if (!function_exists('nexus_pages_icon')) {
    function nexus_pages_icon(string $name): string
    {
        return \Nexus\Core\Components\Icons::markup($name);
    }
}


if (!defined('NEXUS_BOOTSTRAPPED')) {
    define('NEXUS_BOOTSTRAPPED', true);
    require_once NEXUS_ROOT . '/nx-core/init.php';
}

if (NEXUS_BOOTSTRAP_ONLY) {
    return;
}

$path = request_path();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (\Nexus\Core\Endpoints::dispatch($path, $method)) {
    exit;
}

if (!is_installed()) {
    redirect_to('/install/');
}

if (!\Nexus\Core\Database::isReady()) {
    render_setup_screen(
        'Nexus em preparacao',
        'O CMS esta carregado, mas o MySQL do XAMPP nao esta ativo.',
        [
            'Banco: ' . setting('database.host', '127.0.0.1') . ':' . setting('database.port', 3306),
            'Base: ' . setting('database.name', 'nexus'),
            'Erro: ' . (\Nexus\Core\Database::error() ?? 'conexao indisponivel'),
        ]
    );
}

require base_path('nx-user/index.php');
