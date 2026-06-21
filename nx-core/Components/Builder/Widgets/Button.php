<?php

namespace Nexus\Core\Components\Builder\Widgets;

use Nexus\Core\Components\Background;
use Nexus\Core\Components\Tipografia;

final class Button extends Widget
{
    public static function type(): string
    {
        return 'button';
    }

    public static function label(): string
    {
        return nx__('Botao');
    }

    public static function icon(): string
    {
        return 'button';
    }

    public static function defaults(): array
    {
        return array_merge([
            'type' => 'button',
            'label' => '',
            'url' => '',
            'variant' => 'primary',
            'target' => '_self',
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
                    'type' => 'field',
                    'label' => nx__('Texto do botao'),
                    'key' => 'label',
                    'value' => '',
                    'placeholder' => nx__('Saiba mais'),
                ],
                [
                    'type' => 'field',
                    'label' => nx__('URL'),
                    'key' => 'url',
                    'value' => '',
                    'placeholder' => '/contato',
                ],
            ],
            'style' => [
                Background::control(),
                [
                    'type' => 'select',
                    'label' => nx__('Estilo'),
                    'key' => 'variant',
                    'value' => 'primary',
                    'options' => [
                        ['value' => 'primary', 'label' => 'primary'],
                        ['value' => 'ghost', 'label' => 'ghost'],
                        ['value' => 'soft', 'label' => 'soft'],
                    ],
                ],
                [
                    'type' => 'select',
                    'label' => nx__('Abrir'),
                    'key' => 'target',
                    'value' => '_self',
                    'options' => [
                        ['value' => '_self', 'label' => '_self'],
                        ['value' => '_blank', 'label' => '_blank'],
                    ],
                ],
                [
                    'type' => 'typography',
                    'label' => nx__('Tipografia'),
                    'families' => Tipografia::families(),
                    'weight_options' => Tipografia::weightOptions(),
                    'transform_options' => Tipografia::transformOptions(),
                    'style_options' => Tipografia::styleOptions(),
                    'decoration_options' => Tipografia::decorationOptions(),
                    'font_size_unit_options' => Tipografia::fontSizeUnitOptions(),
                    'spacing_unit_options' => Tipografia::spacingUnitOptions(),
                    'line_height_unit_options' => Tipografia::lineHeightUnitOptions(),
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

    public static function normalize(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'button',
        ]);
        $normalized['label'] = trim((string) ($normalized['label'] ?? $normalized['text'] ?? ''));
        $normalized['url'] = trim((string) ($normalized['url'] ?? ''));
        $normalized['variant'] = in_array(($normalized['variant'] ?? 'primary'), ['primary', 'ghost', 'soft'], true) ? (string) ($normalized['variant'] ?? 'primary') : 'primary';
        $normalized['target'] = ($normalized['target'] ?? '') === '_blank' ? '_blank' : '_self';

        return $normalized;
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        $normalized = self::normalize($block);
        $background = Background::styles($normalized);
        $styles = Tipografia::styles(array_merge($normalized, ['role' => 'button']));

        return [
            'outer' => array_merge($background['outer'] ?? [], $styles['outer'] ?? []),
            'inner' => [],
        ];
    }

    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $normalized = self::normalize($block);
        $label = trim((string) ($normalized['label'] ?? ''));
        $url = trim((string) ($normalized['url'] ?? ''));
        if ($label === '' || $url === '') {
            return '';
        }

        $target = (string) ($normalized['target'] ?? '') === '_blank' ? ' target="_blank" rel="noreferrer noopener"' : '';
        $background = Background::styles($normalized);
        $styles = Tipografia::styles(array_merge($normalized, ['role' => 'button']));
        $styleAttr = self::styleAttribute(array_merge($background['outer'] ?? [], $styles['outer'] ?? []));

        return '<a class="' . nx_esc_attr(self::blockClass($normalized, ['nexus-button-default', 'nx-builder-button', 'nx-builder-button--' . (string) ($normalized['variant'] ?? 'primary')])) . '" data-item-id="' . nx_esc_attr(self::blockId($normalized)) . '" href="' . nx_esc_url($url) . '"' . $target . ($styleAttr !== '' ? ' style="' . nx_esc_attr($styleAttr) . '"' : '') . '>' . nx_esc_html($label) . '</a>';
    }

    /**
     * @param array<int, string> $rules
     */
    private static function styleAttribute(array $rules): string
    {
        $compiled = [];

        foreach ($rules as $rule) {
            if (is_string($rule)) {
                $rule = trim($rule);
                if ($rule !== '') {
                    $compiled[] = $rule;
                }
                continue;
            }

            if (is_array($rule)) {
                if (isset($rule['property'], $rule['value'])) {
                    $property = trim((string) $rule['property']);
                    $value = trim((string) $rule['value']);
                    if ($property !== '' && $value !== '') {
                        $compiled[] = $property . ':' . $value;
                    }
                    continue;
                }

                foreach ($rule as $property => $value) {
                    $property = trim((string) $property);
                    $value = trim((string) $value);
                    if ($property !== '' && $value !== '') {
                        $compiled[] = $property . ':' . $value;
                    }
                }
            }
        }

        return implode(';', array_values(array_unique($compiled)));
    }
}


