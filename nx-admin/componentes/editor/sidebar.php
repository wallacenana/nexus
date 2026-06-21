<?php

namespace Nexus\Admin\Componentes\Editor;

use Nexus\Core\Components\Builder;
use Nexus\Core\Components\Icons;
use Nexus\Core\Pages as CorePages;

class Sidebar
{
    /**
     * @param array<int, array<string, mixed>> $blocks
     * @param array<int, int> $path
     */
    private static function renderStructureTree(array $blocks, array $path = []): string
    {
        if ($blocks === []) {
            return '<div class="editor-structure-empty">' . nx_esc_html__('Nenhum item no documento ainda.') . '</div>';
        }

        $parts = ['<div class="editor-structure-list">'];

        foreach ($blocks as $index => $block) {
            if (!is_array($block)) {
                continue;
            }

            $normalized = Builder::normalizeBlock($block);
            $itemPath = array_merge($path, [$index]);
            $childBlocks = is_array($normalized['children'] ?? null) ? $normalized['children'] : [];
            $label = trim((string) ($normalized['title'] ?? $normalized['label'] ?? $normalized['text'] ?? $normalized['content'] ?? ''));
            if ($label === '') {
                $label = (string) ($normalized['type'] ?? 'item');
            }

            $parts[] = '<button class="editor-structure-item" type="button" data-builder-structure-path="' . nx_esc_attr(implode('.', $itemPath)) . '">';
            $parts[] = '<span class="editor-structure-item-copy">';
            $parts[] = '<strong class="editor-structure-item-type">' . nx_esc_html((string) ($normalized['type'] ?? 'item')) . '</strong>';
            $parts[] = '<span class="editor-structure-item-label">' . nx_esc_html($label) . '</span>';
            $parts[] = '</span>';
            $parts[] = '<span class="editor-structure-item-meta">';
            $parts[] = '<span class="editor-structure-item-count">' . nx_esc_html((string) count($childBlocks)) . '</span>';
            $parts[] = Icons::markup('arrow');
            $parts[] = '</span>';
            $parts[] = '</button>';

            if ($childBlocks !== []) {
                $parts[] = self::renderStructureTree($childBlocks, $itemPath);
            }
        }

        $parts[] = '</div>';

        return implode('', $parts);
    }

