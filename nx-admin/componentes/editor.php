<?php

namespace Nexus\Admin\Componentes;

use Nexus\Admin\Componentes\Editor\Sidebar as EditorSidebar;
use Nexus\Core\Components\Builder;
use Nexus\Core\Components\Screen;
use Nexus\Core\Pages as CorePages;

class Editor
{
    /**
     * @param array<string, mixed> $state
     */
    public static function render(array $state = []): string
    {
        $siteName = (string) ($state['site_name'] ?? 'Nexus');
        $hostName = (string) ($state['host_name'] ?? 'site local');
        $displayName = (string) ($state['display_name'] ?? 'admin');
        $pageTitle = (string) ($state['page_title'] ?? 'Nexus');
        $pageCount = (int) ($state['page_count'] ?? 0);
        $apiVersion = (string) ($state['api_version'] ?? 'v1');
        $apiName = (string) ($state['api_name'] ?? 'nx-json');
        $apiBaseUrl = (string) ($state['api_base_url'] ?? '');
        $backUrl = trim((string) ($state['back_url'] ?? site_path('/page?type=page')));
        if ($backUrl === '') {
            $backUrl = site_path('/page?type=page');
        }
        $pageUrl = trim((string) ($state['page_url'] ?? $backUrl));
        if ($pageUrl === '') {
            $pageUrl = $backUrl;
        }

        $pageId = $state['page_id'] ?? null;
        $page = is_array($state['page'] ?? null) ? $state['page'] : null;
        $form = is_array($state['form'] ?? null) ? $state['form'] : [];
        $error = (string) ($state['error'] ?? '');
        $notice = (string) ($state['notice'] ?? '');
        $folderNotice = (string) ($state['folder_notice'] ?? '');
        $folderError = (string) ($state['folder_error'] ?? '');
        $folderOptions = is_array($state['folder_options'] ?? null) ? $state['folder_options'] : [];
        if ($folderOptions === []) {
            $folderOptions = \Nexus\Core\Folders::options('content');
        }
        $pageOptions = is_array($state['page_options'] ?? null) ? $state['page_options'] : [];
        if ($pageOptions === []) {
            $pageOptions = array_values(array_filter(CorePages::all(), static function (array $item) use ($pageId): bool {
                return (int) ($item['id'] ?? 0) !== (int) $pageId;
            }));
        }

        $themeToggleRedirect = trim((string) ($state['theme_toggle_redirect'] ?? $pageUrl));
        if ($themeToggleRedirect === '') {
            $themeToggleRedirect = $pageUrl;
        }

        $contentMode = (string) ($form['content_mode'] ?? 'text');
        if (!in_array($contentMode, ['text', 'builder'], true)) {
            $contentMode = 'text';
        }

        $context = is_array($state['context'] ?? null) ? $state['context'] : [];
        $context = array_merge($context, [
            'site_name' => $siteName,
            'host_name' => $hostName,
            'display_name' => $displayName,
            'page_title' => $pageTitle,
            'page_count' => $pageCount,
            'api_version' => $apiVersion,
            'api_name' => $apiName,
            'api_base_url' => $apiBaseUrl,
            'page_id' => $pageId,
            'page' => $page,
            'form' => $form,
            'folder_options' => $folderOptions,
            'page_options' => $pageOptions,
            'page_url' => $pageUrl,
            'back_url' => $backUrl,
            'theme_toggle_redirect' => $themeToggleRedirect,
        ]);

        ob_start();
        ?>
        <?php if ($error !== ''): ?><div class="error"><?= nx_esc_html($error) ?></div><?php endif; ?>
        <?php if ($notice !== ''): ?><div class="notice"><?= nx_esc_html($notice) ?></div><?php endif; ?>

        <?= nexus_render_region('pages.editor.before', $context) ?>
        <form class="editor-form editor-form--workspace" id="editor-form" method="post" action="<?= nx_esc_url($pageUrl) ?>" data-editor-form data-editor-page-id="<?= nx_esc_attr((string) ($pageId ?? '0')) ?>">
            <input type="hidden" name="content_mode" value="<?= nx_esc_attr((string) ($form['content_mode'] ?? 'text')) ?>" data-editor-mode-input>
            <?= nexus_render_region('pages.editor.top.before', $context) ?>
            <?php
            Screen::render([
                'content' => static function () use ($form, $context, $pageUrl, $contentMode): void {
                    ?>
                    <?= nexus_render_region('pages.editor.content.before', $context) ?>
                    <div class="editor-workspace" data-editor-workspace data-editor-mode="<?= nx_esc_attr($contentMode) ?>">
                        <div class="editor-main editor-main--workspace" data-editor-mode-panel="text"<?= $contentMode === 'builder' ? ' hidden' : '' ?>>
                            <div class="editor-main-body">
                                <div class="field nx-field editor-text-field">
                                    <label class="nx-label" for="body"><?= nx_esc_html__('Conteudo') ?></label>
                                    <div class="editor-wysiwyg-shell">
                                        <div class="editor-wysiwyg" contenteditable="true" data-editor-wysiwyg data-placeholder="<?= nx_esc_attr__('<p>Seu conteudo aqui...</p>') ?>" aria-label="<?= nx_esc_attr__('Editor de conteudo') ?>" role="textbox" aria-multiline="true"><?= (string) ($form['body'] ?? '') ?></div>
                                        <textarea class="nx-textarea editor-textarea editor-textarea--sync" id="body" name="body" data-editor-textarea placeholder="<?= nx_esc_attr__('<p>Seu conteudo aqui...</p>') ?>" hidden><?= nx_esc_textarea((string) ($form['body'] ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="editor-builder-panel" data-editor-mode-panel="builder"<?= $contentMode === 'text' ? ' hidden' : '' ?>>
                            <?= Builder::editor([
                                'screen' => 'pages',
                                'name' => 'body',
                                'document' => (string) ($form['body'] ?? ''),
                                'title' => (string) ($form['title'] ?? ''),
                                'settings' => [
                                    'layout' => (string) ($form['page_layout'] ?? 'full'),
                                ],
                                'show_sidebar_left' => false,
                                'show_sidebar_right' => false,
                                'sidebar_left_drawer' => false,
                                'context' => $context,
                            ]) ?>
                        </div>
                    </div>
                    <?= nexus_render_region('pages.editor.content.after', $context) ?>
                    <?php
                },
                'sidebar_right' => static function () use ($context, $pageId, $page, $form, $folderOptions, $pageOptions, $displayName): void {
                    ?>
                    <div class="editor-sidebar-scroll">
                        <?= EditorSidebar::render([
                            'context' => $context,
                            'page_id' => $pageId,
                            'page' => $page,
                            'form' => $form,
                            'folder_options' => $folderOptions,
                            'page_options' => $pageOptions,
                            'display_name' => $displayName,
                        ]) ?>
                    </div>
                    <?php
                },
                'footer' => static function () use ($context): void {
                    ?>
                    <div class="editor-plugin-regions editor-plugin-regions--footer">
                        <?= nexus_render_region('pages.editor.below_content', $context) ?>
                    </div>
                    <?php
                },
            ], [
                'main_class' => 'page-screen page-screen--editor',
                'content_class' => 'page-screen-content editor-screen-content',
                'sidebar_right_class' => 'page-screen-sidebar page-screen-sidebar--right editor-sidebar-right',
                'footer_class' => 'page-screen-footer editor-footer',
            ]);
            ?>
            <?= nexus_render_region('pages.editor.top.after', $context) ?>
            <?= nexus_render_region('pages.editor.after_content', $context) ?>
        </form>
        <?php

        return (string) ob_get_clean();
    }
}

if (!class_exists('NX_Admin_Editor', false)) {
    class_alias(Editor::class, 'NX_Admin_Editor');
}
