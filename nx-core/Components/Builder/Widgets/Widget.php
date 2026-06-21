<?php

namespace Nexus\Core\Components\Builder\Widgets;

abstract class Widget
{
    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'type' => static::type(),
        ];
    }

    /**
     * @param array<string, mixed> $block
     * @return array<string, mixed>
     */
    public static function normalize(array $block): array
    {
        return array_replace_recursive(static::defaults(), $block, [
            'type' => static::type(),
        ]);
    }

    /**
     * @param array<string, mixed> $block
     * @return array{outer: array<int, string>, inner: array<int, string>}
     */
    public static function styles(array $block): array
    {
        return [
            'outer' => [],
            'inner' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function controls(): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $context
     */
    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        return '';
    }

    abstract public static function type(): string;

    abstract public static function label(): string;

    public static function icon(): string
    {
        return 'widget';
    }

    /**
     * @param array<string, mixed> $block
     */
    protected static function blockId(array $block): string
    {
        $id = trim((string) ($block['id'] ?? ''));

        if ($id !== '') {
            return $id;
        }

        $hash = hash('sha1', json_encode($block, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');

        return substr($hash, 0, 16);
    }

    /**
     * @param array<string, mixed> $block
     * @param array<int, string> $classes
     */
    protected static function blockClass(array $block, array $classes): string
    {
        $base = array_values(array_filter(array_map(static fn ($class) => trim((string) $class), $classes)));
        $extra = trim((string) ($block['css_class'] ?? ''));
        $base[] = 'nx-item-' . self::slugId(self::blockId($block));

        if ($extra !== '') {
            $base[] = $extra;
        }

        return implode(' ', array_values(array_unique(array_filter($base, static fn ($class) => $class !== ''))));
    }

    /**
     * @param array<string, mixed> $block
     */
    protected static function innerClass(array $block): string
    {
        return 'nx-item-' . self::slugId(self::blockId($block)) . '__inner';
    }

    protected static function slugId(string $id): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $id) ?? $id);
        $slug = trim($slug, '-');

        if ($slug === '') {
            $slug = substr(hash('sha1', $id), 0, 12);
        }

        return $slug;
    }

    /**
     * @param array<string, mixed> $block
     * @param string $tag
     * @param array<int, string> $classes
     */
    protected static function renderShell(array $block, string $tag, array $classes, string $content = '', string $childrenHtml = '', string $extraInner = ''): string
    {
        $outerClass = nx_esc_attr(self::blockClass($block, $classes));
        $innerClass = nx_esc_attr(implode(' ', array_values(array_filter([
            self::innerClass($block),
            $extraInner,
        ]))));
        $itemId = nx_esc_attr(self::blockId($block));
        $parts = ['<' . $tag . ' class="' . $outerClass . '" data-item-id="' . $itemId . '">'];
        $parts[] = '<div class="' . $innerClass . '">';

        if ($content !== '') {
            $parts[] = $content;
        }

        if ($childrenHtml !== '') {
            $parts[] = $childrenHtml;
        }

        $parts[] = '</div>';
        $parts[] = '</' . $tag . '>';

        return implode('', $parts);
    }
}
