<?php

namespace Nexus\Core\Components;

final class Background
{
    private const MODES = ['solid', 'gradient', 'image'];

    private const GRADIENT_TYPES = ['linear', 'radial'];

    private const IMAGE_SIZES = ['cover', 'contain', 'auto'];

    private const IMAGE_POSITIONS = [
        'left top',
        'left center',
        'left bottom',
        'center top',
        'center center',
        'center bottom',
        'right top',
        'right center',
        'right bottom',
    ];

    private const IMAGE_REPEATS = ['no-repeat', 'repeat', 'repeat-x', 'repeat-y'];

    private const IMAGE_ATTACHMENTS = ['scroll', 'fixed', 'local'];

    private const BLEND_MODES = ['normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten'];

    private const BOX_OPTIONS = ['border-box', 'padding-box', 'content-box'];

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        $defaults = nexus_builder_defaults('background', []);

        return array_merge([
            'background_mode' => 'solid',
            'background_color' => '',
            'background_gradient_type' => 'linear',
            'background_gradient_angle' => 135,
            'background_gradient_from' => '',
            'background_gradient_to' => '',
            'background_image' => '',
            'background_image_size' => 'cover',
            'background_image_position' => 'center center',
            'background_image_repeat' => 'no-repeat',
            'background_image_attachment' => 'scroll',
            'background_blend_mode' => 'normal',
            'background_image_origin' => 'padding-box',
            'background_image_clip' => 'border-box',
            'background_overlay_color' => '',
            'background_overlay_opacity' => 0,
        ], is_array($defaults) ? $defaults : []);
    }

    /**
     * @return array<string, mixed>
     */
    public static function control(?string $label = null): array
    {
        $defaults = self::defaults();

        return [
            'type' => 'group',
            'label' => $label !== null && trim($label) !== '' ? $label : nx__('Background'),
            'sections' => [
                [
                    'controls' => [
                        [
                            'type' => 'icon-choice',
                            'label' => nx__('Modo'),
                            'key' => 'background_mode',
                            'value' => (string) ($defaults['background_mode'] ?? 'solid'),
                            'options' => self::modeOptions(),
                        ],
                    ],
                ],
                [
                    'when' => [
                        'background_mode' => 'solid',
                    ],
                    'controls' => [
                        [
                            'type' => 'color',
                            'label' => nx__('Cor'),
                            'key' => 'background_color',
                            'value' => (string) ($defaults['background_color'] ?? ''),
                            'fallback' => '#ffffff',
                        ],
                        [
                            'type' => 'number',
                            'label' => nx__('Opacidade do overlay'),
                            'key' => 'background_overlay_opacity',
                            'value' => (int) ($defaults['background_overlay_opacity'] ?? 0),
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                            'inputmode' => 'numeric',
                        ],
                        [
                            'type' => 'color',
                            'label' => nx__('Cor do overlay'),
                            'key' => 'background_overlay_color',
                            'value' => (string) ($defaults['background_overlay_color'] ?? ''),
                            'fallback' => '#000000',
                        ],
                    ],
                ],
                [
                    'when' => [
                        'background_mode' => 'gradient',
                    ],
                    'controls' => [
                        [
                            'type' => 'select',
                            'label' => nx__('Tipo do degrade'),
                            'key' => 'background_gradient_type',
                            'value' => (string) ($defaults['background_gradient_type'] ?? 'linear'),
                            'options' => self::gradientTypeOptions(),
                        ],
                        [
                            'type' => 'number',
                            'label' => nx__('Angulo'),
                            'key' => 'background_gradient_angle',
                            'value' => (int) ($defaults['background_gradient_angle'] ?? 135),
                            'min' => 0,
                            'max' => 360,
                            'step' => 1,
                            'inputmode' => 'numeric',
                        ],
                        [
                            'type' => 'color',
                            'label' => nx__('Cor inicial'),
                            'key' => 'background_gradient_from',
                            'value' => (string) ($defaults['background_gradient_from'] ?? ''),
                            'fallback' => '#ff7f36',
                        ],
                        [
                            'type' => 'color',
                            'label' => nx__('Cor final'),
                            'key' => 'background_gradient_to',
                            'value' => (string) ($defaults['background_gradient_to'] ?? ''),
                            'fallback' => '#ffb36a',
                        ],
                        [
                            'type' => 'color',
                            'label' => nx__('Cor do overlay'),
                            'key' => 'background_overlay_color',
                            'value' => (string) ($defaults['background_overlay_color'] ?? ''),
                            'fallback' => '#000000',
                        ],
                        [
                            'type' => 'number',
                            'label' => nx__('Opacidade do overlay'),
                            'key' => 'background_overlay_opacity',
                            'value' => (int) ($defaults['background_overlay_opacity'] ?? 0),
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                            'inputmode' => 'numeric',
                        ],
                    ],
                ],
                [
                    'when' => [
                        'background_mode' => 'image',
                    ],
                    'controls' => [
                        [
                            'type' => 'upload-field',
                            'label' => nx__('Imagem de fundo'),
                            'key' => 'background_image',
                            'value' => (string) ($defaults['background_image'] ?? ''),
                            'placeholder' => 'https://...',
                            'input_type' => 'url',
                            'accept' => 'image/*',
                            'button_label' => nx__('Enviar imagem'),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Tamanho'),
                            'key' => 'background_image_size',
                            'value' => (string) ($defaults['background_image_size'] ?? 'cover'),
                            'options' => self::sizeOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Posicao'),
                            'key' => 'background_image_position',
                            'value' => (string) ($defaults['background_image_position'] ?? 'center center'),
                            'options' => self::positionOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Repeticao'),
                            'key' => 'background_image_repeat',
                            'value' => (string) ($defaults['background_image_repeat'] ?? 'no-repeat'),
                            'options' => self::repeatOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Ancoragem'),
                            'key' => 'background_image_attachment',
                            'value' => (string) ($defaults['background_image_attachment'] ?? 'scroll'),
                            'options' => self::attachmentOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Origem'),
                            'key' => 'background_image_origin',
                            'value' => (string) ($defaults['background_image_origin'] ?? 'padding-box'),
                            'options' => self::boxOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Recorte'),
                            'key' => 'background_image_clip',
                            'value' => (string) ($defaults['background_image_clip'] ?? 'border-box'),
                            'options' => self::boxOptions(),
                        ],
                        [
                            'type' => 'select',
                            'label' => nx__('Blend mode'),
                            'key' => 'background_blend_mode',
                            'value' => (string) ($defaults['background_blend_mode'] ?? 'normal'),
                            'options' => self::blendModeOptions(),
                        ],
                        [
                            'type' => 'color',
                            'label' => nx__('Cor do overlay'),
                            'key' => 'background_overlay_color',
                            'value' => (string) ($defaults['background_overlay_color'] ?? ''),
                            'fallback' => '#000000',
                        ],
                        [
                            'type' => 'number',
                            'label' => nx__('Opacidade do overlay'),
                            'key' => 'background_overlay_opacity',
                            'value' => (int) ($defaults['background_overlay_opacity'] ?? 0),
                            'min' => 0,
                            'max' => 100,
                            'step' => 1,
                            'inputmode' => 'numeric',
                        ],
                    ],
                ],
            ],
        ];
    }

    
    /**
     * @return array<int, array{value:string, label:string, icon:string}>
     */
    private static function modeOptions(): array
    {
        return [
            ['value' => 'solid', 'label' => nx__('Cor'), 'icon' => 'backgroundSolid'],
            ['value' => 'gradient', 'label' => nx__('Degrade'), 'icon' => 'backgroundGradient'],
            ['value' => 'image', 'label' => nx__('Imagem'), 'icon' => 'backgroundImage'],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function gradientTypeOptions(): array
    {
        return [
            ['value' => 'linear', 'label' => nx__('Linear')],
            ['value' => 'radial', 'label' => nx__('Radial')],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function sizeOptions(): array
    {
        return [
            ['value' => 'cover', 'label' => nx__('Cover')],
            ['value' => 'contain', 'label' => nx__('Contain')],
            ['value' => 'auto', 'label' => nx__('Auto')],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function positionOptions(): array
    {
        return array_map(
            static fn (string $value): array => ['value' => $value, 'label' => $value],
            self::IMAGE_POSITIONS
        );
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function repeatOptions(): array
    {
        return array_map(
            static fn (string $value): array => ['value' => $value, 'label' => $value],
            self::IMAGE_REPEATS
        );
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function attachmentOptions(): array
    {
        return array_map(
            static fn (string $value): array => ['value' => $value, 'label' => $value],
            self::IMAGE_ATTACHMENTS
        );
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function blendModeOptions(): array
    {
        return array_map(
            static fn (string $value): array => ['value' => $value, 'label' => $value],
            self::BLEND_MODES
        );
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    private static function boxOptions(): array
    {
        return array_map(
            static fn (string $value): array => ['value' => $value, 'label' => $value],
            self::BOX_OPTIONS
        );
    }

    private static function normalizeMode(string $value): string
    {
        $value = strtolower(trim($value));

        return in_array($value, self::MODES, true) ? $value : '';
    }

    private static function normalizeGradientType(string $value): string
    {
        $value = strtolower(trim($value));

        return in_array($value, self::GRADIENT_TYPES, true) ? $value : 'linear';
    }

    /**
     * @param array<int, string> $options
     */
    private static function normalizeChoice(string $value, array $options, string $fallback): string
    {
        $value = trim($value);

        return in_array($value, $options, true) ? $value : $fallback;
    }

    private static function clampInt(mixed $value, int $min, int $max, int $fallback): int
    {
        $parsed = is_numeric($value) ? (int) $value : $fallback;

        return max($min, min($max, $parsed));
    }

    private static function overlayLayer(string $color, int $opacity): string
    {
        if ($color === '' || $opacity <= 0) {
            return '';
        }

        $alpha = max(0, min(100, $opacity)) / 100;
        $color = trim($color);

        if (preg_match('/^#([0-9a-f]{3})$/i', $color, $matches) === 1) {
            $hex = $matches[1];
            $r = hexdec(str_repeat($hex[0], 2));
            $g = hexdec(str_repeat($hex[1], 2));
            $b = hexdec(str_repeat($hex[2], 2));

            return 'linear-gradient(rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . '), rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . '))';
        }

        if (preg_match('/^#([0-9a-f]{6})$/i', $color, $matches) === 1) {
            $hex = $matches[1];
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));

            return 'linear-gradient(rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . '), rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . '))';
        }

        return '';
    }

    private static function alphaColor(string $color, float $alpha): string
    {
        $color = trim($color);

        if (preg_match('/^#([0-9a-f]{3})$/i', $color, $matches) === 1) {
            $hex = $matches[1];
            $r = hexdec(str_repeat($hex[0], 2));
            $g = hexdec(str_repeat($hex[1], 2));
            $b = hexdec(str_repeat($hex[2], 2));

            return 'rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . ')';
        }

        if (preg_match('/^#([0-9a-f]{6})$/i', $color, $matches) === 1) {
            $hex = $matches[1];
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));

            return 'rgba(' . $r . ',' . $g . ',' . $b . ',' . $alpha . ')';
        }

        return $color;
    }
}

if (!class_exists('NX_Background', false)) {
    class_alias(Background::class, 'NX_Background');
}
