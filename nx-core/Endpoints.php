<?php

namespace Nexus\Core;

class Endpoints
{
    /**
     * @return array<int, array<string, mixed>>
     */
    private static function definitions(): array
    {
        $apiPrefix = '/' . trim(setting('api.prefix', 'api/v1'), '/');
        $apiName = trim((string) setting('api.name', 'nx-json'), '/');
        $apiJsonPath = $apiPrefix . '/' . $apiName;

        return [
            [
                'id' => 'ui.theme.toggle',
                'label' => 'Alternar tema',
                'group' => 'ui',
                'method' => 'GET',
                'paths' => ['/theme'],
                'description' => 'Grava o tema escolhido no cookie e redireciona para a origem.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function (): void {
                    $mode = $_GET['mode'] ?? 'dark';
                    if (!in_array($mode, ['dark', 'light'], true)) {
                        $mode = 'dark';
                    }

                    setcookie('nexus_theme', $mode, [
                        'expires' => time() + 60 * 60 * 24 * 365,
                        'path' => site_cookie_path(),
                        'secure' => false,
                        'httponly' => false,
                        'samesite' => 'Lax',
                    ]);

                    redirect_to($_GET['redirect'] ?? '/');
                },
            ],
            [
                'id' => 'legacy.admin.root',
                'label' => 'Alias legado do admin',
                'group' => 'redirect',
                'method' => 'GET',
                'paths' => ['/nx-admin', '/nx-admin/index.php'],
                'description' => 'Compatibilidade com o antigo caminho do admin.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function (): void {
                    redirect_to('/dash');
                },
            ],
            [
                'id' => 'legacy.admin.login',
                'label' => 'Alias legado do login',
                'group' => 'redirect',
                'method' => 'GET',
                'paths' => ['/nx-admin/login'],
                'description' => 'Compatibilidade com o antigo login do admin.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function (): void {
                    redirect_to('/dash/login');
                },
            ],
            [
                'id' => 'legacy.admin.logout',
                'label' => 'Alias legado do logout',
                'group' => 'redirect',
                'method' => 'GET',
                'paths' => ['/nx-admin/logout'],
                'description' => 'Compatibilidade com o antigo logout do admin.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function (): void {
                    redirect_to('/dash/logout');
                },
            ],
            [
                'id' => 'install.screen',
                'label' => 'Instalador',
                'group' => 'install',
                'method' => ['GET', 'POST'],
                'paths' => ['/install'],
                'description' => 'Wizard inicial para configurar site, banco e conta administrativa.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function (): void {
                    require base_path('install/index.php');
                    exit;
                },
            ],
            [
                'id' => 'api.status',
                'label' => 'Status da API',
                'group' => 'api',
                'method' => 'GET',
                'paths' => [$apiPrefix . '/status', $apiJsonPath . '/status'],
                'description' => 'Retorna se o sistema está instalado e o estado básico da aplicação.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function () use ($apiName): void {
                    json_response([
                        'ok' => true,
                        'installed' => is_installed(),
                        'name' => setting('app.name', 'Nexus'),
                        'version' => setting('app.version', '0.1.0'),
                        'api' => $apiName,
                        'time' => date(DATE_ATOM),
                    ]);
                },
            ],
            [
                'id' => 'api.bootstrap',
                'label' => 'Bootstrap da API',
                'group' => 'api',
                'method' => 'GET',
                'paths' => [$apiPrefix . '/bootstrap', $apiJsonPath],
                'description' => 'Entrega os dados iniciais da interface, autenticação, plugins e uploads.',
                'public' => true,
                'preinstall' => true,
                'requires_db' => false,
                'handler' => static function () use ($apiName): void {
                    json_response([
                        'ok' => true,
                        'installed' => is_installed(),
                        'database' => [
                            'ready' => Database::isReady(),
                            'error' => Database::error(),
                        ],
                        'app' => setting('app'),
                        'auth' => [
                            'logged_in' => Auth::check(),
                            'user' => Auth::user(),
                        ],
                        'permissions' => setting('permissions'),
                        'plugins' => [
                            'active' => setting('plugins.active', []),
                            'regions' => setting('plugins.regions', []),
                            'catalog' => nexus_region_catalog(),
                            'loaded' => nexus_registered_regions(),
                        ],
                        'uploads' => [
                            'base_dir' => setting('uploads.base_dir'),
                            'current_month_dir' => Upload::monthUrlPath(),
                        ],
                        'api' => $apiName,
                    ]);
                },
            ],
            [
                'id' => 'dash.login',
                'label' => 'Login do admin',
                'group' => 'admin',
                'method' => ['GET', 'POST'],
                'paths' => ['/dash/login'],
                'description' => 'Tela de login do painel administrativo.',
                'public' => true,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/login.php');
                    exit;
                },
            ],
            [
                'id' => 'dash.logout',
                'label' => 'Logout do admin',
                'group' => 'admin',
                'method' => 'GET',
                'paths' => ['/dash/logout'],
                'description' => 'Encerra a sessão administrativa e retorna para o login.',
                'public' => true,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/logout.php');
                    exit;
                },
            ],
            [
                'id' => 'dash.settings',
                'label' => 'Configuracoes globais',
                'group' => 'admin',
                'method' => ['GET', 'POST'],
                'paths' => ['/dash/settings'],
                'description' => 'Tela para ajustar defaults globais do Nexus.',
                'public' => false,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/settings.php');
                    exit;
                },
            ],
            [
                'id' => 'page.screen',
                'label' => 'Pages canonical',
                'group' => 'admin',
                'method' => ['GET', 'POST'],
                'paths' => ['/page', '/page/new', '/page/edit/{id}', '/page/delete/{id}', '/page/duplicate/{id}'],
                'pattern' => '#^/page(?:/(new|edit|delete|duplicate)(?:/([0-9]+))?)?$#',
                'description' => 'Tela canônica de páginas em /page?type=page.',
                'public' => false,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/pages.php');
                    exit;
                },
            ],
            [
                'id' => 'dash.pages',
                'label' => 'Legacy pages alias',
                'group' => 'admin',
                'method' => ['GET', 'POST'],
                'paths' => ['/dash/pages', '/dash/pages/new', '/dash/pages/edit/{id}', '/dash/pages/delete/{id}', '/dash/pages/duplicate/{id}'],
                'pattern' => '#^/dash/pages(?:/(new|edit|delete|duplicate)(?:/([0-9]+))?)?$#',
                'description' => 'Alias legado da tela de páginas para compatibilidade.',
                'public' => false,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/pages.php');
                    exit;
                },
            ],
            [
                'id' => 'dash.folders',
                'label' => 'Alias de pastas internas',
                'group' => 'admin',
                'method' => ['GET', 'POST'],
                'paths' => ['/dash/folders', '/dash/folders/new', '/dash/folders/edit/{id}', '/dash/folders/delete/{id}'],
                'pattern' => '#^/dash/folders(?:/(new|edit|delete)(?:/([0-9]+))?)?$#',
                'description' => 'Alias interno que redireciona o fluxo de pastas para a área de páginas.',
                'public' => false,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    redirect_to(site_path('/page?type=page'));
                    exit;
                },
            ],
            [
                'id' => 'dash.overview',
                'label' => 'Visão geral do painel',
                'group' => 'admin',
                'method' => 'GET',
                'paths' => ['/dash', '/dash/index.php'],
                'description' => 'Dashboard principal com cards, atalhos e API.',
                'public' => false,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-admin/index.php');
                    exit;
                },
            ],
            [
                'id' => 'docs.icons',
                'label' => 'nx-icons',
                'group' => 'docs',
                'method' => 'GET',
                'paths' => ['/nx-icons'],
                'description' => 'Página de referência com a lista de ícones e endpoints disponíveis.',
                'public' => true,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-icons.php');
                    exit;
                },
            ],
            [
                'id' => 'public.page',
                'label' => 'Renderizador público',
                'group' => 'public',
                'method' => 'GET',
                'paths' => ['/', '/{slug}'],
                'pattern' => '#^/(?!api(?:/|$)|dash(?:/|$)|install(?:/|$)|theme$|nx-icons(?:/|$)|nx-admin(?:/|$)).*$#',
                'description' => 'Entrega páginas públicas e o home do site pela mesma camada de renderização.',
                'public' => true,
                'preinstall' => false,
                'requires_db' => true,
                'handler' => static function (): void {
                    require base_path('nx-user/index.php');
                    exit;
                },
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function catalog(): array
    {
        return array_map(
            static function (array $route): array {
                unset($route['handler']);

                return $route;
            },
            self::definitions()
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function catalogWithHandlers(): array
    {
        return self::definitions();
    }

    /**
     * @param array<string, mixed> $route
     */
    public static function matches(array $route, string $path): bool
    {
        if (isset($route['pattern']) && is_string($route['pattern']) && $route['pattern'] !== '') {
            return preg_match($route['pattern'], $path) === 1;
        }

        $paths = $route['paths'] ?? [];
        if (!is_array($paths)) {
            return false;
        }

        return in_array($path, $paths, true);
    }

    public static function dispatch(string $path, string $method): bool
    {
        foreach (self::definitions() as $route) {
            if (!self::methodMatches($route['method'] ?? 'GET', $method)) {
                continue;
            }

            if (!self::matches($route, $path)) {
                continue;
            }

            if (!is_installed() && empty($route['preinstall'])) {
                redirect_to('/install/');
            }

            if (!empty($route['requires_db']) && !Database::isReady()) {
                render_setup_screen(
                    'Nexus em preparacao',
                    'O CMS esta carregado, mas o MySQL do XAMPP nao esta ativo.',
                    [
                        'Banco: ' . setting('database.host', '127.0.0.1') . ':' . setting('database.port', 3306),
                        'Base: ' . setting('database.name', 'nexus'),
                        'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
                    ]
                );
            }

            if (empty($route['public'])) {
                Auth::requireLogin();
            }

            $handler = $route['handler'] ?? null;
            if (is_callable($handler)) {
                $handler();
            }

            return true;
        }

        return false;
    }

    /**
     * @param string|array<int, string> $routeMethods
     */
    private static function methodMatches(string|array $routeMethods, string $method): bool
    {
        $routeMethods = array_map('strtoupper', (array) $routeMethods);

        return in_array(strtoupper($method), $routeMethods, true);
    }
}

if (!function_exists('nexus_endpoint_catalog')) {
    function nexus_endpoint_catalog(): array
    {
        return Endpoints::catalog();
    }
}

if (!function_exists('nexus_dispatch_route')) {
    function nexus_dispatch_route(string $path, string $method = 'GET'): bool
    {
        return Endpoints::dispatch($path, $method);
    }
}
