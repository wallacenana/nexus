<?php

namespace Nexus\Core\Components\Builder\Widgets;

final class Registry
{
    /**
     * @return array<string, string>
     */
    private static function aliases(): array
    {
        return [
            'section' => 'container',
            'column' => 'container',
            'heading' => 'text',
        ];
    }

    /**
     * @return array<string, class-string<Widget>>
     */
    public static function map(): array
    {
        return [
            'container' => Div::class,
            'text' => Text::class,
            'html' => Html::class,
            'image' => Image::class,
            'button' => Button::class,
            'spacer' => Spacer::class,
        ];
    }

    /**
     * @return array<string, array{label:string, icon:string}>
     */
    public static function catalog(): array
    {
        $catalog = [];

        foreach (self::definitions() as $type => $definition) {
            $catalog[$type] = [
                'label' => (string) ($definition['label'] ?? $type),
                'icon' => (string) ($definition['icon'] ?? 'widget'),
            ];
        }

        return $catalog;
    }

    /**
     * @return array<string, array{label:string, icon:string, defaults:array<string, mixed>, controls:array<string, mixed>}>
     */
    public static function definitions(): array
    {
        $definitions = [];

        foreach (self::map() as $type => $class) {
            $definitions[$type] = [
                'label' => $class::label(),
                'icon' => $class::icon(),
                'defaults' => $class::defaults(),
                'controls' => $class::controls(),
            ];
        }

        return $definitions;
    }

    /**
     * @param array<string, mixed> $block
     * @return array<string, mixed>
     */
    public static function normalize(array $block): array
    {
        $type = self::resolveType((string) ($block['type'] ?? 'text'));
        $class = self::classFor($type);

        if (!$class) {
            return $block;
        }

        $prepared = array_replace($block, ['type' => $type]);

        if (method_exists($class, 'prepare')) {
            /** @phpstan-ignore-next-line */
            return $class::prepare($prepared);
        }

        return $class::normalize($prepared);
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $class = self::classFor(self::resolveType((string) ($block['type'] ?? 'text')));

        return $class ? $class::render($block, $context, $childrenHtml) : '';
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        $class = self::classFor(self::resolveType((string) ($block['type'] ?? 'text')));

        return $class ? $class::styles($block) : ['outer' => [], 'inner' => []];
    }

    public static function classFor(string $type): ?string
    {
        $type = self::resolveType($type);
        $map = self::map();

        return $map[$type] ?? null;
    }

    private static function resolveType(string $type): string
    {
        $type = trim($type);
        $aliases = self::aliases();
        $type = $aliases[$type] ?? $type;

        return isset(self::map()[$type]) ? $type : 'text';
    }
}
