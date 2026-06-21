<?php

namespace Nexus\Admin;

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

use Nexus\Admin\Componentes\Layout;
use Nexus\Admin\Componentes\Editor;
use Nexus\Core\Auth;
use Nexus\Core\Components\Header;
use Nexus\Core\Components\Icons;
use Nexus\Core\Components\Screen;
use Nexus\Core\Components\Table;
use Nexus\Core\Database;
use Nexus\Core\Folders;
use Nexus\Core\Pages as CorePages;
use Nexus\Core\Upload;

class Pages
{
    public static function render(): void
    {
        if (!is_installed()) {
            redirect_to('/install');
        }

        if (!Database::isReady()) {
            render_setup_screen(
                'Nexus ainda nao esta pronto',
                'Inicie o MySQL do XAMPP para habilitar a area de paginas.',
                [
                    'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
                ]
            );
        }

        Auth::requireLogin();

        $theme = theme_mode();
        $user = Auth::user();
        $displayName = (string) ($user['name'] ?? 'admin');
        $siteName = setting('app.name', 'Nexus');
        $hostName = parse_url(setting('app.url', current_site_url()), PHP_URL_HOST) ?: 'site local';
        $apiName = trim((string) setting('api.name', 'nx-json'), '/');
        $apiVersion = preg_replace('#^api/#', '', trim(setting('api.prefix', 'api/v1'), '/'));
        $apiVersion = $apiVersion !== '' ? $apiVersion : 'v1';
        $apiBaseUrl = rtrim(current_site_url(), '/') . '/' . $apiVersion . '/' . $apiName;

        $requestPath = request_path();
        $pathParts = array_values(array_filter(explode('/', trim($requestPath, '/'))));
        $isCanonicalPageRoute = ($pathParts[0] ?? '') === 'page';
        $routeOffset = $isCanonicalPageRoute ? 1 : 2;
        $section = $pathParts[$routeOffset] ?? 'list';
        $pageId = null;
        $isEditor = false;

        if ($section === 'new') {
            $isEditor = true;
        } elseif (in_array($section, ['edit', 'delete', 'duplicate'], true)) {
            $pageId = isset($pathParts[$routeOffset + 1]) ? max(0, (int) $pathParts[$routeOffset + 1]) : 0;
            $isEditor = $section === 'edit';
        }

        $pagesUrl = static function (string $suffix = '', array $query = []): string {
            $query = array_merge(['type' => 'page'], $query);
            $queryString = http_build_query($query);

            return site_path('/page' . $suffix . ($queryString !== '' ? '?' . $queryString : ''));
        };

        if ($section === 'delete' && is_post() && $pageId > 0) {
            CorePages::delete($pageId);
            redirect_to($pagesUrl('', ['deleted' => 1]));
        }

        if ($section === 'duplicate' && is_post() && $pageId > 0) {
            $source = CorePages::findById($pageId);
            if ($source !== null) {
                $savedId = CorePages::save([
                    'title' => trim((string) ($source['title'] ?? 'Pagina')) . ' - copia',
                    'slug' => (string) ($source['slug'] ?? ''),
                    'folder_id' => $source['folder_id'] ?? null,
                    'body' => $source['body'] ?? '',
                    'status' => $source['status'] ?? 'draft',
                    'content_mode' => $source['content_mode'] ?? 'text',
                    'page_layout' => $source['page_layout'] ?? 'full',
                    'created_by' => $user['id'] ?? null,
                ]);

                redirect_to($pagesUrl('/edit/' . $savedId, ['duplicated' => 1]));
            }

            redirect_to($pagesUrl());
        }

        $page = $pageId ? CorePages::findById($pageId) : null;
        if ($isEditor && $section === 'edit' && $page === null) {
            redirect_to($pagesUrl());
        }

        $requestedFolderId = isset($_GET['folder_id']) ? max(0, (int) $_GET['folder_id']) : 0;
        $form = [
            'title' => $page['title'] ?? '',
            'slug' => $page['slug'] ?? '',
            'folder_id' => $page['folder_id'] ?? ($requestedFolderId > 0 ? $requestedFolderId : ''),
            'parent_id' => $page['parent_id'] ?? '',
            'body' => $page['body'] ?? '',
            'excerpt' => $page['excerpt'] ?? '',
            'featured_image' => $page['featured_image'] ?? '',
            'seo_title' => $page['seo_title'] ?? '',
            'seo_description' => $page['seo_description'] ?? '',
            'discussion_status' => $page['discussion_status'] ?? 'closed',
            'status' => $page['status'] ?? 'draft',
            'content_mode' => $page['content_mode'] ?? ($pageId > 0 ? 'text' : 'builder'),
            'page_layout' => $page['page_layout'] ?? 'full',
        ];

        $error = null;
        $notice = null;
        $bulkNotice = null;
        $folderNotice = null;
        $folderError = null;

        if (is_post() && $isEditor && (string) ($_POST['action'] ?? '') === 'builder_upload_background') {
            try {
                $uploaded = Upload::storeUploadedFile($_FILES['file'] ?? [], 'builder-background');
                json_response([
                    'ok' => true,
                    'url' => $uploaded['url'],
                    'path' => $uploaded['relative_path'],
                    'filename' => $uploaded['filename'],
                ]);
            } catch (\Throwable $exception) {
                json_response([
                    'ok' => false,
                    'message' => $exception->getMessage(),
                ], 422);
            }
        }

        if (is_post() && $isEditor) {
            $form = [
                'title' => trim((string) ($_POST['title'] ?? '')),
                'slug' => trim((string) ($_POST['slug'] ?? '')),
                'folder_id' => (int) ($_POST['folder_id'] ?? 0) > 0 ? (int) $_POST['folder_id'] : '',
                'parent_id' => (int) ($_POST['parent_id'] ?? 0) > 0 ? (int) $_POST['parent_id'] : '',
                'body' => (string) ($_POST['body'] ?? ''),
                'excerpt' => trim((string) ($_POST['excerpt'] ?? '')),
                'featured_image' => trim((string) ($_POST['featured_image'] ?? '')),
                'seo_title' => trim((string) ($_POST['seo_title'] ?? '')),
                'seo_description' => trim((string) ($_POST['seo_description'] ?? '')),
                'discussion_status' => in_array(($_POST['discussion_status'] ?? 'closed'), ['open', 'closed'], true) ? (string) $_POST['discussion_status'] : 'closed',
                'status' => in_array(($_POST['status'] ?? 'draft'), ['draft', 'published'], true) ? (string) $_POST['status'] : 'draft',
                'content_mode' => in_array(($_POST['content_mode'] ?? ($pageId > 0 ? 'text' : 'builder')), ['text', 'builder'], true) ? (string) $_POST['content_mode'] : ($pageId > 0 ? 'text' : 'builder'),
                'page_layout' => in_array(($_POST['page_layout'] ?? 'full'), ['full', 'sidebar_left'], true) ? (string) $_POST['page_layout'] : 'full',
            ];
            $isAutosaveRequest = (string) ($_POST['autosave'] ?? '') === '1'
                || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
                || str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');

            $saveTitle = $form['title'] !== '' ? $form['title'] : ($isAutosaveRequest ? nx__('Nova pagina') : '');

            if ($saveTitle === '') {
                $error = 'Preencha o titulo da pagina.';
            } else {
                $savedId = CorePages::save([
                    'title' => $saveTitle,
                    'slug' => $form['slug'],
                    'folder_id' => $form['folder_id'] ?: null,
                    'parent_id' => $form['parent_id'] ?: null,
                    'body' => $form['body'],
                    'excerpt' => $form['excerpt'],
                    'featured_image' => $form['featured_image'],
                    'seo_title' => $form['seo_title'],
                    'seo_description' => $form['seo_description'],
                    'discussion_status' => $form['discussion_status'],
                    'status' => $form['status'],
                    'content_mode' => $form['content_mode'],
                    'page_layout' => $form['page_layout'],
                    'created_by' => $user['id'] ?? null,
                ], $pageId ?: null);

                if ($isAutosaveRequest) {
                    $savedPage = CorePages::findById($savedId);
                    $previewUrl = site_path('/?p=' . $savedId);
                    $editUrl = $pagesUrl('/edit/' . $savedId);

                    json_response([
                        'ok' => true,
                        'page_id' => $savedId,
                        'edit_url' => $editUrl,
                        'preview_url' => $previewUrl,
                        'status' => (string) ($savedPage['status'] ?? $form['status']),
                        'status_label' => (string) ($savedPage['status'] ?? $form['status']) === 'published'
                            ? nx__('Publicado')
                            : ((string) ($savedPage['status'] ?? $form['status']) === 'scheduled'
                                ? nx__('Agendado')
                                : nx__('Rascunho')),
                    ]);
                }

                redirect_to($pagesUrl('/edit/' . $savedId, ['saved' => 1]));
            }
        }

        if (isset($_GET['saved'])) {
            $notice = 'Pagina salva com sucesso.';
        }

        if (isset($_GET['duplicated'])) {
            $notice = 'Pagina duplicada com sucesso.';
        }

        if (isset($_GET['bulk_notice'])) {
            $bulkNotice = (string) $_GET['bulk_notice'];
        }

        if (is_post() && (string) ($_POST['action'] ?? '') === 'bulk_pages') {
            $bulkAction = (string) ($_POST['bulk_action'] ?? '');
            $selectedIds = array_values(array_filter(array_map('intval', (array) ($_POST['selected'] ?? [])), static fn(int $id): bool => $id > 0));
            $returnQuery = [];
            $returnSearch = trim((string) ($_POST['return_q'] ?? ''));
            $returnFolder = trim((string) ($_POST['return_folder'] ?? ''));
            $returnPaged = max(1, (int) ($_POST['return_paged'] ?? 1));

            if ($returnSearch !== '') {
                $returnQuery['q'] = $returnSearch;
            }

            if ($returnFolder !== '') {
                $returnQuery['folder'] = $returnFolder;
            }

            if ($returnPaged > 1) {
                $returnQuery['paged'] = (string) $returnPaged;
            }

            $bulkRedirect = static function (string $message) use ($returnQuery, $pagesUrl): void {
                $query = $returnQuery;
                $query['bulk_notice'] = $message;
                redirect_to($pagesUrl('', $query));
            };

            if ($selectedIds === []) {
                $bulkRedirect('Selecione ao menos uma pagina.');
            }

            if ($bulkAction === 'delete') {
                foreach ($selectedIds as $selectedId) {
                    CorePages::delete($selectedId);
                }

                $bulkRedirect('Paginas excluidas com sucesso.');
            }

            if ($bulkAction === 'duplicate') {
                foreach ($selectedIds as $selectedId) {
                    $source = CorePages::findById($selectedId);
                    if ($source === null) {
                        continue;
                    }

                    CorePages::save([
                        'title' => trim((string) ($source['title'] ?? 'Pagina')) . ' - copia',
                        'slug' => (string) ($source['slug'] ?? ''),
                        'folder_id' => $source['folder_id'] ?? null,
                        'parent_id' => $source['parent_id'] ?? null,
                        'body' => $source['body'] ?? '',
                        'excerpt' => $source['excerpt'] ?? '',
                        'featured_image' => $source['featured_image'] ?? '',
                        'seo_title' => $source['seo_title'] ?? '',
                        'seo_description' => $source['seo_description'] ?? '',
                        'discussion_status' => $source['discussion_status'] ?? 'closed',
                        'status' => $source['status'] ?? 'draft',
                        'content_mode' => $source['content_mode'] ?? 'text',
                        'page_layout' => $source['page_layout'] ?? 'full',
                        'created_by' => $user['id'] ?? null,
                    ]);
                }

                $bulkRedirect('Paginas duplicadas com sucesso.');
            }

            $bulkRedirect('Selecione uma acao em massa.');
        }

        if (is_post() && (string) ($_POST['action'] ?? '') === 'save_folder') {
            $folderName = trim((string) ($_POST['name'] ?? ''));
            $folderSlug = trim((string) ($_POST['slug'] ?? ''));
            $folderParentId = isset($_POST['parent_id']) && (int) $_POST['parent_id'] > 0 ? (int) $_POST['parent_id'] : null;

            if ($folderName === '') {
                $folderError = 'Preencha o nome da pasta.';
            } else {
                Folders::save([
                    'name' => $folderName,
                    'slug' => $folderSlug,
                    'parent_id' => $folderParentId,
                    'scope' => 'content',
                    'created_by' => $user['id'] ?? null,
                ]);

                $returnQuery = [];
                foreach (['q', 'folder', 'paged'] as $key) {
                    $value = trim((string) ($_GET[$key] ?? ''));
                    if ($value !== '') {
                        $returnQuery[$key] = $value;
                    }
                }
                $returnQuery['folder_saved'] = 1;

                redirect_to($pagesUrl('', $returnQuery));
            }
        }

        if (isset($_GET['folder_saved'])) {
            $folderNotice = 'Pasta criada com sucesso.';
        }

        $folderFilterInput = trim((string) ($_GET['folder'] ?? ''));
        $folderFilter = null;
        if ($folderFilterInput === 'root') {
            $folderFilter = 'root';
        } elseif ($folderFilterInput !== '' && ctype_digit($folderFilterInput) && (int) $folderFilterInput > 0) {
            $folderFilter = $folderFilterInput;
        }

        $searchQuery = trim((string) ($_GET['q'] ?? ''));
        $currentPage = max(1, (int) ($_GET['paged'] ?? 1));
        $perPage = 8;
        $listing = CorePages::paginate($searchQuery, $currentPage, $perPage, $folderFilter);
        $pages = $listing['items'];
        $filteredPageCount = $listing['total'];
        $currentPage = $listing['page'];
        $totalPages = $listing['total_pages'];
        $searchValue = $listing['search'];
        $searchApplied = $listing['search_active'];

        $folderOptions = Folders::options('content');
        $pageCount = CorePages::count();

        $tableConfig = [
            'screen' => 'pages',
            'toolbar' => [
                'bulk_actions' => [
                    'enabled' => true,
                    'label' => nx__('Bulk actions'),
                    'button_label' => nx__('Aplicar'),
                    'form_id' => 'pages-table-form',
                    'options' => [
                        ['value' => '', 'label' => nx__('Acoes em massa')],
                        ['value' => 'delete', 'label' => nx__('Excluir')],
                        ['value' => 'duplicate', 'label' => nx__('Duplicar')],
                    ],
                ],
                'search' => [
                    'enabled' => true,
                    'action' => $pagesUrl(),
                    'value' => $searchValue,
                    'placeholder' => nx__('Pesquisar paginas'),
                    'minlength' => 3,
                    'name' => 'q',
                    'folder_filter' => $folderFilter,
                    'type' => 'page',
                ],
            ],
            'folders' => [
                'filter' => $folderFilter,
            ],
            'content' => [
                'folder_error' => $folderError,
                'folder_notice' => $folderNotice,
                'notice' => $notice,
                'items' => $pages,
                'page_count' => $filteredPageCount,
                'per_page' => $perPage,
                'current_page' => $currentPage,
                'total_pages' => $totalPages,
                'search_value' => $searchValue,
                'search_active' => $searchApplied,
                'folder_filter' => $folderFilter,
                'pages_url' => $pagesUrl,
            ],
            'context' => [
                'pages_url' => $pagesUrl,
                'folder_filter' => $folderFilter,
            ],
        ];

        $newPageTopAction = '<a class="hero-cta" href="' . nx_esc_url($pagesUrl('/new')) . '"><span>' . nx_esc_html__('Nova pagina') . '</span>' . Icons::markup('plus') . '</a>';

        if ($isEditor) {
            self::renderEditor([
                'site_name' => $siteName,
                'host_name' => $hostName,
                'display_name' => $displayName,
                'page_title' => nx__('Paginas / Editor') . ' - Nexus',
                'page_count' => $pageCount,
                'api_version' => $apiVersion,
                'api_name' => $apiName,
                'api_base_url' => $apiBaseUrl,
                'pages_url' => $pagesUrl,
                'page_id' => $pageId,
                'page' => $page,
                'form' => $form,
                'error' => $error,
                'notice' => $notice,
                'bulk_notice' => $bulkNotice,
                'folder_notice' => $folderNotice,
                'folder_error' => $folderError,
                'folder_options' => $folderOptions,
                'request_path' => $requestPath,
                'theme_toggle_redirect' => $pageId ? $pagesUrl('/edit/' . $pageId) : $pagesUrl('/new'),
            ]);

            return;
        }

        self::renderList([
            'site_name' => $siteName,
            'host_name' => $hostName,
            'display_name' => $displayName,
            'api_version' => $apiVersion,
            'api_name' => $apiName,
            'api_base_url' => $apiBaseUrl,
            'page_count' => $pageCount,
            'pages_url' => $pagesUrl,
            'table_config' => $tableConfig,
            'new_page_top_action' => $newPageTopAction,
            'deleted' => isset($_GET['deleted']),
            'saved' => isset($_GET['saved']),
            'duplicated' => isset($_GET['duplicated']),
            'notice' => $notice,
            'bulk_notice' => $bulkNotice,
            'folder_notice' => $folderNotice,
            'folder_error' => $folderError,
        ]);
    }

