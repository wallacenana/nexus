<?php

namespace Nexus\Core\Components;

final class Spacing
{
    private const SIDES = ['top', 'right', 'bottom', 'left'];

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'padding_unit' => 'px',
            'padding_top' => '',
            'padding_right' => '',
            'padding_bottom' => '',
            'padding_left' => '',
            'margin_unit' => 'px',
            'margin_top' => '',
            'margin_right' => '',
            'margin_bottom' => '',
            'margin_left' => '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function control(?string $label = null): array
    {
        return [
            'type' => 'group',
            'label' => $label !== null && trim($label) !== '' ? $label : nx__('Espacos'),
            'open' => false,
            'sections' => [
                [
                    'label' => nx__('Padding'),
                    'controls' => [
                        self::field('padding', nx__('Padding')),
                    ],
                ],
                [
                    'label' => nx__('Margin'),
                    'controls' => [
                        self::field('margin', nx__('Margin')),
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function field(string $prefix, ?string $label = null, int $min = 0, int $max = 1920, int $step = 1): array
    {
        $prefix = self::normalizePrefix($prefix);
        $unitOptions = self::unitOptions();

        return [
            'type' => 'spacing',
            'label' => $label !== null && trim($label) !== '' ? $label : ucfirst($prefix),
            'prefix' => $prefix,
            'unit_key' => $prefix . '_unit',
            'unit' => 'px',
            'options' => $unitOptions,
            'min' => $min,
            'max' => $max,
            'step' => $step,
        ];
    }

    /**
     * @param array<string, mixed> $block
     * @return array<int, string>
     */
    public static function styleRules(array $block): array
    {
        $rules = [];

        foreach (['padding', 'margin'] as $prefix) {
            $value = self::compile($block, $prefix);
            if ($value !== '') {
                $rules[] = $prefix . ':' . $value;
            }
        }

        return $rules;
    }

    /**
     * @param array<string, mixed> $prepared
     * @param array<string, mixed> $control
     */
    public static function normalize(array &$prepared, array $control): void
    {
        $prefix = self::normalizePrefix((string) ($control['prefix'] ?? ''));
        if ($prefix === '') {
            return;
        }

        $min = (int) ($control['min'] ?? 0);
        $max = (int) ($control['max'] ?? 1920);
        if ($max <= 0) {
            $max = 1920;
        }

        $unitKey = trim((string) ($control['unit_key'] ?? ($prefix . '_unit')));
        $allowedUnits = self::optionValues($control['options'] ?? []);
        if ($allowedUnits === []) {
            $allowedUnits = ['px', '%', 'em', 'rem', 'vw'];
        }
        $defaultUnit = in_array((string) ($control['unit'] ?? 'px'), $allowedUnits, true) ? (string) ($control['unit'] ?? 'px') : ($allowedUnits[0] ?? 'px');

        $legacy = trim((string) ($prepared[$prefix] ?? ''));
        $parsedLegacy = self::parseLegacy($legacy);
        $currentUnit = trim((string) ($prepared[$unitKey] ?? ''));
        if (!in_array($currentUnit, $allowedUnits, true)) {
            $currentUnit = '';
        }

        foreach (self::SIDES as $index => $side) {
            $key = $prefix . '_' . $side;
            $value = $prepared[$key] ?? null;

            if ($value === null || $value === '') {
                $value = $parsedLegacy[$index] ?? '';
            }

            if ($value === '' || $value === null) {
                $prepared[$key] = '';
                continue;
            }

            $prepared[$key] = self::clampInt($value, $min, $max, 0);
        }

        $prepared[$unitKey] = $currentUnit !== '' ? $currentUnit : ($parsedLegacy !== null ? 'px' : $defaultUnit);
    }

    /**
     * @param array<string, mixed> $block
     */
    public static function compile(array $block, string $prefix): string
    {
        $prefix = self::normalizePrefix($prefix);
        if ($prefix === '') {
            return '';
        }

        $unit = trim((string) ($block[$prefix . '_unit'] ?? 'px'));
        $allowedUnits = ['px', '%', 'em', 'rem', 'vw'];
        if (!in_array($unit, $allowedUnits, true)) {
            $unit = 'px';
        }

        $hasSideValues = false;
        $values = [];
        foreach (self::SIDES as $side) {
            $key = $prefix . '_' . $side;
            $raw = $block[$key] ?? null;
            if ($raw !== null && $raw !== '') {
                $hasSideValues = true;
            }
            $values[] = self::clampInt($raw, -9999, 9999, 0);
        }

        if (!$hasSideValues) {
            $legacy = trim((string) ($block[$prefix] ?? ''));
            if ($legacy !== '') {
                return $legacy;
            }
        }

        return implode(' ', array_map(static fn (int $value): string => $value . $unit, $values));
    }

    /**
     * @param array<int, mixed> $values
     * @return array<int, int>|null
     */
    private static function parseLegacy(string $value): ?array
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        $parts = preg_split('/\s+/', $value);
        if (!is_array($parts) || $parts === []) {
            return null;
        }

        $parts = array_values(array_filter(array_map('trim', $parts), static fn (string $part): bool => $part !== ''));
        if ($parts === []) {
            return null;
        }

        $parsed = [];
        foreach ($parts as $part) {
            if (preg_match('/^-?\d+(?:\.\d+)?/', $part, $matches) !== 1) {
                return null;
            }

            $parsed[] = (int) round((float) $matches[0]);
        }

        return match (count($parsed)) {
            1 => [$parsed[0], $parsed[0], $parsed[0], $parsed[0]],
            2 => [$parsed[0], $parsed[1], $parsed[0], $parsed[1]],
            3 => [$parsed[0], $parsed[1], $parsed[2], $parsed[1]],
            default => [$parsed[0], $parsed[1], $parsed[2], $parsed[3]],
        };
    }

    private static function normalizePrefix(string $prefix): string
    {
        $prefix = strtolower(trim($prefix));

        return in_array($prefix, ['padding', 'margin'], true) ? $prefix : '';
    }

    /**
     * @return array<int, array{value:string, label:string, icon:string}>
     */
    private static function unitOptions(): array
    {
        return [
            ['value' => 'px', 'label' => 'px', 'icon' => 'unitPx'],
            ['value' => '%', 'label' => '%', 'icon' => 'unitPercent'],
            ['value' => 'em', 'label' => 'em', 'icon' => 'unitEm'],
            ['value' => 'rem', 'label' => 'rem', 'icon' => 'unitRem'],
            ['value' => 'vw', 'label' => 'vw', 'icon' => 'unitVw'],
        ];
    }

    /**
     * @param array<int, mixed> $options
     * @return array<int, string>
     */
    private static function optionValues(array $options): array
    {
        $values = [];
        foreach ($options as $option) {
            if (!is_array($option) || !isset($option['value'])) {
                continue;
            }
            $value = trim((string) $option['value']);
            if ($value !== '') {
                $values[] = $value;
            }
        }

        return array_values(array_unique($values));
    }

    private static function clampInt(mixed $value, int $min, int $max, int $fallback): int
    {
        if ($value === null || $value === '') {
            $value = $fallback;
        }

        $parsed = is_numeric($value) ? (int) round((float) $value) : $fallback;

        return max($min, min($max, $parsed));
    }
}

