<?php

namespace Nexus\Core;

class Plugins
{
    /**
     * @var array<string, array<int, array{priority:int, callback:callable}>>
     */
    private static array $regions = [];
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        self::$booted = true;

        if (!is_installed()) {
            return;
        }

        $active = setting('plugins.active', []);
        if (!is_array($active)) {
            return;
        }

        foreach (array_values(array_filter(array_map('trim', $active))) as $plugin) {
            self::loadPlugin($plugin);
        }
    }

    private static function loadPlugin(string $plugin): void
    {
        $path = base_path('nx-user/plugins/' . $plugin . '/plugin.php');
        if (is_file($path)) {
            require_once $path;
        }
    }

    public static function registerRegion(string $region, callable $callback, int $priority = 10): void
    {
        self::$regions[$region][] = [
            'priority' => $priority,
            'callback' => $callback,
        ];
    }

    public static function renderRegion(string $region, array $context = []): string
    {
        if (!self::$booted) {
            self::boot();
        }

        $callbacks = self::$regions[$region] ?? [];
        if ($callbacks === []) {
            return '';
        }

        usort(
            $callbacks,
            static fn(array $left, array $right): int => $left['priority'] <=> $right['priority']
        );

        $output = '';
        foreach ($callbacks as $item) {
            ob_start();
            $result = ($item['callback'])($context, $region);
            $buffer = (string) ob_get_clean();

            if (is_string($result)) {
                $output .= $result;
            } elseif ($result !== null) {
                $output .= (string) $result;
            }

            if ($buffer !== '') {
                $output .= $buffer;
            }
        }

        return $output;
    }

    public static function regions(): array
    {
        return array_keys(self::$regions);
    }

    public static function regionCatalog(): array
    {
        return [
            'dashboard.topbar.right' => 'Acoes no topo do painel',
            'dashboard.sidebar.header' => 'Topo da barra lateral',
            'dashboard.sidebar.menu.after' => 'Depois do menu lateral',
            'dashboard.sidebar.footer' => 'Rodape da barra lateral',
            'dashboard.hero.after' => 'Depois do destaque do painel',
            'dashboard.stats.after' => 'Depois dos cards de resumo',
            'dashboard.quick_actions.after' => 'Depois dos atalhos rapidos',
            'dashboard.right_panel.after' => 'Depois do painel lateral direito',
            'admin.layout.head.before' => 'Antes do head do layout admin',
            'admin.layout.head.after' => 'Depois do head do layout admin',
            'admin.layout.body.before' => 'Antes do body do layout admin',
            'admin.layout.body.after' => 'Depois do body do layout admin',
            'admin.layout.page.before' => 'Antes do conteudo principal do layout admin',
            'admin.layout.page.after' => 'Depois do conteudo principal do layout admin',
            'admin.layout.sidebar.before' => 'Antes da sidebar do layout admin',
            'admin.layout.sidebar.after_menu' => 'Depois do menu da sidebar do layout admin',
            'admin.layout.sidebar.after' => 'Depois da sidebar do layout admin',
            'admin.layout.scripts.after' => 'Depois dos scripts do layout admin',
            'page.sidebar.left' => 'Sidebar esquerda da pagina',
            'page.content.before' => 'Antes do conteudo da pagina',
            'page.content.after' => 'Depois do conteudo da pagina',
            'editor.toolbar.after' => 'Depois da barra do editor',
            'editor.sidebar' => 'Barra lateral do editor',
            'editor.below_content' => 'Abaixo do conteudo do editor',
            'editor.after_content' => 'Depois do conteudo do editor',
            'pages.editor.before' => 'Antes do editor de paginas',
            'pages.editor.top.before' => 'Antes do topo do editor de paginas',
            'pages.editor.top.after' => 'Depois do topo do editor de paginas',
            'pages.editor.content.before' => 'Antes do conteudo do editor de paginas',
            'pages.editor.content.after' => 'Depois do conteudo do editor de paginas',
            'pages.editor.sidebar.before' => 'Antes da sidebar do editor de paginas',
            'pages.editor.sidebar' => 'Sidebar do editor de paginas',
            'pages.editor.sidebar.after' => 'Depois da sidebar do editor de paginas',
            'pages.editor.below_content' => 'Abaixo do conteudo do editor de paginas',
            'pages.editor.after_content' => 'Depois do editor de paginas',
            'pages.builder.before' => 'Antes do builder de paginas',
            'pages.builder.toolbar.before' => 'Antes da barra do builder de paginas',
            'pages.builder.toolbar.after' => 'Depois da barra do builder de paginas',
            'pages.builder.canvas.before' => 'Antes do canvas do builder de paginas',
            'pages.builder.canvas.after' => 'Depois do canvas do builder de paginas',
            'pages.builder.sidebar.before' => 'Antes da sidebar do builder de paginas',
            'pages.builder.sidebar.after' => 'Depois da sidebar do builder de paginas',
            'pages.builder.after' => 'Depois do builder de paginas',
            'pages.list.toolbar' => 'Barra de acoes da lista de paginas',
            'pages.list.after' => 'Depois da lista de paginas',
            'pages.table.header.after' => 'Depois do cabecalho da tabela de paginas',
            'pages.table.toolbar.before' => 'Antes da toolbar da tabela de paginas',
            'pages.table.toolbar.filters' => 'Filtros da toolbar da tabela de paginas',
            'pages.table.toolbar.after' => 'Depois da toolbar da tabela de paginas',
            'pages.table.content.before' => 'Antes do conteudo da tabela de paginas',
            'pages.table.principal.before' => 'Antes da area principal da tabela de paginas',
            'pages.table.principal.after' => 'Depois da area principal da tabela de paginas',
            'pages.table.sidebar.before' => 'Antes da sidebar da tabela de paginas',
            'pages.table.sidebar.after' => 'Depois da sidebar da tabela de paginas',
            'pages.table.content.after' => 'Depois do conteudo da tabela de paginas',
            'posts.list.toolbar' => 'Barra de acoes da lista de posts',
            'posts.list.after' => 'Depois da lista de posts',
            'templates.list.toolbar' => 'Barra de acoes da lista de modelos',
            'templates.list.after' => 'Depois da lista de modelos',
            'menu.editor.sidebar' => 'Sidebar do editor de menus',
            'settings.sidebar' => 'Sidebar de configuracoes',
            'settings.after_content' => 'Depois das configuracoes',
            'plugins.screen.header' => 'Topo da tela de plugins',
            'plugins.screen.after_cards' => 'Depois dos cards de plugins',
        ];
    }
}

if (!function_exists('nexus_register_region')) {
    function nexus_register_region(string $region, callable $callback, int $priority = 10): void
    {
        Plugins::registerRegion($region, $callback, $priority);
    }
}

if (!function_exists('nexus_render_region')) {
    function nexus_render_region(string $region, array $context = []): string
    {
        return Plugins::renderRegion($region, $context);
    }
}

if (!function_exists('nexus_registered_regions')) {
    function nexus_registered_regions(): array
    {
        return Plugins::regions();
    }
}

if (!function_exists('nexus_region_catalog')) {
    function nexus_region_catalog(): array
    {
        return Plugins::regionCatalog();
    }
}