    /**
     * @param array<string, mixed> $state
     */
    private static function renderEditor(array $state): void
    {
        $pagesUrl = $state['pages_url'] ?? null;
        $backUrl = is_callable($pagesUrl) ? (string) $pagesUrl() : (string) ($state['back_url'] ?? site_path('/page?type=page'));
        $page = is_array($state['page'] ?? null) ? (array) $state['page'] : [];
        $form = is_array($state['form'] ?? null) ? (array) $state['form'] : [];
        $pageId = (int) ($state['page_id'] ?? 0);
        $statusValue = (string) ($page['status'] ?? $form['status'] ?? 'draft');
        $statusLabel = match ($statusValue) {
            'published' => nx__('Publicado'),
            'scheduled' => nx__('Agendado'),
            default => nx__('Rascunho'),
        };
        $statusClass = match ($statusValue) {
            'published' => 'is-published',
            'scheduled' => 'is-scheduled',
            default => 'is-draft',
        };
        $contentMode = (string) ($form['content_mode'] ?? 'text');
        if (!in_array($contentMode, ['text', 'builder'], true)) {
            $contentMode = 'text';
        }

        $deviceIcons = theme_is_dark()
            ? [
                'desktop' => 'desktop',
                'notebook' => 'notebook',
                'tablet' => 'tablet',
                'cell' => 'mobile',
            ]
            : [
                'desktop' => 'desktop-outline',
                'notebook' => 'notebook-outline',
                'tablet' => 'tablet-outline',
                'cell' => 'mobile-outline',
            ];

        $topActionsCenter = implode('', [
            '<div class="editor-preview-switch" role="group" aria-label="' . nx_esc_attr__('Dispositivos') . '">',
            '<button class="editor-preview-button is-active" type="button" data-editor-preview-device="desktop" aria-pressed="true" aria-label="' . nx_esc_attr__('Desktop 1920') . '" title="' . nx_esc_attr__('Desktop 1920') . '">' . Icons::markup($deviceIcons['desktop']) . '</button>',
            '<button class="editor-preview-button" type="button" data-editor-preview-device="notebook" aria-pressed="false" aria-label="' . nx_esc_attr__('Notebook 1366') . '" title="' . nx_esc_attr__('Notebook 1366') . '">' . Icons::markup($deviceIcons['notebook']) . '</button>',
            '<button class="editor-preview-button" type="button" data-editor-preview-device="tablet" aria-pressed="false" aria-label="' . nx_esc_attr__('Tablet 768') . '" title="' . nx_esc_attr__('Tablet 768') . '">' . Icons::markup($deviceIcons['tablet']) . '</button>',
            '<button class="editor-preview-button" type="button" data-editor-preview-device="cell" aria-pressed="false" aria-label="' . nx_esc_attr__('Celular 550') . '" title="' . nx_esc_attr__('Celular 550') . '">' . Icons::markup($deviceIcons['cell']) . '</button>',
            '</div>',
            '<div class="editor-mode-switch editor-mode-switch--top" role="group" aria-label="' . nx_esc_attr__('Modo do editor') . '" data-editor-mode-switch>',
            '<button class="editor-mode-pill' . ($contentMode === 'text' ? ' is-active' : '') . '" type="button" data-editor-mode-toggle="text" aria-pressed="' . ($contentMode === 'text' ? 'true' : 'false') . '">' . nx_esc_html__('Texto') . '</button>',
            '<button class="editor-mode-pill' . ($contentMode === 'builder' ? ' is-active' : '') . '" type="button" data-editor-mode-toggle="builder" aria-pressed="' . ($contentMode === 'builder' ? 'true' : 'false') . '">' . nx_esc_html__('Page builder') . '</button>',
            '</div>',
        ]);

        $topActionsLeft = '<span class="editor-status-pill ' . nx_esc_attr($statusClass) . '" data-editor-status-pill>' . nx_esc_html($statusLabel) . '</span>';
        $topActions = '';
        if ($pageId > 0) {
            $topActions .= '<a class="top-link" data-editor-preview-link href="' . nx_esc_url(site_path('/?p=' . $pageId)) . '" target="_blank" rel="noopener noreferrer" aria-label="' . nx_esc_attr__('Ver agora') . '" title="' . nx_esc_attr__('Ver agora') . '">' . Icons::markup('external-link') . '</a>';
        } else {
            $topActions .= '<span class="top-link is-disabled" data-editor-preview-link aria-hidden="true" title="' . nx_esc_attr__('Ver agora') . '">' . Icons::markup('external-link') . '</span>';
        }
        $topActions .= '<button class="btn primary" type="submit" form="editor-form" data-editor-save-button>' . Icons::markup('save') . '<span>' . nx_esc_html__('Salvar pagina') . '</span></button>';

        Layout::render([
            'site_name' => (string) ($state['site_name'] ?? 'Nexus'),
            'host_name' => (string) ($state['host_name'] ?? 'site local'),
            'display_name' => (string) ($state['display_name'] ?? 'admin'),
            'page_title' => (string) ($state['page_title'] ?? 'Nexus'),
            'page_label' => '',
            'active_nav' => 'pages',
            'page_count' => (int) ($state['page_count'] ?? 0),
            'api_version' => (string) ($state['api_version'] ?? 'v1'),
            'api_name' => (string) ($state['api_name'] ?? 'nx-json'),
            'api_base_url' => (string) ($state['api_base_url'] ?? ''),
            'show_sidebar' => false,
            'show_sidebar_toggle' => false,
            'show_api_pill' => false,
            'show_user_pill' => false,
            'top_actions_left' => '<a class="top-link" href="' . nx_esc_url($backUrl) . '" aria-label="' . nx_esc_attr__('Voltar para a lista') . '" title="' . nx_esc_attr__('Voltar para a lista') . '">' . Icons::markup('back') . '</a>',
            'top_actions_before_theme_toggle' => $topActionsLeft,
            'content_class' => 'content editor-content',
            'top_actions_center' => $topActionsCenter,
            'top_actions' => $topActions,
            'theme_toggle_redirect' => (string) ($state['theme_toggle_redirect'] ?? site_path('/page?type=page')),
            'feedback' => [
                'toasts' => self::buildToasts([
                    'error' => (string) ($state['error'] ?? ''),
                    'notice' => (string) ($state['notice'] ?? ''),
                    'folder_notice' => (string) ($state['folder_notice'] ?? ''),
                    'folder_error' => (string) ($state['folder_error'] ?? ''),
                ]),
            ],
        ], static function (array $ctx) use ($state, $backUrl): void {
            echo Editor::render(array_merge($ctx, [
                'page_id' => $state['page_id'] ?? null,
                'page' => $state['page'] ?? null,
                'form' => $state['form'] ?? [],
                'folder_options' => $state['folder_options'] ?? [],
                'page_url' => is_callable($state['pages_url'] ?? null)
                    ? (string) ($state['pages_url'])((int) ($state['page_id'] ?? 0) > 0 ? '/edit/' . (int) $state['page_id'] : '/new')
                    : (string) ($state['page_url'] ?? site_path('/page?type=page')),
                'back_url' => $backUrl,
            ]));
        });
    }

