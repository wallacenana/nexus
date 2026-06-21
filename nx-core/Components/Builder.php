<?php

namespace Nexus\Core\Components;

use Nexus\Core\Components\Builder\Widgets\Registry;
use Nexus\Core\Components\Icons;

class Builder
{
    /**
     * @var array<string, array<int, array{priority:int, callback:callable}>>
     */
    private static array $extensions = [];

    /**
     * @param mixed $source
     * @return array<string, mixed>
     */
    public static function document(mixed $source = null, string $title = '', array $settings = []): array
    {
        $document = [];

        if (is_array($source)) {
            $document = $source;
        } else {
            $raw = trim((string) $source);

            if ($raw !== '' && self::isJson($raw)) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $document = $decoded;
                }
            } elseif ($raw !== '') {
                $document = [
                    'version' => 1,
                    'type' => 'page',
                    'settings' => [],
                    'blocks' => [
                        [
                            'type' => 'html',
                            'content' => $raw,
                        ],
                    ],
                ];
            }
        }

        $document = array_merge([
            'version' => 1,
            'type' => 'page',
            'title' => $title,
            'settings' => [],
            'blocks' => [],
        ], $document);

        if (!is_array($document['settings'] ?? null)) {
            $document['settings'] = [];
        }

        $document['settings'] = array_merge(self::defaultSettings(), $document['settings'], $settings);
        $document['title'] = trim((string) ($document['title'] ?? $title));

        $blocks = is_array($document['blocks'] ?? null) ? $document['blocks'] : [];
        $document['blocks'] = [];

        foreach ($blocks as $block) {
            if (!is_array($block)) {
                continue;
            }

            $document['blocks'][] = self::normalizeBlock($block);
        }

        return $document;
    }

    /**
     * @param mixed $source
     */
    public static function encodeDocument(mixed $source = null, string $title = '', array $settings = []): string
    {
        $document = self::document($source, $title, $settings);

        return json_encode($document, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?: '{}';
    }

    public static function renderDocument(string $raw, array $context = []): string
    {
        $document = self::document($raw, (string) ($context['title'] ?? ''));
        $blocks = is_array($document['blocks'] ?? null) ? $document['blocks'] : [];

        if ($blocks === []) {
            return '';
        }

        $styles = self::renderDocumentStyles($blocks);
        $parts = [];

        if ($styles !== '') {
            $parts[] = '<style class="nx-builder-document-styles">' . nx_esc_html($styles) . '</style>';
        }

        $parts[] = '<section class="nx-builder-document">';

        foreach ($blocks as $block) {
            $rendered = self::renderBlock($block, $context);
            if ($rendered !== '') {
                $parts[] = $rendered;
            }
        }

        $parts[] = '</section>';

        return implode('', $parts);
    }

    /**
     * @param array<int, array<string, mixed>> $blocks
     */
    private static function renderDocumentStyles(array $blocks): string
    {
        $styles = [];

        self::appendDocumentStyles($blocks, $styles);

        return implode("\n", $styles);
    }

    /**
     * @param array<int, array<string, mixed>> $blocks
     * @param array<int, string> $styles
     */
    private static function appendDocumentStyles(array $blocks, array &$styles): void
    {
        foreach ($blocks as $block) {
            if (!is_array($block)) {
                continue;
            }

            $style = self::renderBlockStyles($block);
            if ($style !== '') {
                $styles[] = $style;
            }

            if (is_array($block['children'] ?? null) && $block['children'] !== []) {
                self::appendDocumentStyles($block['children'], $styles);
            }
        }
    }

    /**
     * @param array<string, mixed> $config
     */
    public static function editorCodeToggle(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $name = trim((string) ($config['name'] ?? 'body')) ?: 'body';
        $title = trim((string) ($config['title'] ?? ''));
        $source = $config['document'] ?? $config['value'] ?? '';
        $settings = is_array($config['settings'] ?? null) ? $config['settings'] : [];
        $document = self::document($source, $title, $settings);
        $encoded = self::encodeDocument($document);
        $context = is_array($config['context'] ?? null) ? $config['context'] : [];

        ob_start();
        ?>
        <?= nexus_render_region($screen . '.builder.code.before', $context) ?>
        <div class="builder-json-shell" data-builder-json-modal hidden aria-hidden="true">
            <div class="builder-json-overlay" data-builder-json-overlay></div>
            <div class="builder-json-modal" role="dialog" aria-modal="true" aria-labelledby="<?= nx_esc_attr($name) ?>-json-title">
                <div class="builder-json-head">
                    <div class="builder-json-copy">
                        <strong id="<?= nx_esc_attr($name) ?>-json-title"><?= nx_esc_html__('JSON') ?></strong>
                        <span><?= nx_esc_html__('Visualização do builder') ?></span>
                    </div>
                    <button class="icon-btn icon-only builder-json-close" type="button" data-builder-json-close aria-label="<?= nx_esc_attr__('Fechar') ?>" title="<?= nx_esc_attr__('Fechar') ?>">
                        <?= Icons::markup('close') ?>
                    </button>
                </div>
                <label class="nx-label builder-json-label" for="<?= nx_esc_attr($name) ?>"><?= nx_esc_html__('JSON bruto') ?></label>
                <textarea class="nx-textarea builder-source builder-json-source" id="<?= nx_esc_attr($name) ?>" name="<?= nx_esc_attr($name) ?>" data-builder-source spellcheck="false"><?= nx_esc_textarea($encoded) ?></textarea>
            </div>
        </div>
        <?= nexus_render_region($screen . '.builder.code.after', $context) ?>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $config
     */
    public static function editorSidebarModal(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $context = is_array($config['context'] ?? null) ? $config['context'] : [];

        ob_start();
        ?>
        <div class="builder-sidebar-shell" data-builder-sidebar-modal hidden aria-hidden="true">
            <div class="builder-sidebar-overlay" data-builder-sidebar-overlay></div>
            <div class="builder-sidebar-modal" role="dialog" aria-modal="true" aria-labelledby="<?= nx_esc_attr($screen) ?>-builder-sidebar-title">
                <?= nexus_render_region($screen . '.builder.sidebar_left.before', $context) ?>
                <div class="builder-sidebar-head">
                    <div class="builder-sidebar-copy">
                        <strong id="<?= nx_esc_attr($screen) ?>-builder-sidebar-title"><?= nx_esc_html__('Itens') ?></strong>
                    </div>
                    <button class="icon-btn icon-only builder-sidebar-close" type="button" data-builder-sidebar-close aria-label="<?= nx_esc_attr__('Fechar') ?>" title="<?= nx_esc_attr__('Fechar') ?>">
                        <?= Icons::markup('close') ?>
                    </button>
                </div>
                <div class="builder-toolbar-group builder-toolbar-group--stacked builder-sidebar-modal-list">
                    <?php foreach (self::blockTypes() as $type => $definition): ?>
                        <button class="builder-chip builder-chip--block" type="button" data-builder-add="<?= nx_esc_attr($type) ?>">
                            <?= Icons::markup((string) ($definition['icon'] ?? 'plus')) ?>
                            <span><?= nx_esc_html((string) ($definition['label'] ?? $type)) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <?= nexus_render_region($screen . '.builder.sidebar_left.after', $context) ?>
            </div>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $config
     */
    public static function editor(array $config = []): string
    {
        $screen = trim((string) ($config['screen'] ?? 'pages')) ?: 'pages';
        $name = trim((string) ($config['name'] ?? 'body')) ?: 'body';
        $title = trim((string) ($config['title'] ?? ''));
        $showSidebarLeft = ($config['show_sidebar_left'] ?? ($config['show_sidebar'] ?? true)) !== false;
        $showSidebarRight = ($config['show_sidebar_right'] ?? ($config['show_sidebar'] ?? true)) !== false;
        $sidebarLeftDrawer = ($config['sidebar_left_drawer'] ?? false) === true;
        $source = (string) ($config['document'] ?? $config['value'] ?? '');
        $document = self::document($source, $title, is_array($config['settings'] ?? null) ? $config['settings'] : []);
        $context = is_array($config['context'] ?? null) ? $config['context'] : [];
        $context['screen'] = $screen;
        $context['builder'] = $document;
        $showLeftPanel = $showSidebarLeft && !$sidebarLeftDrawer;
        $gridClasses = ['builder-grid'];
        if ($showLeftPanel && $showSidebarRight) {
            $gridClasses[] = 'builder-grid--dual';
        } elseif ($showLeftPanel) {
            $gridClasses[] = 'builder-grid--left';
        } elseif ($showSidebarRight) {
            $gridClasses[] = 'builder-grid--right';
        } else {
            $gridClasses[] = 'builder-grid--single';
        }

        ob_start();
        ?>
        <div class="builder-shell<?= ($showSidebarLeft || $showSidebarRight) ? '' : ' builder-shell--full' ?>" data-page-builder data-builder-name="<?= nx_esc_attr($name) ?>" data-builder-screen="<?= nx_esc_attr($screen) ?>" data-builder-types="<?= nx_esc_attr(self::encodeCatalog(Registry::definitions())) ?>" data-builder-icons="<?= nx_esc_attr(self::encodeCatalog(Icons::catalog())) ?>">
            <?= nexus_render_region($screen . '.builder.before', $context) ?>
            <style data-builder-generated-styles></style>

            <div class="<?= nx_esc_attr(implode(' ', $gridClasses)) ?>">
                <?php if ($showLeftPanel): ?>
                    <aside class="panel builder-sidebar-panel builder-sidebar-panel--left">
                    </aside>
                <?php endif; ?>

                <section class="panel builder-canvas-panel">
                    <?= nexus_render_region($screen . '.builder.canvas.before', $context) ?>
                    <div class="builder-canvas-stage">
                        <div class="builder-empty" data-builder-empty data-builder-sidebar-open role="button" tabindex="0" aria-label="<?= nx_esc_attr__('Adicionar widget') ?>" title="<?= nx_esc_attr__('Adicionar widget') ?>">
                            <button class="builder-empty-add" type="button" aria-hidden="true" tabindex="-1">
                                <?= Icons::markup('plus') ?>
                            </button>
                        </div>
                        <div class="builder-canvas-list builder-block-list" data-builder-block-list></div>
                    </div>
                    <?= nexus_render_region($screen . '.builder.canvas.after', $context) ?>
                </section>

                <?php if ($showSidebarRight): ?>
                    <aside class="panel builder-sidebar-panel builder-sidebar-panel--right">
                        <?= nexus_render_region($screen . '.builder.sidebar_right.before', $context) ?>
                        <div class="builder-properties-panel">
                            <div class="builder-panel-head">
                                <div>
                                    <h3><?= nx_esc_html__('Propriedades') ?></h3>
                                    <p><?= nx_esc_html__('Selecione um item no canvas para editar os atributos.') ?></p>
                                </div>
                                <div class="builder-counter" data-builder-properties-count><?= nx_esc_html((string) count($document['blocks'])) ?> <?= nx_esc_html__('itens') ?></div>
                            </div>
                            <div class="builder-properties" data-builder-properties>
                                <div class="builder-properties-empty"><?= nx_esc_html__('Selecione um item no canvas para editar.') ?></div>
                            </div>
                        </div>
                        <?= nexus_render_region($screen . '.builder.sidebar_right.after', $context) ?>
                    </aside>
                <?php endif; ?>
            </div>

            <?= self::editorCodeToggle([
                'name' => $name,
                'document' => $document,
                'title' => $title,
                'settings' => is_array($config['settings'] ?? null) ? $config['settings'] : [],
                'context' => $context,
            ]) ?>

            <?php if ($sidebarLeftDrawer): ?>
                <?= self::editorSidebarModal([
                    'screen' => $screen,
                    'context' => $context,
                ]) ?>
            <?php endif; ?>

            <?= nexus_render_region($screen . '.builder.after', $context) ?>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function renderBlock(array $block, array $context = []): string
    {
        $block = self::normalizeBlock($block);
        $type = (string) ($block['type'] ?? 'text');
        $block = self::applyExtensions($type, $block);

        return Registry::render($block, $context);
    }

    /**
     * @param array<string, mixed> $block
     * @return array<string, mixed>
     */
    public static function normalizeBlock(array $block): array
    {
        return Registry::normalize($block);
    }

    /**
     * @param mixed $children
     * @return array<int, array<string, mixed>>
     */
    private static function normalizeChildren($children): array
    {
        if (!is_array($children)) {
            return [];
        }

        $normalized = [];
        foreach ($children as $child) {
            if (is_array($child)) {
                $normalized[] = self::normalizeBlock($child);
            }
        }

        return $normalized;
    }

    /**
     * @return array<string, array{label:string, icon:string}>
     */
    public static function blockTypes(): array
    {
        return Registry::catalog();
    }

    /**
     * @return array<string, mixed>
     */
    private static function defaultSettings(): array
    {
        return [
            'layout' => 'full',
            'amp' => true,
            'colors' => [],
            'effects' => [],
        ];
    }

    /**
     * @param array<string, mixed> $catalog
     */
    private static function encodeCatalog(array $catalog): string
    {
        return base64_encode((string) json_encode($catalog, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}');
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function blockId(array $block): string
    {
        $id = trim((string) ($block['id'] ?? ''));

        if ($id !== '') {
            return $id;
        }

        $hash = hash('sha1', json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');

        return substr($hash, 0, 16);
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function blockItemClass(array $block): string
    {
        $id = self::blockId($block);
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $id) ?? $id);
        $slug = trim($slug, '-');

        if ($slug === '') {
            $slug = substr(hash('sha1', $id), 0, 12);
        }

        return 'nx-item-' . $slug;
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function blockInnerClass(array $block): string
    {
        return self::blockItemClass($block) . '__inner';
    }

    /**
     * @param array<string, mixed> $block
     * @param array<int, string> $classes
     */
    private static function blockClass(array $block, array $classes): string
    {
        $base = array_values(array_filter(array_map(static fn ($class) => trim((string) $class), $classes)));
        $extra = trim((string) ($block['css_class'] ?? ''));
        $base[] = self::blockItemClass($block);

        if ($extra !== '') {
            $base[] = $extra;
        }

        return implode(' ', array_values(array_unique(array_filter($base, static fn ($class) => $class !== ''))));
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderHeading(array $block): string
    {
        $level = max(1, min(6, (int) ($block['level'] ?? 2)));
        $text = trim((string) ($block['text'] ?? ''));

        if ($text === '') {
            return '';
        }

        return '<h' . $level . ' class="' . nx_esc_attr(self::blockClass($block, ['nexus-heading-default', 'nx-builder-heading'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">' . self::renderRichTextContent($text) . '</h' . $level . '>';
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function containerStyle(array $block): string
    {
        $tag = in_array(($block['tag'] ?? 'div'), ['div', 'section'], true) ? (string) ($block['tag'] ?? 'div') : 'div';
        $display = in_array(($block['display'] ?? $block['layout'] ?? 'flex'), ['block', 'flex', 'grid'], true) ? (string) ($block['display'] ?? $block['layout'] ?? 'flex') : 'flex';
        $width = trim((string) ($block['width'] ?? ''));
        $styles = [
            'display:' . $display,
        ];

        if ($tag === 'section') {
            $sectionWidth = $width !== '' ? $width : '1040px';
            $styles[] = 'width:100%';
            $styles[] = 'max-width:' . $sectionWidth;
            $styles[] = 'margin-left:auto';
            $styles[] = 'margin-right:auto';
        } elseif ($width !== '') {
            $styles[] = 'width:' . $width;
        } else {
            $styles[] = 'width:100%';
        }

        $backgroundColor = trim((string) ($block['background_color'] ?? ''));
        $backgroundImage = trim((string) ($block['background_image'] ?? ''));
        $padding = trim((string) ($block['padding'] ?? ''));
        $margin = trim((string) ($block['margin'] ?? ''));
        $border = trim((string) ($block['border'] ?? ''));

        if ($backgroundColor !== '') {
            $styles[] = 'background-color:' . $backgroundColor;
        }

        if ($backgroundImage !== '') {
            $styles[] = 'background-image:url("' . $backgroundImage . '")';
            $styles[] = 'background-repeat:no-repeat';
            $styles[] = 'background-position:center center';
            $styles[] = 'background-size:cover';
        }

        if ($padding !== '') {
            $styles[] = 'padding:' . $padding;
        }

        if ($margin !== '') {
            $styles[] = 'margin:' . $margin;
        }

            if ($border !== '') {
                $styles[] = 'border:' . $border;
            }

            $hasChildren = !empty($block['children']) && is_array($block['children']);
            $hasContent = trim((string) ($block['content'] ?? '')) !== '';

            if ($display === 'flex') {
                $styles[] = 'flex-direction:column';
            } elseif ($display === 'grid') {
                $styles[] = 'grid-template-columns:repeat(auto-fit,minmax(240px,1fr))';
        }

        $gap = max(0, (int) ($block['gap'] ?? 16));
        if ($gap > 0 && ($display === 'flex' || $display === 'grid')) {
            $styles[] = 'gap:' . $gap . 'px';
        }

        return implode(';', $styles) . ';';
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderBlockStyles(array $block): string
    {
        $block = self::normalizeBlock($block);
        $styles = Registry::styles($block);
        $rules = self::compileStyleRules($styles['outer'] ?? []);
        $innerRules = self::compileStyleRules($styles['inner'] ?? []);

        if ($rules === [] && $innerRules === []) {
            return '';
        }

        $selector = '.' . self::blockItemClass($block);
        $innerSelector = $selector . ' > .' . self::blockInnerClass($block);

        $output = $selector . '{' . implode(';', $rules) . ';}';
        if ($innerRules !== []) {
            $output .= $innerSelector . '{' . implode(';', $innerRules) . ';}';
        }

        return $output;
    }

    /**
     * @param array<int, mixed> $rules
     * @return array<int, string>
     */
    private static function compileStyleRules(array $rules): array
    {
        $compiled = [];

        foreach ($rules as $rule) {
            $compiledRule = self::compileStyleRule($rule);
            if ($compiledRule !== '') {
                $compiled[] = $compiledRule;
            }
        }

        return array_values(array_unique($compiled));
    }

    /**
     * @param mixed $rule
     */
    private static function compileStyleRule($rule): string
    {
        if (is_string($rule)) {
            $rule = trim($rule);
            return $rule !== '' ? $rule : '';
        }

        if (is_array($rule)) {
            if (isset($rule['property'], $rule['value'])) {
                $property = trim((string) $rule['property']);
                $value = trim((string) $rule['value']);
                return $property !== '' && $value !== '' ? $property . ':' . $value : '';
            }

            $compiled = [];
            foreach ($rule as $property => $value) {
                $property = trim((string) $property);
                $value = trim((string) $value);
                if ($property !== '' && $value !== '') {
                    $compiled[] = $property . ':' . $value;
                }
            }

            return implode(';', $compiled);
        }

        return '';
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderContainer(array $block): string
    {
        $content = trim((string) ($block['content'] ?? ''));
        $children = is_array($block['children'] ?? null) ? $block['children'] : [];
        $tag = in_array(($block['tag'] ?? 'div'), ['div', 'section'], true) ? (string) ($block['tag'] ?? 'div') : 'div';
        $display = in_array(($block['display'] ?? $block['layout'] ?? 'flex'), ['block', 'flex', 'grid'], true) ? (string) ($block['display'] ?? $block['layout'] ?? 'flex') : 'flex';
        $innerClass = self::blockClass($block, ['nexus-div-default__inner', 'nx-builder-container-inner', self::blockInnerClass($block)]);
        $attributes = [
            'class="' . nx_esc_attr(self::blockClass($block, ['nexus-div-default', 'nx-builder-container', 'nx-builder-container--' . $display])) . '"',
            'data-item-id="' . nx_esc_attr(self::blockId($block)) . '"',
        ];

        $parts = ['<' . $tag . ' ' . implode(' ', $attributes) . '>'];
        $parts[] = '<div class="' . nx_esc_attr($innerClass) . '">';

        if ($content !== '') {
            $parts[] = nl2br(nx_esc_html($content));
        }

        if ($children !== []) {
            $parts[] = self::renderBlockList($children);
        }

        $parts[] = '</div>';
        $parts[] = '</' . $tag . '>';

        return implode('', $parts);
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderColumn(array $block): string
    {
        return self::renderContainer($block);
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderSection(array $block): string
    {
        return self::renderContainer($block);
    }

    /**
     * @param array<int, array<string, mixed>> $blocks
     */
    private static function renderBlockList(array $blocks): string
    {
        $output = [];
        foreach ($blocks as $block) {
            $rendered = self::renderBlock($block);
            if ($rendered !== '') {
                $output[] = $rendered;
            }
        }

        return implode('', $output);
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderText(array $block): string
    {
        $content = trim((string) ($block['content'] ?? ''));

        if ($content === '') {
            return '';
        }

        return '<div class="' . nx_esc_attr(self::blockClass($block, ['nexus-text-default', 'nx-builder-text'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">' . self::renderRichTextContent($content) . '</div>';
    }

    /**
     * @param string $content
     */
    private static function renderRichTextContent(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            return '';
        }

        if (preg_match('/<[^>]+>/', $content) !== 1) {
            return nl2br(nx_esc_html($content));
        }

        $content = preg_replace('~<(script|style)\b[^>]*>.*?</\1>~is', '', $content) ?? $content;
        $content = strip_tags($content, '<br><strong><b><em><i><u><a>');

        $content = preg_replace_callback('~<a\b([^>]*)>(.*?)</a>~is', static function (array $matches): string {
            $attributes = (string) ($matches[1] ?? '');
            $inner = (string) ($matches[2] ?? '');
            $href = '#';

            if (preg_match('~href\s*=\s*(["\'])(.*?)\1~i', $attributes, $hrefMatches) === 1) {
                $href = nx_esc_url((string) ($hrefMatches[2] ?? '#'));
            }

            $inner = strip_tags($inner, '<strong><b><em><i><u><br>');

            return '<a href="' . nx_esc_attr($href) . '" rel="noreferrer noopener">' . $inner . '</a>';
        }, $content) ?? $content;

        return $content;
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderHtml(array $block): string
    {
        $content = trim((string) ($block['content'] ?? ''));

        return $content !== '' ? '<div class="' . nx_esc_attr(self::blockClass($block, ['nexus-html-default', 'nx-builder-html'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">' . $content . '</div>' : '';
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderButton(array $block): string
    {
        $label = trim((string) ($block['label'] ?? ''));
        $url = trim((string) ($block['url'] ?? ''));
        $variant = in_array(($block['variant'] ?? 'primary'), ['primary', 'ghost', 'soft'], true) ? (string) ($block['variant'] ?? 'primary') : 'primary';
        $target = ($block['target'] ?? '') === '_blank' ? ' target="_blank" rel="noreferrer noopener"' : '';

        if ($label === '' || $url === '') {
            return '';
        }

        return '<a class="' . nx_esc_attr(self::blockClass($block, ['nexus-button-default', 'nx-builder-button', 'nx-builder-button--' . $variant])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '" href="' . nx_esc_url($url) . '"' . $target . '>' . nx_esc_html($label) . '</a>';
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderImage(array $block): string
    {
        $src = trim((string) ($block['src'] ?? ''));
        if ($src === '') {
            return '';
        }

        $alt = trim((string) ($block['alt'] ?? ''));
        $caption = trim((string) ($block['caption'] ?? ''));
        $width = max(1, (int) ($block['width'] ?? 1200));
        $height = max(1, (int) ($block['height'] ?? 675));

        $output = '<figure class="' . nx_esc_attr(self::blockClass($block, ['nexus-image-default', 'nx-builder-media'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">';
        $output .= '<img src="' . nx_esc_url($src) . '" alt="' . nx_esc_attr($alt) . '" width="' . nx_esc_attr((string) $width) . '" height="' . nx_esc_attr((string) $height) . '" loading="lazy" decoding="async">';

        if ($caption !== '') {
            $output .= '<figcaption>' . nx_esc_html($caption) . '</figcaption>';
        }

        $output .= '</figure>';

        return $output;
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function renderSpacer(array $block): string
    {
        $height = max(0, (int) ($block['height'] ?? 32));

        return $height > 0 ? '<div class="' . nx_esc_attr(self::blockClass($block, ['nexus-spacer-default', 'nx-builder-spacer'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '"></div>' : '';
    }

    private static function isJson(string $raw): bool
    {
        $first = ltrim($raw);

        return $first !== '' && (str_starts_with($first, '{') || str_starts_with($first, '['));
    }

    /**
     * @var array<string, array<int, array{priority:int, callback:callable}>>
     */
    public static function extend(string $blockType, callable $callback, int $priority = 10): void
    {
        $blockType = trim($blockType);
        if ($blockType === '') {
            return;
        }

        self::$extensions[$blockType][] = [
            'priority' => $priority,
            'callback' => $callback,
        ];
    }

    /**
     * @param array<string, mixed> $block
     * @return array<string, mixed>
     */
    private static function applyExtensions(string $blockType, array $block): array
    {
        $extensions = self::$extensions[$blockType] ?? [];
        if ($extensions === []) {
            return $block;
        }

        usort($extensions, static fn(array $left, array $right): int => $left['priority'] <=> $right['priority']);

        foreach ($extensions as $item) {
            $result = ($item['callback'])($block, $blockType);
            if (is_array($result)) {
                $block = array_replace_recursive($block, $result);
            }
        }

        return $block;
    }
}

if (!class_exists('NX_Builder', false)) {
    class_alias(Builder::class, 'NX_Builder');
}

if (!function_exists('nexus_extend_builder')) {
    /**
     * @param callable(array<string, mixed>, string): (array<string, mixed>|null) $callback
     */
    function nexus_extend_builder(string $blockType, callable $callback, int $priority = 10): void
    {
        Builder::extend($blockType, $callback, $priority);
    }
}
