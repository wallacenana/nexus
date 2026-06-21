<?php

namespace Nexus\Core\Components\Builder\Widgets;

use Nexus\Core\Components\Tipografia;

final class Heading extends Widget
{
    public static function type(): string
    {
        return 'heading';
    }

    public static function label(): string
    {
        return nx__('Titulo');
    }

    public static function icon(): string
    {
        return 'heading';
    }

    public static function defaults(): array
    {
        return [
            'type' => 'heading',
            'level' => 2,
            'text' => '',
        ];
    }

    /**
     * @param array<string, mixed> $block
     */
    public static function normalize(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'heading',
        ]);
        $normalized['level'] = max(1, min(6, (int) ($normalized['level'] ?? 2)));
        $normalized['text'] = trim((string) ($normalized['text'] ?? $normalized['content'] ?? ''));

        return $normalized;
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        $level = max(1, min(6, (int) ($block['level'] ?? 2)));
        $styles = Tipografia::styles([
            'tag' => 'h' . $level,
        ]);
        $styles['outer'][] = 'margin:0';

        return $styles;
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $level = max(1, min(6, (int) ($block['level'] ?? 2)));
        $text = trim((string) ($block['text'] ?? ''));
        if ($text === '') {
            return '';
        }

        return '<h' . $level . ' class="' . nx_esc_attr(self::blockClass($block, ['nexus-heading-default', 'nx-builder-heading'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">' . nx_esc_html($text) . '</h' . $level . '>';
    }
}
