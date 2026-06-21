<?php

namespace Nexus\Core\Components\Builder\Widgets;

final class Html extends Widget
{
    public static function type(): string
    {
        return 'html';
    }

    public static function label(): string
    {
        return nx__('HTML');
    }

    public static function icon(): string
    {
        return 'code';
    }

    public static function defaults(): array
    {
        return [
            'type' => 'html',
            'content' => '',
        ];
    }

    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $content = trim((string) ($block['content'] ?? ''));

        return $content !== '' ? '<div class="' . nx_esc_attr(self::blockClass($block, ['nexus-html-default', 'nx-builder-html'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">' . $content . '</div>' : '';
    }
}
