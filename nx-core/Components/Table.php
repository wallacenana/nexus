<?php

namespace Nexus\Core\Components;

use Nexus\Core\Folders;

class Table
{
    /**
     * @var array<string, array<int, array{priority:int, callback:callable}>>
     */
    private static array $extensions = [];

    public static function render(array $config = []): void
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $config = array_replace_recursive(self::defaults($screen), $config);
        $config = self::applyExtensions($screen, $config);

        $toolbar = self::arrayOrEmpty($config['toolbar'] ?? []);
        $folders = self::arrayOrEmpty($config['folders'] ?? []);
        $content = self::arrayOrEmpty($config['content'] ?? []);
        $sidebar = self::arrayOrEmpty($config['sidebar'] ?? []);
        $hasSidebar = ($sidebar['enabled'] ?? true) === true;
        $context = self::context($screen, $config);

        $pagesUrl = $content['pages_url'] ?? ($context['pages_url'] ?? null);
        if (is_callable($pagesUrl)) {
            $content['pages_url'] = $pagesUrl;
        }

        echo '<main class="page-table">';
        echo self::renderToolbar($screen, $toolbar, $content, $context);
        echo self::renderContent($screen, $content, $folders, $sidebar, $context, $hasSidebar);
        echo '</main>';
    }

    public static function toolbar(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $config = array_replace_recursive(self::defaults($screen), $config);
        $config = self::applyExtensions($screen, $config);

        $toolbar = self::arrayOrEmpty($config['toolbar'] ?? []);
        $content = self::arrayOrEmpty($config['content'] ?? []);
        $context = self::context($screen, $config);
        $pagesUrl = $content['pages_url'] ?? ($context['pages_url'] ?? null);
        if (is_callable($pagesUrl)) {
            $content['pages_url'] = $pagesUrl;
        }

        return self::renderToolbar($screen, $toolbar, $content, $context);
    }

    public static function principal(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $config = array_replace_recursive(self::defaults($screen), $config);
        $config = self::applyExtensions($screen, $config);

        $folders = self::arrayOrEmpty($config['folders'] ?? []);
        $content = self::arrayOrEmpty($config['content'] ?? []);
        $context = self::context($screen, $config);
        $pagesUrl = $content['pages_url'] ?? ($context['pages_url'] ?? null);
        if (is_callable($pagesUrl)) {
            $content['pages_url'] = $pagesUrl;
        }

        $parts = [];
        $parts[] = nexus_render_region($screen . '.table.content.before', $context);
        $parts[] = nexus_render_region($screen . '.table.folders.before', $context);
        $parts[] = self::renderFoldersBar($screen, $folders, $content, $context);
        $parts[] = nexus_render_region($screen . '.table.folders.after', $context);
        $parts[] = self::renderNotices($content);
        $parts[] = self::renderMeta($content);
        $parts[] = nexus_render_region($screen . '.table.principal.before', $context);
        $parts[] = self::renderTable($screen, $content);
        $parts[] = self::renderPagination($content);
        $parts[] = nexus_render_region($screen . '.table.principal.after', $context);
        $parts[] = nexus_render_region($screen . '.table.content.after', $context);

        return implode('', $parts);
    }

    public static function sidebar(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $config = array_replace_recursive(self::defaults($screen), $config);
        $config = self::applyExtensions($screen, $config);

        $content = self::arrayOrEmpty($config['content'] ?? []);
        $sidebar = self::arrayOrEmpty($config['sidebar'] ?? []);
        $context = self::context($screen, $config);
        $pagesUrl = $content['pages_url'] ?? ($context['pages_url'] ?? null);
        if (is_callable($pagesUrl)) {
            $content['pages_url'] = $pagesUrl;
        }

        $sidebarHtml = self::renderSidebar($screen, $sidebar, $content);
        if ($sidebarHtml === '') {
            return '';
        }

        return nexus_render_region($screen . '.table.sidebar.before', $context)
            . $sidebarHtml
            . nexus_render_region($screen . '.table.sidebar.after', $context);
    }

    public static function extend(string $screen, callable $callback, int $priority = 10): void
    {
        $screen = trim($screen);
        if ($screen === '') {
            return;
        }

        self::$extensions[$screen][] = [
            'priority' => $priority,
            'callback' => $callback,
        ];
    }

    /**
     * @param array<string, mixed> $toolbar
     * @param array<string, mixed> $content
     * @param array<string, mixed> $context
     */
    private static function renderToolbar(string $screen, array $toolbar, array $content, array $context): string
    {
        $parts = [];
        $parts[] = nexus_render_region($screen . '.table.toolbar.before', $context);

        if (($toolbar['bulk_actions']['enabled'] ?? true) === true) {
            $parts[] = self::renderBulkActions($toolbar['bulk_actions'] ?? []);
        }

        $parts[] = nexus_render_region($screen . '.table.toolbar.filters', $context);

        if (($toolbar['search']['enabled'] ?? true) === true) {
            $parts[] = self::renderSearch($toolbar['search'] ?? [], $content);
        }

        $parts[] = nexus_render_region($screen . '.table.toolbar.after', $context);

        return '<div class="toolbar pages-panel-top">' . implode('', $parts) . '</div>';
    }

    /**
     * @param array<string, mixed> $content
     * @param array<string, mixed> $folders
     * @param array<string, mixed> $sidebar
     * @param array<string, mixed> $context
     */
    private static function renderContent(string $screen, array $content, array $folders, array $sidebar, array $context, bool $hasSidebar): string
    {
        $parts = [];
        $parts[] = nexus_render_region($screen . '.table.content.before', $context);
        $parts[] = '<div class="content pages-panel-grid' . ($hasSidebar ? ' has-sidebar' : ' no-sidebar') . '">';
        $parts[] = '<div class="principal pages-panel-main">';
        $parts[] = nexus_render_region($screen . '.table.folders.before', $context);
        $parts[] = self::renderFoldersBar($screen, $folders, $content, $context);
        $parts[] = nexus_render_region($screen . '.table.folders.after', $context);
        $parts[] = self::renderNotices($content);
        $parts[] = self::renderMeta($content);
        $parts[] = nexus_render_region($screen . '.table.principal.before', $context);
        $parts[] = self::renderTable($screen, $content);
        $parts[] = self::renderPagination($content);
        $parts[] = nexus_render_region($screen . '.table.principal.after', $context);
        $parts[] = '</div>';
        if ($hasSidebar) {
            $sidebarHtml = self::renderSidebar($screen, $sidebar, $content);
            if ($sidebarHtml !== '') {
                $parts[] = '<div class="sidebar pages-panel-sidebar">';
                $parts[] = nexus_render_region($screen . '.table.sidebar.before', $context);
                $parts[] = $sidebarHtml;
                $parts[] = nexus_render_region($screen . '.table.sidebar.after', $context);
                $parts[] = '</div>';
            }
        }
        $parts[] = '</div>';
        $parts[] = nexus_render_region($screen . '.table.content.after', $context);

        return implode('', $parts);
    }

    /**
     * @param array<string, mixed> $toolbar
     */
    private static function renderBulkActions(array $toolbar): string
    {
        $label = trim((string) ($toolbar['label'] ?? nx__('Bulk actions')));
        $formId = trim((string) ($toolbar['form_id'] ?? 'pages-table-form'));
        $options = is_array($toolbar['options'] ?? null) ? $toolbar['options'] : [];

        if ($formId === '') {
            return '';
        }

        ob_start();
        ?>
        <label class="nx-field pages-bulk-field" for="bulk_action">
            <div class="pages-bulk-row">
                <select class="nx-select" id="bulk_action" name="bulk_action" form="<?= nx_esc_attr($formId) ?>">
                    <?php foreach ($options as $option): ?>
                        <option value="<?= nx_esc_attr((string) ($option['value'] ?? '')) ?>"><?= nx_esc_html((string) ($option['label'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn primary" type="submit" form="<?= nx_esc_attr($formId) ?>"><?= nx_esc_html((string) ($toolbar['button_label'] ?? nx__('Aplicar'))) ?></button>
            </div>
        </label>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $toolbar
     * @param array<string, mixed> $content
     */
    private static function renderSearch(array $toolbar, array $content): string
    {
        $pagesUrl = $content['pages_url'] ?? null;
        $action = trim((string) ($toolbar['action'] ?? ''));
        if ($action === '' && is_callable($pagesUrl)) {
            $action = (string) $pagesUrl('', []);
        }

        if ($action === '') {
            return '';
        }

        $value = (string) ($toolbar['value'] ?? ($content['search_value'] ?? ''));
        $placeholder = (string) ($toolbar['placeholder'] ?? nx__('Pesquisar'));
        $minLength = max(0, (int) ($toolbar['minlength'] ?? 3));
        $folderFilter = $toolbar['folder_filter'] ?? ($content['folder_filter'] ?? null);
        $name = (string) ($toolbar['name'] ?? 'q');

        ob_start();
        ?>
        <form class="pages-search-form pages-search-form--table" method="get" action="<?= nx_esc_url($action) ?>" data-page-search-form>
            <?php if ($folderFilter !== null): ?>
                <input type="hidden" name="folder" value="<?= nx_esc_attr((string) $folderFilter) ?>">
            <?php endif; ?>
            <input class="nx-input pages-search-input" id="pages_search_top" name="<?= nx_esc_attr($name) ?>" type="search" value="<?= nx_esc_attr($value) ?>" placeholder="<?= nx_esc_attr($placeholder) ?>" minlength="<?= nx_esc_attr((string) $minLength) ?>" data-pages-search aria-label="<?= nx_esc_attr($placeholder) ?>">
            <input type="hidden" name="type" value="<?= nx_esc_attr((string) ($toolbar['type'] ?? 'page')) ?>">
            <input type="hidden" name="paged" value="1">
        </form>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $content
     */
    private static function renderNotices(array $content): string
    {
        $folderError = trim((string) ($content['folder_error'] ?? ''));
        $folderNotice = trim((string) ($content['folder_notice'] ?? ''));
        $notice = trim((string) ($content['notice'] ?? ''));
        $searchNotice = trim((string) ($content['search_notice'] ?? ''));
        $searchValue = trim((string) ($content['search_value'] ?? ''));
        $searchActive = (bool) ($content['search_active'] ?? false);

        if ($searchNotice === '' && $searchValue !== '' && !$searchActive) {
            $searchNotice = nx__('Digite pelo menos 3 caracteres para buscar.');
        }

        if ($folderError === '' && $folderNotice === '' && $notice === '' && $searchNotice === '') {
            return '';
        }

        ob_start();
        ?>
        <div class="pages-panel-notices">
            <?php if ($folderError !== ''): ?><div class="error"><?= nx_esc_html($folderError) ?></div><?php endif; ?>
            <?php if ($folderNotice !== ''): ?><div class="notice"><?= nx_esc_html($folderNotice) ?></div><?php endif; ?>
            <?php if ($notice !== ''): ?><div class="notice"><?= nx_esc_html($notice) ?></div><?php endif; ?>
            <?php if ($searchNotice !== ''): ?><div class="notice"><?= nx_esc_html($searchNotice) ?></div><?php endif; ?>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $content
     */
    private static function renderMeta(array $content): string
    {
        $start = (int) ($content['pages_start'] ?? 0);
        $end = (int) ($content['pages_end'] ?? 0);
        $total = (int) ($content['page_count'] ?? 0);
        $currentPage = max(1, (int) ($content['current_page'] ?? 1));
        $perPage = max(1, (int) ($content['per_page'] ?? 0));

        if ($total > 0 && ($start <= 0 || $end <= 0)) {
            $start = (($currentPage - 1) * $perPage) + 1;
            $end = min($total, $currentPage * $perPage);
        }

        if ($total <= 0) {
            return '';
        }

        ob_start();
        ?>
        <div class="pages-toolbar-meta">
            <?= nx_esc_html__('Mostrando') ?> <?= nx_esc_html((string) $start) ?>-<?= nx_esc_html((string) $end) ?> <?= nx_esc_html__('de') ?> <?= nx_esc_html((string) $total) ?>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $content
     */
    private static function renderTable(string $screen, array $content): string
    {
        $items = is_array($content['items'] ?? null) ? $content['items'] : [];
        $folderFilter = $content['folder_filter'] ?? null;
        $searchValue = (string) ($content['search_value'] ?? '');
        $currentPage = max(1, (int) ($content['current_page'] ?? 1));
        $pagesUrl = $content['pages_url'] ?? null;

        if (!is_callable($pagesUrl)) {
            return '';
        }

        $renderRow = static function (array $item) use ($pagesUrl): void {
            $status = (string) ($item['status'] ?? 'draft');
            $statusLabel = $status === 'published' ? nx__('Publicado') : nx__('Rascunho');
            $itemId = (int) ($item['id'] ?? 0);
            $publicSlug = trim((string) ($item['slug'] ?? ''), '/');
            $publicUrl = $publicSlug !== '' ? site_path('/' . $publicSlug) : site_path('/');
            $editorUrl = $pagesUrl('/edit/' . $itemId);
            ?>
            <tr>
                <td class="page-select-cell">
                    <input class="page-select-item" type="checkbox" name="selected[]" value="<?= nx_esc_attr((string) $itemId) ?>" data-bulk-select-item aria-label="<?= nx_esc_attr(nx__('Selecionar')) ?> <?= nx_esc_attr((string) ($item['title'] ?? nx__('pagina'))) ?>">
                </td>
                <td>
                    <div class="page-title-cell">
                        <span class="tree-dot"></span>
                        <div class="page-title-copy">
                            <a class="page-title-link" href="<?= nx_esc_url($editorUrl) ?>" aria-label="<?= nx_esc_attr(nx__('Editar pagina')) ?>" title="<?= nx_esc_attr(nx__('Editar pagina')) ?>">
                                <span class="page-title-row"><?= nx_esc_html((string) ($item['title'] ?? nx__('Pagina'))) ?></span>
                            </a>
                        </div>
                    </div>
                </td>
                <td class="page-slug">/<?= nx_esc_html((string) ($item['slug'] ?? '')) ?></td>
                <td class="page-folder"><?= nx_esc_html((string) ($item['folder_name'] ?? nx__('Sem pasta'))) ?></td>
                <td><span class="badge <?= $status === 'published' ? 'green' : 'orange' ?>"><?= nx_esc_html($statusLabel) ?></span></td>
                <td class="page-meta"><?= nx_esc_html((string) ($item['updated_at'] ?? '')) ?></td>
                <td>
                    <div class="page-actions">
                        <a class="icon-btn icon-only" href="<?= nx_esc_url($publicUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= nx_esc_attr(nx__('Abrir pagina em nova aba')) ?>" title="<?= nx_esc_attr(nx__('Abrir pagina em nova aba')) ?>">
                            <?= Icons::markup('external-link') ?>
                        </a>
                        <a class="icon-btn icon-only" href="<?= nx_esc_url($pagesUrl('/edit/' . $itemId)) ?>" aria-label="<?= nx_esc_attr(nx__('Editar')) ?>" title="<?= nx_esc_attr(nx__('Editar')) ?>">
                            <?= Icons::markup('edit') ?>
                        </a>
                        <button class="icon-btn icon-only" type="submit" formaction="<?= nx_esc_url($pagesUrl('/duplicate/' . $itemId)) ?>" formmethod="post" aria-label="<?= nx_esc_attr(nx__('Duplicar')) ?>" title="<?= nx_esc_attr(nx__('Duplicar')) ?>">
                            <?= Icons::markup('duplicate') ?>
                        </button>
                        <button class="icon-btn icon-only is-danger" type="submit" formaction="<?= nx_esc_url($pagesUrl('/delete/' . $itemId)) ?>" formmethod="post" data-nx-confirm="<?= nx_esc_attr(nx__('Tem certeza que deseja excluir esta pagina?')) ?>" data-nx-confirm-kind="alert" data-nx-confirm-title="<?= nx_esc_attr(nx__('Confirmar Exclusão')) ?>" data-nx-confirm-confirm-label="<?= nx_esc_attr(nx__('Excluir')) ?>" data-nx-confirm-cancel-label="<?= nx_esc_attr(nx__('Cancelar')) ?>" aria-label="<?= nx_esc_attr(nx__('Excluir')) ?>" title="<?= nx_esc_attr(nx__('Excluir')) ?>">
                            <?= Icons::markup('trash') ?>
                        </button>
                    </div>
                </td>
            </tr>
            <?php
        };

        ob_start();
        ?>
        <div class="pages-table-wrap">
            <form method="post" action="<?= nx_esc_url($pagesUrl()) ?>" class="pages-table-form" id="pages-table-form" data-pages-table-form>
                <input type="hidden" name="action" value="bulk_pages">
                <input type="hidden" name="return_q" value="<?= nx_esc_attr($searchValue) ?>">
                <input type="hidden" name="return_folder" value="<?= nx_esc_attr((string) ($folderFilter ?? '')) ?>">
                <input type="hidden" name="return_paged" value="<?= nx_esc_attr((string) $currentPage) ?>">
                <?php if ($folderFilter !== null): ?>
                    <input type="hidden" name="folder" value="<?= nx_esc_attr((string) $folderFilter) ?>">
                <?php endif; ?>
                <table class="pages-table">
                    <thead>
                        <tr>
                            <th class="page-select-head">
                                <input class="page-select-all" type="checkbox" data-bulk-select-all aria-label="<?= nx_esc_attr(nx__('Selecionar todas')) ?>">
                            </th>
                            <th><?= nx_esc_html__('Titulo') ?></th>
                            <th><?= nx_esc_html__('Slug') ?></th>
                            <th><?= nx_esc_html__('Pasta') ?></th>
                            <th><?= nx_esc_html__('Status') ?></th>
                            <th><?= nx_esc_html__('Atualizado') ?></th>
                            <th><?= nx_esc_html__('Acoes') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $item): ?>
                                <?php $renderRow((array) $item); ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="pages-empty"><?= nx_esc_html__('Nenhuma pagina encontrada.') ?></div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </form>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $content
     */
    private static function renderPagination(array $content): string
    {
        $currentPage = max(1, (int) ($content['current_page'] ?? 1));
        $totalPages = max(0, (int) ($content['total_pages'] ?? 0));
        $buildListUrl = $content['build_list_url'] ?? null;

        if (!is_callable($buildListUrl) && is_callable($content['pages_url'] ?? null)) {
            $buildListUrl = static function (int $pageNumber, ?string $folderFilterOverride = null, bool $replaceFolder = false) use ($content): string {
                return self::buildListUrl($content, $pageNumber, $folderFilterOverride, $replaceFolder);
            };
        }

        if (!is_callable($buildListUrl) || $totalPages <= 0) {
            return '';
        }

        ob_start();
        ?>
        <div class="pages-pagination">
            <div class="pages-pagination-meta">
                <?= nx_esc_html__('Pagina') ?> <?= nx_esc_html((string) $currentPage) ?> <?= nx_esc_html__('de') ?> <?= nx_esc_html((string) $totalPages) ?>
            </div>
            <div class="pages-pagination-links">
                <a class="btn" href="<?= nx_esc_url($buildListUrl(max(1, $currentPage - 1))) ?>" <?= $currentPage <= 1 ? ' aria-disabled="true" tabindex="-1"' : '' ?>><?= nx_esc_html__('Anterior') ?></a>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $currentPage): ?>
                        <span class="btn primary is-current"><?= nx_esc_html((string) $i) ?></span>
                    <?php elseif ($i <= 3 || $i > $totalPages - 2 || abs($i - $currentPage) <= 1): ?>
                        <a class="btn" href="<?= nx_esc_url($buildListUrl($i)) ?>"><?= nx_esc_html((string) $i) ?></a>
                    <?php elseif ($i === 4 || $i === $totalPages - 3): ?>
                        <span class="pages-ellipsis">...</span>
                    <?php endif; ?>
                <?php endfor; ?>
                <a class="btn" href="<?= nx_esc_url($buildListUrl(min($totalPages, $currentPage + 1))) ?>" <?= $currentPage >= $totalPages ? ' aria-disabled="true" tabindex="-1"' : '' ?>><?= nx_esc_html__('Proxima') ?></a>
            </div>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $sidebar
     * @param array<string, mixed> $content
     */
    private static function renderSidebar(string $screen, array $sidebar, array $content): string
    {
        if (($sidebar['enabled'] ?? true) !== true) {
            return '';
        }

        $folderTabs = is_array($sidebar['folders']['tabs'] ?? null) ? $sidebar['folders']['tabs'] : self::foldersTabs();
        $folderOptions = is_array($sidebar['folders']['options'] ?? null) ? $sidebar['folders']['options'] : self::foldersOptions();
        $folderFilter = $sidebar['folders']['filter'] ?? ($content['folder_filter'] ?? null);
        $buildListUrl = $sidebar['folders']['build_list_url'] ?? null;
        if (!is_callable($buildListUrl) && is_callable($content['pages_url'] ?? null)) {
            $buildListUrl = static function (int $pageNumber, ?string $folderFilterOverride = null, bool $replaceFolder = false) use ($content): string {
                return self::buildListUrl($content, $pageNumber, $folderFilterOverride, $replaceFolder);
            };
        }

        if (!is_callable($buildListUrl)) {
            return '';
        }

        ob_start();
        ?>
        <div class="page-folders-panel">
            <div class="pages-filter-tabs" aria-label="<?= nx_esc_attr__('Pastas') ?>">
                <a class="pages-filter-tab<?= $folderFilter === null ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, null, true)) ?>"><?= nx_esc_html__('Todas') ?></a>
                <a class="pages-filter-tab<?= $folderFilter === 'root' ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, 'root', true)) ?>"><?= nx_esc_html__('Sem pasta') ?></a>
                <?php foreach ($folderTabs as $folder): ?>
                    <?php $folderId = (string) ($folder['id'] ?? ''); ?>
                    <a class="pages-filter-tab<?= $folderFilter === $folderId ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, $folderId, true)) ?>">
                        <?= nx_esc_html((string) ($folder['name'] ?? nx__('Pasta'))) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form class="folder-inline-form folder-inline-form--sidebar" method="post">
                <input type="hidden" name="action" value="save_folder">
                <input class="nx-input" id="folder_name_footer" name="name" placeholder="<?= nx_esc_attr__('Ex: Lancamento X') ?>" aria-label="<?= nx_esc_attr__('Nova pasta') ?>" required>
                <select class="nx-select" id="folder_parent_id_footer" name="parent_id" aria-label="<?= nx_esc_attr__('Pasta pai') ?>">
                    <?php foreach ($folderOptions as $option): ?>
                        <option value="<?= nx_esc_attr((string) ($option['value'] ?? '')) ?>"><?= nx_esc_html((string) ($option['label'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn primary" type="submit"><?= nx_esc_html__('Criar pasta') ?></button>
            </form>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $folders
     * @param array<string, mixed> $content
     * @param array<string, mixed> $context
     */
    private static function renderFoldersBar(string $screen, array $folders, array $content, array $context): string
    {
        if (($folders['enabled'] ?? true) !== true) {
            return '';
        }

        $folderTabs = is_array($folders['tabs'] ?? null) ? $folders['tabs'] : self::foldersTabs();
        $folderFilter = $folders['filter'] ?? ($content['folder_filter'] ?? null);
        $buildListUrl = $folders['build_list_url'] ?? null;
        if (!is_callable($buildListUrl) && is_callable($content['pages_url'] ?? null)) {
            $buildListUrl = static function (int $pageNumber, ?string $folderFilterOverride = null, bool $replaceFolder = false) use ($content): string {
                return self::buildListUrl($content, $pageNumber, $folderFilterOverride, $replaceFolder);
            };
        }

        if (!is_callable($buildListUrl)) {
            return '';
        }

        $inputPlaceholder = trim((string) ($folders['placeholder'] ?? nx__('Ex: Lancamento X')));
        $buttonLabel = trim((string) ($folders['button_label'] ?? nx__('Criar pasta')));
        $formId = trim((string) ($folders['form_id'] ?? 'pages-folder-form'));

        ob_start();
        ?>
        <div class="pages-folder-bar">
            <div class="pages-filter-tabs" aria-label="<?= nx_esc_attr__('Pastas') ?>">
                <a class="pages-filter-tab<?= $folderFilter === null ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, null, true)) ?>"><?= nx_esc_html__('Todas') ?></a>
                <a class="pages-filter-tab<?= $folderFilter === 'root' ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, 'root', true)) ?>"><?= nx_esc_html__('Sem pasta') ?></a>
                <?php foreach ($folderTabs as $folder): ?>
                    <?php $folderId = (string) ($folder['id'] ?? ''); ?>
                    <a class="pages-filter-tab<?= $folderFilter === $folderId ? ' is-active' : '' ?>" href="<?= nx_esc_url($buildListUrl(1, $folderId, true)) ?>">
                        <?= nx_esc_html((string) ($folder['name'] ?? nx__('Pasta'))) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="pages-folder-creator" data-folder-creator>
                <button class="folder-create-trigger" type="button" data-folder-trigger aria-controls="<?= nx_esc_attr($formId . '-panel') ?>" aria-expanded="false" aria-label="<?= nx_esc_attr__('Criar pasta') ?>" title="<?= nx_esc_attr__('Criar pasta') ?>">
                    <?= Icons::markup('folder-plus') ?>
                </button>

                <div class="folder-slide-panel" id="<?= nx_esc_attr($formId . '-panel') ?>" data-folder-panel>
                    <form class="folder-inline-form folder-inline-form--table" id="<?= nx_esc_attr($formId) ?>" method="post" data-folder-form>
                        <input type="hidden" name="action" value="save_folder">
                        <input class="nx-input" name="name" data-folder-input placeholder="<?= nx_esc_attr($inputPlaceholder) ?>" aria-label="<?= nx_esc_attr__('Nova pasta') ?>" required>
                        <button class="btn primary folder-create-btn" type="submit">
                            <span><?= nx_esc_html($buttonLabel) ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    private static function arrayOrEmpty(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    /**
     * @return array<string, mixed>
     */
    private static function defaults(string $screen): array
    {
        $defaults = [
            'toolbar' => [
                'bulk_actions' => [
                    'enabled' => true,
                ],
                'search' => [
                    'enabled' => true,
                ],
            ],
            'folders' => [
                'enabled' => true,
            ],
            'sidebar' => [
                'enabled' => false,
                'folders' => [],
            ],
            'content' => [
                'folder_error' => null,
                'folder_notice' => null,
                'notice' => null,
                'search_notice' => null,
                'items' => [],
                'page_count' => 0,
                'pages_start' => 0,
                'pages_end' => 0,
                'current_page' => 1,
                'total_pages' => 0,
                'search_value' => '',
                'search_active' => false,
                'folder_filter' => null,
                'pages_url' => null,
            ],
        ];

        if ($screen === 'pages') {
            $defaults['toolbar']['bulk_actions'] = [
                'enabled' => true,
                'label' => nx__('Bulk actions'),
                'button_label' => nx__('Aplicar'),
                'form_id' => 'pages-table-form',
                'options' => [
                    ['value' => '', 'label' => nx__('Acoes em massa')],
                    ['value' => 'delete', 'label' => nx__('Excluir')],
                    ['value' => 'duplicate', 'label' => nx__('Duplicar')],
                ],
            ];
            $defaults['toolbar']['search'] = [
                'enabled' => true,
                'placeholder' => nx__('Pesquisar paginas'),
                'minlength' => 3,
                'type' => 'page',
                'name' => 'q',
            ];
        }

        return $defaults;
    }

    /**
     * @param array<string, mixed> $config
     * @return array<string, mixed>
     */
    private static function context(string $screen, array $config): array
    {
        $context = $config['context'] ?? [];
        if (!is_array($context)) {
            $context = [];
        }

        $context['screen'] = $screen;
        $context['pages_url'] = $config['content']['pages_url'] ?? null;

        return $context;
    }

    /**
     * @param array<string, mixed> $content
     */
    private static function buildListUrl(array $content, int $pageNumber, ?string $folderFilterOverride = null, bool $replaceFolder = false): string
    {
        $pagesUrl = $content['pages_url'] ?? null;
        if (!is_callable($pagesUrl)) {
            return '';
        }

        $query = [];
        $searchValue = (string) ($content['search_value'] ?? '');
        if ($searchValue !== '') {
            $query['q'] = $searchValue;
        }

        $resolvedFolder = $replaceFolder ? $folderFilterOverride : ($content['folder_filter'] ?? null);
        if ($resolvedFolder !== null) {
            $query['folder'] = $resolvedFolder;
        }

        if ($pageNumber > 1) {
            $query['paged'] = $pageNumber;
        }

        return (string) $pagesUrl('', $query);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function foldersTabs(): array
    {
        return array_values(array_filter(Folders::all('content'), static function (array $folder): bool {
            return (int) ($folder['id'] ?? 0) > 0;
        }));
    }

    /**
     * @return array<int, array{value:string,label:string}>
     */
    private static function foldersOptions(): array
    {
        return Folders::options('content');
    }

    /**
     * @param array<string, mixed> $config
     * @return array<string, mixed>
     */
    private static function applyExtensions(string $screen, array $config): array
    {
        $extensions = self::$extensions[$screen] ?? [];
        if ($extensions === []) {
            return $config;
        }

        usort($extensions, static fn(array $left, array $right): int => $left['priority'] <=> $right['priority']);

        foreach ($extensions as $item) {
            $result = ($item['callback'])($config, $screen);
            if (is_array($result)) {
                $config = array_replace_recursive($config, $result);
            }
        }

        return $config;
    }
}

if (!class_exists('NX_Table', false)) {
    class_alias(Table::class, 'NX_Table');
}

if (!function_exists('nexus_extend_table')) {
    /**
     * @param callable(array<string, mixed>, string): (array<string, mixed>|null) $callback
     */
    function nexus_extend_table(string $screen, callable $callback, int $priority = 10): void
    {
        Table::extend($screen, $callback, $priority);
    }
}
