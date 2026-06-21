<?php

namespace Nexus\Core\Components\Builder\Widgets;

use Nexus\Core\Components\Spacing;
use Nexus\Core\Components\Background;

final class Div extends Widget
{
    public static function type(): string
    {
        return 'container';
    }

    public static function label(): string
    {
        return nx__('Div');
    }

    public static function icon(): string
    {
        return 'container';
    }

    public static function defaults(): array
    {
        return array_merge([
            'type' => 'container',
            'tag' => 'div',
            'display' => 'flex',
            'layout' => 'flex',
            'direction' => 'column',
            'justify_content' => 'flex-start',
            'align_items' => 'stretch',
            'text_align' => 'left',
            'grid_template_columns' => 'repeat(auto-fit,minmax(240px,1fr))',
            'justify_items' => 'stretch',
            'gap' => 16,
            'width' => '100%',
            'width_value' => 100,
            'width_unit' => '%',
            'padding_top' => '',
            'padding_right' => '',
            'padding_bottom' => '',
            'padding_left' => '',
            'margin_top' => '',
            'margin_right' => '',
            'margin_bottom' => '',
            'margin_left' => '',
            'padding' => '',
            'margin' => '',
            'border' => '',
            'title' => '',
            'content' => '',
            'children' => [],
        ], Background::defaults());
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function controls(): array
    {
        return [
            'content' => [
                [
                    'type' => 'icon-choice',
                    'label' => nx__('Tipo'),
                    'key' => 'tag',
                    'value' => 'div',
                    'options' => [
                        ['value' => 'div', 'label' => 'div', 'icon' => 'tagDiv'],
                        ['value' => 'section', 'label' => 'section', 'icon' => 'tagSection'],
                    ],
                ],
                [
                    'type' => 'unit-field',
                    'label' => nx__('Largura'),
                    'key' => 'width_value',
                    'unit_key' => 'width_unit',
                    'value' => 100,
                    'unit' => '%',
                    'max' => 1920,
                    'options' => [
                        ['value' => '%', 'label' => '%', 'icon' => 'unitPercent'],
                        ['value' => 'px', 'label' => 'px', 'icon' => 'unitPx'],
                        ['value' => 'em', 'label' => 'em', 'icon' => 'unitEm'],
                        ['value' => 'rem', 'label' => 'rem', 'icon' => 'unitRem'],
                        ['value' => 'vw', 'label' => 'vw', 'icon' => 'unitVw'],
                    ],
                ],
            ],
            'style' => [
                Background::control(),
                Spacing::control(),
                [
                    'type' => 'group',
                    'label' => nx__('Layout'),
                    'sections' => [
                        [
                            'controls' => [
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Display'),
                                    'key' => 'display',
                                    'value' => 'flex',
                                    'options' => [
                                        ['value' => 'block', 'label' => nx__('Bloco'), 'icon' => 'displayBlock'],
                                        ['value' => 'flex', 'label' => nx__('Flex'), 'icon' => 'displayFlex'],
                                        ['value' => 'grid', 'label' => nx__('Grid'), 'icon' => 'displayGrid'],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'when' => [
                                'display' => 'flex',
                            ],
                            'label' => nx__('Flex'),
                            'controls' => [
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Direcao'),
                                    'key' => 'direction',
                                    'value' => 'column',
                                    'options' => [
                                        ['value' => 'row', 'label' => nx__('Linha'), 'icon' => 'right'],
                                        ['value' => 'row-reverse', 'label' => nx__('Linha invertida'), 'icon' => 'left'],
                                        ['value' => 'column', 'label' => nx__('Coluna'), 'icon' => 'down'],
                                        ['value' => 'column-reverse', 'label' => nx__('Coluna invertida'), 'icon' => 'up'],
                                    ],
                                ],
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Justificar conteudo'),
                                    'key' => 'justify_content',
                                    'value' => 'flex-start',
                                    'options' => [
                                        ['value' => 'flex-start', 'label' => nx__('Inicio'), 'icon' => 'justifyStart'],
                                        ['value' => 'center', 'label' => nx__('Centro'), 'icon' => 'justifyCenter'],
                                        ['value' => 'flex-end', 'label' => nx__('Fim'), 'icon' => 'justifyEnd'],
                                        ['value' => 'space-between', 'label' => nx__('Entre'), 'icon' => 'justifyBetween'],
                                        ['value' => 'space-around', 'label' => nx__('Ao redor'), 'icon' => 'justifyAround'],
                                        ['value' => 'space-evenly', 'label' => nx__('Uniforme'), 'icon' => 'justifyEvenly'],
                                    ],
                                ],
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Alinhar itens'),
                                    'key' => 'align_items',
                                    'value' => 'stretch',
                                    'options' => [
                                        ['value' => 'stretch', 'label' => nx__('Esticar'), 'icon' => 'alignStretch'],
                                        ['value' => 'flex-start', 'label' => nx__('Inicio'), 'icon' => 'alignStart'],
                                        ['value' => 'center', 'label' => nx__('Centro'), 'icon' => 'alignCenter'],
                                        ['value' => 'flex-end', 'label' => nx__('Fim'), 'icon' => 'alignEnd'],
                                        ['value' => 'baseline', 'label' => nx__('Linha de base'), 'icon' => 'alignBaseline'],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'when' => [
                                'display' => 'block',
                            ],
                            'label' => nx__('Bloco'),
                            'controls' => [
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Alinhamento do texto'),
                                    'key' => 'text_align',
                                    'value' => 'left',
                                    'options' => [
                                        ['value' => 'left', 'label' => nx__('Esquerda'), 'icon' => 'textLeft'],
                                        ['value' => 'center', 'label' => nx__('Centro'), 'icon' => 'textCenter'],
                                        ['value' => 'right', 'label' => nx__('Direita'), 'icon' => 'textRight'],
                                        ['value' => 'justify', 'label' => nx__('Justificado'), 'icon' => 'textJustify'],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'when' => [
                                'display' => 'grid',
                            ],
                            'label' => nx__('Grid'),
                            'controls' => [
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Templates'),
                                    'key' => 'grid_template_columns',
                                    'value' => 'repeat(auto-fit,minmax(240px,1fr))',
                                    'options' => [
                                        ['value' => 'repeat(auto-fit,minmax(240px,1fr))', 'label' => nx__('Auto'), 'icon' => 'gridAuto'],
                                        ['value' => 'repeat(2,minmax(0,1fr))', 'label' => '2', 'icon' => 'grid2'],
                                        ['value' => 'repeat(3,minmax(0,1fr))', 'label' => '3', 'icon' => 'grid3'],
                                        ['value' => 'repeat(4,minmax(0,1fr))', 'label' => '4', 'icon' => 'grid4'],
                                    ],
                                ],
                                [
                                    'type' => 'icon-choice',
                                    'label' => nx__('Alinhamento do grid'),
                                    'key' => 'justify_items',
                                    'value' => 'stretch',
                                    'options' => [
                                        ['value' => 'stretch', 'label' => nx__('Esticar'), 'icon' => 'alignStretch'],
                                        ['value' => 'start', 'label' => nx__('Inicio'), 'icon' => 'alignStart'],
                                        ['value' => 'center', 'label' => nx__('Centro'), 'icon' => 'alignCenter'],
                                        ['value' => 'end', 'label' => nx__('Fim'), 'icon' => 'alignEnd'],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'label' => nx__('Borda'),
                            'controls' => [
                                [
                                    'type' => 'field',
                                    'label' => nx__('Border'),
                                    'key' => 'border',
                                    'value' => '',
                                    'placeholder' => '1px solid #e5e7eb',
                                ],
                            ],
                        ],
                    ],
                ],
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
     * @return array<string, mixed>
     */
    public static function prepare(array $block): array
    {
        return Prepare::block(self::controls(), $block, self::defaults());
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'container',
        ]);
        $tag = in_array(($normalized['tag'] ?? 'div'), ['div', 'section'], true) ? (string) ($normalized['tag'] ?? 'div') : 'div';
        $display = in_array(($normalized['display'] ?? $normalized['layout'] ?? 'flex'), ['block', 'flex', 'grid'], true) ? (string) ($normalized['display'] ?? $normalized['layout'] ?? 'flex') : 'flex';
        $spacingRules = Spacing::styleRules($normalized);
        $width = trim((string) ($normalized['width'] ?? ''));
        $widthValue = max(0, min(1920, (int) ($normalized['width_value'] ?? 0)));
        $widthUnit = in_array((string) ($normalized['width_unit'] ?? ''), ['%', 'px', 'em', 'rem', 'vw'], true) ? (string) ($normalized['width_unit'] ?? '') : ($tag === 'section' ? '%' : 'px');
        if ($widthValue > 0) {
            $width = $widthValue . $widthUnit;
        }

        $outer = array_values(array_filter(array_merge(
            [
                self::rule('display', 'block'),
                self::rule('width', $tag === 'section' ? '100%' : ($width !== '' ? $width : '100%')),
            ],
            $spacingRules,
            [
                trim((string) ($normalized['border'] ?? '')) !== '' ? self::rule('border', (string) $normalized['border']) : '',
                self::rule('min-height', (!empty($normalized['children']) || trim((string) ($normalized['content'] ?? '')) !== '') ? '0' : '80px'),
            ]
        )));

        $inner = array_values(array_filter(array_merge(
            [
                self::rule('width', '100%'),
            ],
            $display === 'flex' ? [
                self::rule('display', 'flex'),
                self::rule('flex-direction', (string) ($normalized['direction'] ?? 'column')),
                self::rule('justify-content', (string) ($normalized['justify_content'] ?? 'flex-start')),
                self::rule('align-items', (string) ($normalized['align_items'] ?? 'stretch')),
            ] : [],
            $display === 'block' ? [
                self::rule('display', 'block'),
                self::rule('text-align', (string) ($normalized['text_align'] ?? 'left')),
            ] : [],
            $display === 'grid' ? [
                self::rule('display', 'grid'),
                self::rule('grid-template-columns', (string) ($normalized['grid_template_columns'] ?? 'repeat(auto-fit,minmax(240px,1fr))')),
                self::rule('justify-items', (string) ($normalized['justify_items'] ?? 'stretch')),
                self::rule('align-items', (string) ($normalized['align_items'] ?? 'stretch')),
            ] : [],
            ((int) ($normalized['gap'] ?? 0) > 0 && in_array($display, ['flex', 'grid'], true)) ? [self::rule('gap', (int) $normalized['gap'] . 'px')] : [],
            [
                self::rule('max-width', $tag === 'section' ? ($width !== '' ? $width : '100%') : '100%'),
                $tag === 'section' ? self::rule('margin-left', 'auto') : '',
                $tag === 'section' ? self::rule('margin-right', 'auto') : '',
            ]
        )));

        return [
            'outer' => $outer,
            'inner' => $inner,
        ];
    }
        
    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $block = self::prepare($block);
        $tag = (string) ($block['tag'] ?? 'div');
        $content = trim((string) ($block['content'] ?? ''));

        return self::renderShell(
            $block,
            $tag,
            ['nexus-div-default', 'nx-builder-container', 'nx-builder-container--' . (string) ($block['display'] ?? 'flex')],
            $content !== '' ? nl2br(nx_esc_html($content)) : '',
            $childrenHtml,
            'nexus-div-default__inner nx-builder-container-inner'
        );
    }

    /**
     * @param string $property
     * @param mixed $value
     */
    private static function rule(string $property, mixed $value): string
    {
        $property = trim($property);
        $value = trim((string) $value);

        return $property !== '' && $value !== '' ? $property . ':' . $value : '';
    }
}
