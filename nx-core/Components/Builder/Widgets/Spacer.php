<?php

namespace Nexus\Core\Components\Builder\Widgets;

final class Spacer extends Widget
{
    public static function type(): string
    {
        return 'spacer';
    }

    public static function label(): string
    {
        return nx__('Espaco');
    }

    public static function icon(): string
    {
        return 'spacer';
    }

    public static function defaults(): array
    {
        return [
            'type' => 'spacer',
            'height' => 32,
        ];
    }

    public static function normalize(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'spacer',
        ]);
        $normalized['height'] = max(0, (int) ($normalized['height'] ?? 32));

        return $normalized;
    }

    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $height = max(0, (int) ($block['height'] ?? 32));

        return $height > 0 ? '<div class="' . nx_esc_attr(self::blockClass($block, ['nexus-spacer-default', 'nx-builder-spacer'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '"></div>' : '';
    }
}