    /**
     * @param array<string, mixed> $state
     * @return array<int, array{type:string,title:string,message:string}>
     */
    private static function buildToasts(array $state): array
    {
        $toasts = [];

        $append = static function (string $type, string $title, string $message) use (&$toasts): void {
            $message = trim($message);
            if ($message === '') {
                return;
            }

            $toasts[] = [
                'type' => $type,
                'title' => $title,
                'message' => $message,
            ];
        };

        $append('alert', nx__('Erro'), (string) ($state['error'] ?? ''));
        $append('success', nx__('Sucesso'), (string) ($state['notice'] ?? ''));
        if (!empty($state['deleted'])) {
            $append('success', nx__('Sucesso'), nx__('Pagina excluida com sucesso.'));
        }

        if (!empty($state['saved'])) {
            $append('success', nx__('Sucesso'), nx__('Pagina salva com sucesso.'));
        }

        if (!empty($state['duplicated'])) {
            $append('success', nx__('Sucesso'), nx__('Pagina duplicada com sucesso.'));
        }
        $append('success', nx__('Pasta'), (string) ($state['folder_notice'] ?? ''));
        $append('alert', nx__('Pasta'), (string) ($state['folder_error'] ?? ''));
        $append('success', nx__('Bulk actions'), (string) ($state['bulk_notice'] ?? ''));

        return $toasts;
    }

