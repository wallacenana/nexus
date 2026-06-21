<?php

namespace Nexus\Core\Components\Builder\Widgets;

use Nexus\Core\Components\Spacing;

final class Prepare
{
    /**
     * @param array<int|string, mixed> $controls
     * @param array<string, mixed> $block
     * @param array<string, mixed> $defaults
     * @return array<string, mixed>
     */
    public static function block(array $controls, array $block = [], array $defaults = []): array
    {
        $prepared = array_replace_recursive($defaults, $block);
        self::applyControls($prepared, $controls);

        return $prepared;
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<int|string, mixed> $controls
     */
    private static function applyControls(array &$prepared, array $controls): void
    {
        foreach ($controls as $control) {
            if (!is_array($control)) {
                continue;
            }

            if (self::isControlNode($control)) {
                self::applyControlNode($prepared, $control);
                continue;
            }

            self::applyControls($prepared, $control);
        }
    }

    /**
     * @param array<string, mixed> $control
     */
    private static function isControlNode(array $control): bool
    {
        return array_key_exists('type', $control) || array_key_exists('key', $control);
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<string, mixed> $control
     */
    private static function applyControlNode(array &$prepared, array $control): void
    {
        $type = strtolower(trim((string) ($control['type'] ?? '')));
        $key = trim((string) ($control['key'] ?? ''));

        if ($type === 'group' || isset($control['sections'])) {
            $sections = is_array($control['sections'] ?? null) ? $control['sections'] : [];

            foreach ($sections as $section) {
                if (!is_array($section)) {
                    continue;
                }

                self::applyControls($prepared, is_array($section['controls'] ?? null) ? $section['controls'] : []);
            }

            return;
        }

        if ($key === '') {
            return;
        }

        if (in_array($type, ['select', 'icon-choice', 'radio', 'choice'], true)) {
            $prepared[$key] = self::choice(
                self::sourceValue($prepared, [$key]),
                self::optionValues($control['options'] ?? []),
                (string) ($control['value'] ?? '')
            );
            return;
        }

        if (in_array($type, ['field', 'textarea', 'upload-field', 'color', 'wysiwyg'], true)) {
            $prepared[$key] = trim((string) self::sourceValue($prepared, [$key], (string) ($control['value'] ?? '')));
            return;
        }

        if ($type === 'spacing') {
            Spacing::normalize($prepared, $control);
            return;
        }

        if ($type === 'number') {
            $prepared[$key] = self::intValue(
                self::sourceValue($prepared, [$key], $control['value'] ?? 0),
                (int) ($control['min'] ?? 0),
                (int) ($control['max'] ?? 0),
                (int) ($control['value'] ?? 0)
            );
            return;
        }

        if ($type === 'unit-field') {
            self::applyUnitField($prepared, $control);
            return;
        }

        if ($type === 'typography') {
            self::applyTypography($prepared, $control);
        }
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<string, mixed> $control
     */
    private static function applyUnitField(array &$prepared, array $control): void
    {
        $valueKey = trim((string) ($control['key'] ?? 'value'));
        $unitKey = trim((string) ($control['unit_key'] ?? ($valueKey . '_unit')));
        $legacyKey = trim((string) ($control['legacy_key'] ?? ($valueKey === 'width_value' ? 'width' : $valueKey)));
        $tagKey = trim((string) ($control['tag_key'] ?? 'tag'));
        $tag = trim((string) ($prepared[$tagKey] ?? 'div'));
        $allowedUnits = self::optionValues($control['options'] ?? []);
        if ($allowedUnits === []) {
            $allowedUnits = ['%', 'px', 'em', 'rem', 'vw'];
        }

        $defaultUnit = trim((string) ($control['unit'] ?? ($allowedUnits[0] ?? 'px')));
        if (!in_array($defaultUnit, $allowedUnits, true)) {
            $defaultUnit = $allowedUnits[0] ?? 'px';
        }

        $sectionUnit = in_array('%', $allowedUnits, true) ? '%' : $defaultUnit;
        $min = (int) ($control['min'] ?? 0);
        $max = (int) ($control['max'] ?? 0);
        $fallback = $control['value'] ?? 0;
        $legacy = trim((string) ($prepared[$legacyKey] ?? ''));
        $hasValue = !($prepared[$valueKey] === null || $prepared[$valueKey] === '' || !isset($prepared[$valueKey]));
        $hasUnit = !($prepared[$unitKey] === null || $prepared[$unitKey] === '' || !isset($prepared[$unitKey]));
        $value = $prepared[$valueKey] ?? null;
        $unit = $hasUnit ? trim((string) ($prepared[$unitKey] ?? '')) : ($tag === 'section' ? $sectionUnit : $defaultUnit);

        if (is_string($legacy) && $legacy !== '' && preg_match('/^(\d+(?:\.\d+)?)(%|px|em|rem|vw)?$/', $legacy, $matches)) {
            if (!$hasValue) {
                $value = $matches[1];
            }
            if (!$hasUnit && !empty($matches[2])) {
                $unit = $matches[2];
            }
        }

        if ($tag === 'section' && ($value === null || $value === '')) {
            $value = 100;
            $unit = $sectionUnit;
        }

        $value = self::intValue($value, $min, $max > 0 ? $max : ($unit === '%' || $unit === 'vw' ? 100 : 1920), (int) $fallback);

        if (!in_array($unit, $allowedUnits, true)) {
            $unit = $tag === 'section' ? $sectionUnit : $defaultUnit;
        }

        $prepared[$valueKey] = $value;
        $prepared[$unitKey] = $unit;
        $prepared[$legacyKey] = $tag === 'section' ? '100%' : ($value . $unit);
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<string, mixed> $control
     */
    private static function applyTypography(array &$prepared, array $control): void
    {
        $families = self::optionValues($control['families'] ?? []);
        $weightOptions = self::optionValues($control['weight_options'] ?? []);
        $transformOptions = self::optionValues($control['transform_options'] ?? []);
        $styleOptions = self::optionValues($control['style_options'] ?? []);
        $decorationOptions = self::optionValues($control['decoration_options'] ?? []);
        $fontSizeUnitOptions = self::optionValues($control['font_size_unit_options'] ?? []);
        $spacingUnitOptions = self::optionValues($control['spacing_unit_options'] ?? []);
        $lineHeightUnitOptions = self::optionValues($control['line_height_unit_options'] ?? []);

        if ($families !== []) {
            $prepared['font_family'] = self::choice(self::sourceValue($prepared, ['font_family']), $families, (string) ($control['value'] ?? ''));
        }

        $prepared['font_size'] = trim((string) self::sourceValue($prepared, ['font_size'], (string) ($control['font_size'] ?? ($prepared['font_size'] ?? ''))));
        $prepared['font_size_unit'] = self::choice(self::sourceValue($prepared, ['font_size_unit']), $fontSizeUnitOptions, (string) self::sourceValue($prepared, ['font_size_unit'], ''));
        $prepared['font_weight'] = self::choice(self::sourceValue($prepared, ['font_weight']), $weightOptions, (string) self::sourceValue($prepared, ['font_weight'], (string) ($control['weight'] ?? '')));
        $prepared['font_style'] = self::choice(self::sourceValue($prepared, ['font_style']), $styleOptions, (string) self::sourceValue($prepared, ['font_style'], ''));
        $prepared['text_transform'] = self::choice(self::sourceValue($prepared, ['text_transform']), $transformOptions, (string) self::sourceValue($prepared, ['text_transform'], ''));
        $prepared['text_decoration'] = self::choice(self::sourceValue($prepared, ['text_decoration']), $decorationOptions, (string) self::sourceValue($prepared, ['text_decoration'], ''));
        $prepared['line_height'] = trim((string) self::sourceValue($prepared, ['line_height'], (string) ($control['line_height'] ?? ($prepared['line_height'] ?? ''))));
        $prepared['line_height_unit'] = self::choice(self::sourceValue($prepared, ['line_height_unit']), $lineHeightUnitOptions, (string) self::sourceValue($prepared, ['line_height_unit'], ''));
        $prepared['letter_spacing'] = trim((string) self::sourceValue($prepared, ['letter_spacing'], (string) ($control['letter_spacing'] ?? ($prepared['letter_spacing'] ?? ''))));
        $prepared['letter_spacing_unit'] = self::choice(self::sourceValue($prepared, ['letter_spacing_unit']), $spacingUnitOptions, (string) self::sourceValue($prepared, ['letter_spacing_unit'], ''));
        $prepared['word_spacing'] = trim((string) self::sourceValue($prepared, ['word_spacing'], (string) ($control['word_spacing'] ?? ($prepared['word_spacing'] ?? ''))));
        $prepared['word_spacing_unit'] = self::choice(self::sourceValue($prepared, ['word_spacing_unit']), $spacingUnitOptions, (string) self::sourceValue($prepared, ['word_spacing_unit'], ''));
        $prepared['text_align'] = self::choice(self::sourceValue($prepared, ['text_align']), ['left', 'center', 'right', 'justify'], (string) ($prepared['text_align'] ?? ''));
    }

    /**
     * @param mixed $value
     * @param array<int, string> $allowed
     */
    public static function choice($value, array $allowed, string $fallback): string
    {
        $value = trim((string) $value);

        return in_array($value, $allowed, true) ? $value : $fallback;
    }

    /**
     * @param mixed $value
     */
    public static function intValue($value, int $min = 0, int $max = 0, int $fallback = 0): int
    {
        if ($value === null || $value === '') {
            $value = $fallback;
        }

        $value = (int) $value;

        if ($max > 0) {
            $value = min($max, $value);
        }

        if ($value < $min) {
            $value = $min;
        }

        return $value;
    }

    /**
     * @param mixed $children
     * @param callable|null $callback
     * @return array<int, array<string, mixed>>
     */
    public static function children($children, ?callable $callback = null): array
    {
        if (!is_array($children)) {
            return [];
        }

        $prepared = [];

        foreach ($children as $child) {
            if (!is_array($child)) {
                continue;
            }

            $item = $callback ? $callback($child) : $child;
            if (is_array($item)) {
                $prepared[] = $item;
            }
        }

        return array_values($prepared);
    }

    /**
     * @param array<int, mixed> $options
     * @return array<int, string>
     */
    private static function optionValues(array $options): array
    {
        $values = [];

        foreach ($options as $option) {
            if (!is_array($option)) {
                continue;
            }

            if (array_key_exists('value', $option)) {
                $values[] = (string) $option['value'];
            }
        }

        return array_values(array_unique(array_filter($values, static fn (string $value): bool => trim($value) !== '')));
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<int, string> $keys
     * @param mixed $fallback
     * @return mixed
     */
    private static function sourceValue(array $prepared, array $keys, $fallback = null)
    {
        foreach ($keys as $key) {
            $key = (string) $key;
            if (!array_key_exists($key, $prepared)) {
                continue;
            }

            $value = $prepared[$key];
            if ($value === null) {
                continue;
            }

            if (is_string($value) && trim($value) === '') {
                continue;
            }

            return $value;
        }

        return $fallback;
    }
}
