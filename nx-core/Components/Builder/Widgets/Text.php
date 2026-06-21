<?php

namespace Nexus\Core\Components\Builder\Widgets;

use Nexus\Core\Components\Background;
use Nexus\Core\Components\Tipografia;

final class Text extends Widget
{
    public static function type(): string
    {
        return 'text';
    }

    public static function label(): string
    {
        return nx__('Texto');
    }

    public static function icon(): string
    {
        return 'text';
    }

    public static function defaults(): array
    {
        return array_merge([
            'type' => 'text',
            'tag' => 'p',
            'content' => 'Seu texto aqui',
            'text_align' => 'left',
        ], Background::defaults());
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function controls(): array
    {
        $typographyDefaults = Tipografia::defaultsForTag('p');

        return [
            'content' => [
                [
                    'type' => 'group',
                    'label' => nx__('Texto'),
                    'open' => false,
                    'sections' => [
                        [
                            'label' => nx__('Conteúdo'),
                            'controls' => [
                                [
                                    'type' => 'wysiwyg',
                                    'label' => nx__('Texto'),
                                    'key' => 'content',
                                    'value' => 'Seu texto aqui',
                                    'placeholder' => nx__('Digite o texto aqui'),
                                    'tag_key' => 'tag',
                                    'tag_options' => [
                                        ['value' => 'p', 'label' => nx__('Parágrafo')],
                                        ['value' => 'h1', 'label' => 'H1'],
                                        ['value' => 'h2', 'label' => 'H2'],
                                        ['value' => 'h3', 'label' => 'H3'],
                                        ['value' => 'h4', 'label' => 'H4'],
                                        ['value' => 'h5', 'label' => 'H5'],
                                        ['value' => 'h6', 'label' => 'H6'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'style' => [
                [
                    'type' => 'icon-choice',
                    'label' => nx__('Alinhamento'),
                    'key' => 'text_align',
                    'value' => 'left',
                    'options' => [
                        ['value' => 'left', 'label' => nx__('Esquerda'), 'icon' => 'textLeft'],
                        ['value' => 'center', 'label' => nx__('Centro'), 'icon' => 'textCenter'],
                        ['value' => 'right', 'label' => nx__('Direita'), 'icon' => 'textRight'],
                        ['value' => 'justify', 'label' => nx__('Justificado'), 'icon' => 'textJustify'],
                    ],
                ],
                [
                    'type' => 'group',
                    'label' => nx__('Tipografia'),
                    'open' => false,
                    'sections' => [
                        [
                            'controls' => [
                                [
                                    'type' => 'select',
                                    'label' => nx__('Família'),
                                    'key' => 'font_family',
                                    'value' => $typographyDefaults['font_family'],
                                    'options' => Tipografia::families(),
                                ],
                                [
                                    'type' => 'unit-field',
                                    'label' => nx__('Tamanho'),
                                    'key' => 'font_size',
                                    'unit_key' => 'font_size_unit',
                                    'value' => $typographyDefaults['font_size'],
                                    'unit' => $typographyDefaults['font_size_unit'],
                                    'min' => 0,
                                    'max' => 300,
                                    'step' => 1,
                                    'options' => Tipografia::fontSizeUnitOptions(),
                                ],
                                [
                                    'type' => 'select',
                                    'label' => nx__('Peso'),
                                    'key' => 'font_weight',
                                    'value' => $typographyDefaults['font_weight'],
                                    'options' => Tipografia::weightOptions(),
                                ],
                                [
                                    'type' => 'select',
                                    'label' => nx__('Transformação'),
                                    'key' => 'text_transform',
                                    'value' => $typographyDefaults['text_transform'],
                                    'options' => Tipografia::transformOptions(),
                                ],
                                [
                                    'type' => 'select',
                                    'label' => nx__('Estilo'),
                                    'key' => 'font_style',
                                    'value' => $typographyDefaults['font_style'],
                                    'options' => Tipografia::styleOptions(),
                                ],
                                [
                                    'type' => 'select',
                                    'label' => nx__('Decoração'),
                                    'key' => 'text_decoration',
                                    'value' => $typographyDefaults['text_decoration'],
                                    'options' => Tipografia::decorationOptions(),
                                ],
                                [
                                    'type' => 'unit-field',
                                    'label' => nx__('Altura da linha'),
                                    'key' => 'line_height',
                                    'unit_key' => 'line_height_unit',
                                    'value' => $typographyDefaults['line_height'],
                                    'unit' => $typographyDefaults['line_height_unit'],
                                    'min' => 0.5,
                                    'max' => 4,
                                    'step' => 0.05,
                                    'options' => Tipografia::lineHeightUnitOptions(),
                                ],
                                [
                                    'type' => 'unit-field',
                                    'label' => nx__('Espaçamento entre letras'),
                                    'key' => 'letter_spacing',
                                    'unit_key' => 'letter_spacing_unit',
                                    'value' => $typographyDefaults['letter_spacing'],
                                    'unit' => $typographyDefaults['letter_spacing_unit'],
                                    'min' => -10,
                                    'max' => 10,
                                    'step' => 0.05,
                                    'options' => Tipografia::spacingUnitOptions(),
                                ],
                                [
                                    'type' => 'unit-field',
                                    'label' => nx__('Espaçamento entre palavras'),
                                    'key' => 'word_spacing',
                                    'unit_key' => 'word_spacing_unit',
                                    'value' => $typographyDefaults['word_spacing'],
                                    'unit' => $typographyDefaults['word_spacing_unit'],
                                    'min' => -10,
                                    'max' => 10,
                                    'step' => 0.05,
                                    'options' => Tipografia::spacingUnitOptions(),
                                ],
                            ],
                        ],
                    ],
                ],
                Background::control(),
            ],
            'css' => [
                [
                    'type' => 'field',
                    'label' => nx__('Classe CSS'),
                    'key' => 'css_class',
                    'value' => '',
                    'placeholder' => 'minha-classe',
                ],
                [
                    'type' => 'textarea',
                    'label' => nx__('CSS'),
                    'key' => 'custom_css',
                    'value' => '',
                    'placeholder' => '.minha-classe { }',
                ],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $block
     */
    public static function normalize(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'text',
        ]);

        if (isset($normalized['level'])) {
            $level = max(1, min(6, (int) ($normalized['level'] ?? 2)));
            $normalized['tag'] = $normalized['tag'] ?? 'h' . $level;
            unset($normalized['level']);
        }

        $normalized['tag'] = self::normalizeTag((string) ($normalized['tag'] ?? 'p'));
        $normalized['content'] = (string) ($normalized['content'] ?? $normalized['text'] ?? '');
        $normalized['text_align'] = in_array(($normalized['text_align'] ?? 'left'), ['left', 'center', 'right', 'justify'], true) ? (string) ($normalized['text_align'] ?? 'left') : 'left';

        return $normalized;
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        $normalized = self::normalize($block);
        $typography = Tipografia::styles($normalized);
        $outer = array_merge(['margin:0'], $typography['outer'] ?? []);

        return [
            'outer' => $outer,
            'inner' => [],
        ];
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $normalized = self::normalize($block);
        $content = trim((string) ($normalized['content'] ?? ''));
        $tag = self::normalizeTag((string) ($normalized['tag'] ?? 'p'));

        if ($content === '') {
            return '';
        }

        return '<' . $tag . ' class="' . nx_esc_attr(self::blockClass($normalized, ['nexus-text-default', 'nx-builder-text'])) . '" data-item-id="' . nx_esc_attr(self::blockId($normalized)) . '">' . self::renderContentHtml($content) . '</' . $tag . '>';
    }

    private static function renderContentHtml(string $content): string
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

    private static function normalizeTag(string $tag): string
    {
        $tag = strtolower(trim($tag));

        if ($tag === 'p') {
            return 'p';
        }

        if (preg_match('/^h([1-6])$/', $tag, $matches) === 1) {
            return 'h' . $matches[1];
        }

        return 'p';
    }
}
