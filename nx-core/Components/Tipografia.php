<?php

namespace Nexus\Core\Components;

final class Tipografia
{
    private const FAMILY = "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)";

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function families(): array
    {
        return [
            ['value' => self::FAMILY, 'label' => 'Google Sans Flex'],
            ['value' => "'Archivo Black', Arial, sans-serif", 'label' => 'Archivo Black'],
            ['value' => "'Arimo', Arial, sans-serif", 'label' => 'Arimo'],
            ['value' => "'Archivo', Arial, sans-serif", 'label' => 'Archivo'],
            ['value' => "'Cormorant Garamond', serif", 'label' => 'Cormorant Garamond'],
            ['value' => "'EB Garamond', serif", 'label' => 'EB Garamond'],
            ['value' => "'Inter Tight', Arial, sans-serif", 'label' => 'Inter Tight'],
            ['value' => "'Inter', Arial, sans-serif", 'label' => 'Inter'],
            ['value' => "'Lato', Arial, sans-serif", 'label' => 'Lato'],
            ['value' => "'Montserrat', Arial, sans-serif", 'label' => 'Montserrat'],
            ['value' => "'Outfit', Arial, sans-serif", 'label' => 'Outfit'],
            ['value' => "'Plus Jakarta Sans', Arial, sans-serif", 'label' => 'Plus Jakarta Sans'],
            ['value' => "'Poppins', Arial, sans-serif", 'label' => 'Poppins'],
            ['value' => "'Roboto', Arial, sans-serif", 'label' => 'Roboto'],
            ['value' => "'Sora', Arial, sans-serif", 'label' => 'Sora'],
            ['value' => "'Merriweather', serif", 'label' => 'Merriweather'],
            ['value' => 'inherit', 'label' => nx__('Padrão')],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        $defaults = nexus_builder_defaults('typography', []);

        return is_array($defaults) ? $defaults : [];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function weightOptions(): array
    {
        return [
            ['value' => '300', 'label' => '300'],
            ['value' => '400', 'label' => '400'],
            ['value' => '500', 'label' => '500'],
            ['value' => '600', 'label' => '600'],
            ['value' => '700', 'label' => '700'],
            ['value' => '800', 'label' => '800'],
            ['value' => '900', 'label' => '900'],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function transformOptions(): array
    {
        return [
            ['value' => 'none', 'label' => nx__('Padrão')],
            ['value' => 'uppercase', 'label' => nx__('Maiúsculas')],
            ['value' => 'lowercase', 'label' => nx__('Minúsculas')],
            ['value' => 'capitalize', 'label' => nx__('Capitalizar')],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function styleOptions(): array
    {
        return [
            ['value' => 'normal', 'label' => nx__('Padrão')],
            ['value' => 'italic', 'label' => nx__('Itálico')],
            ['value' => 'oblique', 'label' => nx__('Oblíquo')],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function decorationOptions(): array
    {
        return [
            ['value' => 'none', 'label' => nx__('Nenhuma')],
            ['value' => 'underline', 'label' => nx__('Sublinhado')],
            ['value' => 'line-through', 'label' => nx__('Riscado')],
            ['value' => 'overline', 'label' => nx__('Linha superior')],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function fontSizeUnitOptions(): array
    {
        return [
            ['value' => 'px', 'label' => 'px'],
            ['value' => 'em', 'label' => 'em'],
            ['value' => 'rem', 'label' => 'rem'],
            ['value' => 'vw', 'label' => 'vw'],
            ['value' => '%', 'label' => '%'],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function spacingUnitOptions(): array
    {
        return [
            ['value' => 'px', 'label' => 'px'],
            ['value' => 'em', 'label' => 'em'],
            ['value' => 'rem', 'label' => 'rem'],
        ];
    }

    /**
     * @return array<int, array{value:string, label:string}>
     */
    public static function lineHeightUnitOptions(): array
    {
        return [
            ['value' => '', 'label' => nx__('Sem unidade')],
            ['value' => 'px', 'label' => 'px'],
            ['value' => 'em', 'label' => 'em'],
            ['value' => 'rem', 'label' => 'rem'],
        ];
    }

    /**
     * @return array<string, array<int, array{value:string, label:string}>>
     */
    public static function editorCatalog(): array
    {
        return [
            'families' => self::families(),
            'weight_options' => self::weightOptions(),
            'transform_options' => self::transformOptions(),
            'style_options' => self::styleOptions(),
            'decoration_options' => self::decorationOptions(),
            'font_size_unit_options' => self::fontSizeUnitOptions(),
            'spacing_unit_options' => self::spacingUnitOptions(),
            'line_height_unit_options' => self::lineHeightUnitOptions(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultsForTag(string $tag = 'p'): array
    {
        $tag = self::normalizeTag($tag);
        $preset = self::preset($tag);
        $defaults = self::defaults();
        $tagDefaults = [];

        if (isset($defaults['tags']) && is_array($defaults['tags']) && isset($defaults['tags'][$tag]) && is_array($defaults['tags'][$tag])) {
            $tagDefaults = $defaults['tags'][$tag];
        }

        unset($defaults['tags']);

        return array_merge([
            'font_family' => self::family(),
            'text_color' => (string) ($defaults['text_color'] ?? ''),
            'font_size' => $preset['font_size'],
            'font_size_unit' => (string) ($defaults['font_size_unit'] ?? 'px'),
            'font_weight' => (string) ($defaults['font_weight'] ?? $preset['font_weight']),
            'text_transform' => (string) ($defaults['text_transform'] ?? 'none'),
            'font_style' => (string) ($defaults['font_style'] ?? 'normal'),
            'text_decoration' => (string) ($defaults['text_decoration'] ?? 'none'),
            'line_height' => $preset['line_height'],
            'line_height_unit' => (string) ($defaults['line_height_unit'] ?? ''),
            'letter_spacing' => $preset['letter_spacing'],
            'letter_spacing_unit' => (string) ($defaults['letter_spacing_unit'] ?? 'em'),
            'word_spacing' => 0,
            'word_spacing_unit' => (string) ($defaults['word_spacing_unit'] ?? 'px'),
            'text_align' => (string) ($defaults['text_align'] ?? 'left'),
        ], $defaults, $tagDefaults);
    }

    /**
     * Fonte base compartilhada pelo Nexus.
     */
    public static function family(): string
    {
        $defaults = self::defaults();
        $family = trim((string) ($defaults['font_family'] ?? ''));

        return $family !== '' ? $family : self::FAMILY;
    }

    /**
     * @param array<string, mixed> $config
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $config = []): array
    {
        $tag = self::normalizeTag((string) ($config['tag'] ?? 'p'));
        $role = self::normalizeRole((string) ($config['role'] ?? ''));
        $preset = self::preset($role !== '' ? $role : $tag);
        $config = array_replace(self::defaultsForTag($tag), $config);

        $rules = self::baseStyles($config);
        $fontFamily = self::normalizeFontFamily((string) ($config['font_family'] ?? ''));
        if ($fontFamily !== '') {
            $rules[] = 'font-family:' . $fontFamily;
        }

        $textColor = trim((string) ($config['text_color'] ?? ''));
        if ($textColor !== '') {
            $rules[] = 'color:' . $textColor;
        }

        $fontSize = self::normalizeDimension($config, 'font_size', 'font_size_unit', $preset['font_size']);
        if ($fontSize !== '') {
            $rules[] = 'font-size:' . $fontSize;
        }

        $fontWeight = trim((string) ($config['font_weight'] ?? $preset['font_weight']));
        if ($fontWeight !== '') {
            $rules[] = 'font-weight:' . $fontWeight;
        }

        $lineHeight = self::normalizeDimension($config, 'line_height', 'line_height_unit', $preset['line_height']);
        if ($lineHeight !== '') {
            $rules[] = 'line-height:' . $lineHeight;
        }

        $letterSpacing = self::normalizeDimension($config, 'letter_spacing', 'letter_spacing_unit', $preset['letter_spacing']);
        if ($letterSpacing !== '') {
            $rules[] = 'letter-spacing:' . $letterSpacing;
        }

        $wordSpacing = self::normalizeDimension($config, 'word_spacing', 'word_spacing_unit', '');
        if ($wordSpacing !== '') {
            $rules[] = 'word-spacing:' . $wordSpacing;
        }

        $textTransform = self::normalizeTextTransform((string) ($config['text_transform'] ?? ''));
        if ($textTransform !== '') {
            $rules[] = 'text-transform:' . $textTransform;
        }

        $textDecoration = self::normalizeTextDecoration((string) ($config['text_decoration'] ?? ''));
        if ($textDecoration !== '') {
            $rules[] = 'text-decoration:' . $textDecoration;
        }

        $textAlign = self::normalizeAlign((string) ($config['text_align'] ?? ''));
        if ($textAlign !== '') {
            $rules[] = 'text-align:' . $textAlign;
        }

        return [
            'outer' => array_values(array_unique(array_filter($rules, static fn ($rule) => trim((string) $rule) !== ''))),
            'inner' => [],
        ];
    }

    /**
     * @param array<string, mixed> $config
     * @return array<int, string>
     */
    public static function baseStyles(array $config = []): array
    {
        $rules = [
            'font-optical-sizing:auto',
            'color:inherit',
            'text-rendering:optimizeLegibility',
        ];

        $fontFamily = self::normalizeFontFamily((string) ($config['font_family'] ?? ''));
        $rules[] = 'font-family:' . ($fontFamily !== '' ? $fontFamily : self::family());

        $fontStyle = trim((string) ($config['font_style'] ?? ''));
        if ($fontStyle !== '') {
            $rules[] = 'font-style:' . $fontStyle;
        }

        return $rules;
    }

    /**
     * @return array{font_size:string, font_weight:string, line_height:string, letter_spacing:string}
     */
    private static function preset(string $variant): array
    {
        return match ($variant) {
            'h1' => [
                'font_size' => 'clamp(2.5rem, 4vw, 4.5rem)',
                'font_weight' => '800',
                'line_height' => '1.05',
                'letter_spacing' => '-0.04em',
            ],
            'h2' => [
                'font_size' => 'clamp(2rem, 3vw, 3.25rem)',
                'font_weight' => '800',
                'line_height' => '1.08',
                'letter_spacing' => '-0.03em',
            ],
            'h3' => [
                'font_size' => 'clamp(1.6rem, 2.4vw, 2.5rem)',
                'font_weight' => '700',
                'line_height' => '1.12',
                'letter_spacing' => '-0.02em',
            ],
            'h4' => [
                'font_size' => 'clamp(1.35rem, 2vw, 1.9rem)',
                'font_weight' => '700',
                'line_height' => '1.2',
                'letter_spacing' => '-0.015em',
            ],
            'h5' => [
                'font_size' => '1.125rem',
                'font_weight' => '700',
                'line_height' => '1.25',
                'letter_spacing' => '-0.01em',
            ],
            'h6' => [
                'font_size' => '1rem',
                'font_weight' => '700',
                'line_height' => '1.3',
                'letter_spacing' => '0',
            ],
            'button' => [
                'font_size' => '1rem',
                'font_weight' => '700',
                'line_height' => '1.1',
                'letter_spacing' => '0',
            ],
            'title' => [
                'font_size' => 'clamp(2.5rem, 4vw, 4.5rem)',
                'font_weight' => '800',
                'line_height' => '1.08',
                'letter_spacing' => '-0.04em',
            ],
            default => [
                'font_size' => '1rem',
                'font_weight' => '400',
                'line_height' => '1.65',
                'letter_spacing' => '0',
            ],
        };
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

    private static function normalizeAlign(string $align): string
    {
        $align = strtolower(trim($align));

        return in_array($align, ['left', 'center', 'right', 'justify'], true) ? $align : '';
    }

    private static function normalizeFontFamily(string $value): string
    {
        $value = trim($value);

        if ($value === '' || $value === self::FAMILY) {
            return '';
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function normalizeDimension(array $config, string $valueKey, string $unitKey, string $fallback = ''): string
    {
        $value = trim((string) ($config[$valueKey] ?? ''));
        if ($value === '') {
            return $fallback;
        }

        $unit = trim((string) ($config[$unitKey] ?? ''));
        if ($unit === '' || $unit === 'unitless') {
            return $value;
        }

        return $value . $unit;
    }

    private static function normalizeRole(string $role): string
    {
        $role = strtolower(trim($role));

        return in_array($role, ['body', 'title', 'button'], true) ? $role : '';
    }

    private static function normalizeTextTransform(string $value): string
    {
        $value = strtolower(trim($value));

        return in_array($value, ['none', 'uppercase', 'lowercase', 'capitalize'], true) ? $value : '';
    }

    private static function normalizeTextDecoration(string $value): string
    {
        $value = strtolower(trim($value));

        return in_array($value, ['none', 'underline', 'line-through', 'overline'], true) ? $value : '';
    }
}

if (!class_exists('NX_Tipografia', false)) {
    class_alias(Tipografia::class, 'NX_Tipografia');
}