    /**
     * @param array<string, mixed> $state
     */
    private static function renderList(array $state): void
    {
        $themeToggleRedirect = site_path('/page?type=page');
        if (isset($state['pages_url']) && is_callable($state['pages_url'])) {
            $themeToggleRedirect = (string) ($state['pages_url'])();
        } elseif (is_string($state['pages_url'] ?? null) && ($state['pages_url'] ?? '') !== '') {
            $themeToggleRedirect = (string) $state['pages_url'];
        }
        $feedbackToasts = self::buildToasts($state);

        Layout::render([
            'site_name' => (string) ($state['site_name'] ?? 'Nexus'),
            'host_name' => (string) ($state['host_name'] ?? 'site local'),
            'display_name' => (string) ($state['display_name'] ?? 'admin'),
            'page_title' => 'Paginas - Nexus',
            'page_label' => nx__('Paginas'),
            'active_nav' => 'pages',
            'page_count' => (int) ($state['page_count'] ?? 0),
            'api_version' => (string) ($state['api_version'] ?? 'v1'),
            'api_name' => (string) ($state['api_name'] ?? 'nx-json'),
            'api_base_url' => (string) ($state['api_base_url'] ?? ''),
            'content_class' => 'content',
            'theme_toggle_redirect' => $themeToggleRedirect,
            'top_actions' => (string) ($state['new_page_top_action'] ?? ''),
            'feedback' => [
                'toasts' => $feedbackToasts,
            ],
        ], static function () use ($state) {
            Screen::render([
                'top' => static function () {
                    Header::render([
                        'title' => nx__('Todas as paginas'),
                    ]);
                },
                'toolbar' => Table::toolbar((array) ($state['table_config'] ?? [])),
                'content' => Table::principal((array) ($state['table_config'] ?? [])),
            ]);
        });
    }
}

Pages::render();