    /**
     * @param array<string, mixed> $state
     */
    public static function render(array $state = []): string
    {
        $form = is_array($state['form'] ?? null) ? $state['form'] : [];
        $page = is_array($state['page'] ?? null) ? $state['page'] : null;
        $pageId = $state['page_id'] ?? null;
        $displayName = (string) ($state['display_name'] ?? 'admin');
        $folderOptions = is_array($state['folder_options'] ?? null) ? $state['folder_options'] : [];
        if ($folderOptions === [] && class_exists(\Nexus\Core\Folders::class)) {
            $folderOptions = \Nexus\Core\Folders::options('content');
        }

        $pageOptions = is_array($state['page_options'] ?? null) ? $state['page_options'] : [];
        if ($pageOptions === []) {
            $pageOptions = array_values(array_filter(CorePages::all(), static function (array $item) use ($pageId): bool {
                return (int) ($item['id'] ?? 0) !== (int) $pageId;
            }));
        }

        $builderDocument = Builder::document((string) ($form['body'] ?? ''), (string) ($form['title'] ?? ''), [
            'layout' => (string) ($form['page_layout'] ?? 'full'),
        ]);

        $context = is_array($state['context'] ?? null) ? $state['context'] : [];
        $blockTypes = Builder::blockTypes();

        ob_start();
        ?>
        <?= nexus_render_region('pages.editor.sidebar.before', $context) ?>
        <div class="editor-sidebar-shell editor-sidebar-shell--tabs">
            <div class="editor-sidebar-toolbar" role="tablist" aria-label="<?= nx_esc_attr__('Painel do editor') ?>">
                <button class="icon-btn editor-sidebar-tab editor-sidebar-add-trigger is-active" type="button" data-editor-sidebar-tab="items" aria-selected="true" aria-label="<?= nx_esc_attr__('Itens') ?>" title="<?= nx_esc_attr__('Itens') ?>">
                    <?= Icons::markup('plus') ?>
                    <span class="sr-only"><?= nx_esc_html__('Itens') ?></span>
                </button>

                <button class="editor-sidebar-tab" type="button" data-editor-sidebar-tab="item" aria-selected="false" aria-label="<?= nx_esc_attr__('Configuracoes do item') ?>" title="<?= nx_esc_attr__('Configuracoes do item') ?>">
                    <?= Icons::markup('dots') ?>
                    <span class="sr-only"><?= nx_esc_html__('Item') ?></span>
                </button>
                <button class="editor-sidebar-tab" type="button" data-editor-sidebar-tab="structure" aria-selected="false" aria-label="<?= nx_esc_attr__('Estrutura') ?>" title="<?= nx_esc_attr__('Estrutura') ?>">
                    <?= Icons::markup('structure') ?>
                    <span class="sr-only"><?= nx_esc_html__('Estrutura') ?></span>
                </button>
                <button class="editor-sidebar-tab" type="button" data-editor-sidebar-tab="document" aria-selected="false" aria-label="<?= nx_esc_attr__('Configuracoes do documento') ?>" title="<?= nx_esc_attr__('Configuracoes do documento') ?>">
                    <?= Icons::markup('settings') ?>
                    <span class="sr-only"><?= nx_esc_html__('Documento') ?></span>
                </button>
            </div>

            <div class="editor-sidebar-panels">
                <section class="editor-sidebar-panel is-active" data-editor-sidebar-panel="items">
                    <div class="builder-toolbar-group builder-toolbar-group--stacked builder-sidebar-modal-list">
                        <?php foreach ($blockTypes as $type => $definition): ?>
                            <button class="builder-chip builder-chip--block editor-element-chip" type="button" data-builder-add="<?= nx_esc_attr($type) ?>" aria-label="<?= nx_esc_attr((string) ($definition['label'] ?? $type)) ?>" title="<?= nx_esc_attr((string) ($definition['label'] ?? $type)) ?>">
                                <?= Icons::markup((string) ($definition['icon'] ?? 'plus')) ?>
                                <span><?= nx_esc_html((string) ($definition['label'] ?? $type)) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="editor-sidebar-panel" data-editor-sidebar-panel="item" hidden>
                    <div class="sr-only">
                        <strong><?= nx_esc_html__('Configuracoes do item') ?></strong>
                        <p><?= nx_esc_html__('Selecione um item no canvas para editar os atributos.') ?></p>
                    </div>
                    <div class="builder-properties editor-item-properties" data-builder-properties>
                        <div class="builder-properties-empty"><?= nx_esc_html__('Selecione um item no canvas para editar.') ?></div>
                    </div>
                </section>

                <section class="editor-sidebar-panel" data-editor-sidebar-panel="structure" hidden>
                    <div class="editor-structure-shell" data-builder-structure>
                        <?= self::renderStructureTree(is_array($builderDocument['blocks'] ?? null) ? $builderDocument['blocks'] : []) ?>
                    </div>
                </section>

                <section class="editor-sidebar-panel" data-editor-sidebar-panel="document" hidden>
                    <div class="editor-sidebar-stack">
                        <details class="editor-accordion" open>
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('Conteudo') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('Conteudo') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body editor-accordion-body--grid">
                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="title"><?= nx_esc_html__('Titulo') ?></label>
                                    <input class="nx-input" id="title" name="title" value="<?= nx_esc_attr((string) ($form['title'] ?? '')) ?>" placeholder="<?= nx_esc_attr__('Titulo da pagina') ?>" required>
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="slug"><?= nx_esc_html__('Slug') ?></label>
                                    <input class="nx-input" id="slug" name="slug" value="<?= nx_esc_attr((string) ($form['slug'] ?? '')) ?>" placeholder="<?= nx_esc_attr__('ex: sobre') ?>">
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="folder_id"><?= nx_esc_html__('Pasta') ?></label>
                                    <select class="nx-select" id="folder_id" name="folder_id">
                                        <?php foreach ($folderOptions as $option): ?>
                                            <option value="<?= nx_esc_attr((string) ($option['value'] ?? '')) ?>" <?= (string) ($form['folder_id'] ?? '') === (string) ($option['value'] ?? '') ? 'selected' : '' ?>><?= nx_esc_html((string) ($option['label'] ?? '')) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="excerpt"><?= nx_esc_html__('Resumo') ?></label>
                                    <textarea class="nx-textarea" id="excerpt" name="excerpt" rows="4" placeholder="<?= nx_esc_attr__('Resumo curto da pagina ou do post...') ?>"><?= nx_esc_textarea((string) ($form['excerpt'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </details>

                        <details class="editor-accordion" open>
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('Publicacao') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('Publicacao') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body editor-accordion-body--grid">
                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="status"><?= nx_esc_html__('Status') ?></label>
                                    <select class="nx-select" id="status" name="status">
                                        <option value="draft" <?= ($form['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>><?= nx_esc_html__('Rascunho') ?></option>
                                        <option value="published" <?= ($form['status'] ?? 'draft') === 'published' ? 'selected' : '' ?>><?= nx_esc_html__('Publicado') ?></option>
                                    </select>
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="parent_id"><?= nx_esc_html__('Ascendente') ?></label>
                                    <select class="nx-select" id="parent_id" name="parent_id">
                                        <option value=""><?= nx_esc_html__('Nenhum') ?></option>
                                        <?php foreach ($pageOptions as $option): ?>
                                            <option value="<?= nx_esc_attr((string) ($option['id'] ?? '')) ?>" <?= (string) ($form['parent_id'] ?? '') === (string) ($option['id'] ?? '') ? 'selected' : '' ?>><?= nx_esc_html((string) ($option['title'] ?? '')) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="page_layout"><?= nx_esc_html__('Modelo') ?></label>
                                    <select class="nx-select" id="page_layout" name="page_layout">
                                        <option value="full" <?= ($form['page_layout'] ?? 'full') === 'full' ? 'selected' : '' ?>><?= nx_esc_html__('Sem sidebar esquerdo') ?></option>
                                        <option value="sidebar_left" <?= ($form['page_layout'] ?? 'full') === 'sidebar_left' ? 'selected' : '' ?>><?= nx_esc_html__('Com sidebar esquerdo') ?></option>
                                    </select>
                                </div>

                                <div class="editor-readonly-grid">
                                    <div class="editor-readonly">
                                        <span class="editor-readonly-label"><?= nx_esc_html__('Autor') ?></span>
                                        <strong class="editor-readonly-value"><?= nx_esc_html((string) ($page['author_name'] ?? $displayName)) ?></strong>
                                    </div>
                                    <div class="editor-readonly">
                                        <span class="editor-readonly-label"><?= nx_esc_html__('Atualizado') ?></span>
                                        <strong class="editor-readonly-value"><?= nx_esc_html((string) ($page['updated_at'] ?? nx__('Agora'))) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </details>

                        <details class="editor-accordion">
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('Midia') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('Midia') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body">
                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="featured_image"><?= nx_esc_html__('Imagem destacada') ?></label>
                                    <input class="nx-input" id="featured_image" name="featured_image" value="<?= nx_esc_attr((string) ($form['featured_image'] ?? '')) ?>" placeholder="<?= nx_esc_attr__('URL ou caminho da imagem') ?>">
                                </div>
                            </div>
                        </details>

                        <details class="editor-accordion">
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('SEO') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('SEO') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body editor-accordion-body--grid">
                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="seo_title"><?= nx_esc_html__('Titulo SEO') ?></label>
                                    <input class="nx-input" id="seo_title" name="seo_title" value="<?= nx_esc_attr((string) ($form['seo_title'] ?? '')) ?>" placeholder="<?= nx_esc_attr__('Titulo para buscadores') ?>">
                                </div>

                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="seo_description"><?= nx_esc_html__('Descricao SEO') ?></label>
                                    <textarea class="nx-textarea" id="seo_description" name="seo_description" rows="4" placeholder="<?= nx_esc_attr__('Descricao curta para buscadores...') ?>"><?= nx_esc_textarea((string) ($form['seo_description'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </details>

                        <details class="editor-accordion">
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('Discussao') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('Discussao') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body">
                                <div class="field nx-field editor-meta-item editor-meta-item--wide">
                                    <label class="nx-label" for="discussion_status"><?= nx_esc_html__('Comentarios') ?></label>
                                    <select class="nx-select" id="discussion_status" name="discussion_status">
                                        <option value="closed" <?= ($form['discussion_status'] ?? 'closed') === 'closed' ? 'selected' : '' ?>><?= nx_esc_html__('Fechado') ?></option>
                                        <option value="open" <?= ($form['discussion_status'] ?? 'closed') === 'open' ? 'selected' : '' ?>><?= nx_esc_html__('Aberto') ?></option>
                                    </select>
                                </div>
                            </div>
                        </details>

                        <details class="editor-accordion">
                            <summary class="editor-accordion-summary" title="<?= nx_esc_attr__('Plugins') ?>">
                                <span class="editor-accordion-title"><?= nx_esc_html__('Plugins') ?></span>
                                <span class="editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
                            </summary>
                            <div class="editor-accordion-body">
                                <div class="editor-plugin-regions">
                                    <?= nexus_render_region('pages.editor.sidebar', $context) ?>
                                </div>
                            </div>
                        </details>
                    </div>
                </section>
            </div>
        </div>
        <?= nexus_render_region('pages.editor.sidebar.after', $context) ?>
        <?php

        return (string) ob_get_clean();
    }
}

if (!class_exists(__NAMESPACE__ . '\\Sidebar', false)) {
    class_alias(Sidebar::class, __NAMESPACE__ . '\\Sidebar');
}
