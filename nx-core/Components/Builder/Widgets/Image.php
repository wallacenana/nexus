<?php

namespace Nexus\Core\Components\Builder\Widgets;

final class Image extends Widget
{
    public static function type(): string
    {
        return 'image';
    }

    public static function label(): string
    {
        return nx__('Imagem');
    }

    public static function icon(): string
    {
        return 'image';
    }

    public static function defaults(): array
    {
        return [
            'type' => 'image',
            'src' => '',
            'alt' => '',
            'caption' => '',
            'width' => 1200,
            'height' => 675,
        ];
    }

    public static function normalize(array $block): array
    {
        $normalized = array_replace_recursive(self::defaults(), $block, [
            'type' => 'image',
        ]);
        $normalized['src'] = trim((string) ($normalized['src'] ?? ''));
        $normalized['alt'] = trim((string) ($normalized['alt'] ?? ''));
        $normalized['caption'] = trim((string) ($normalized['caption'] ?? ''));
        $normalized['width'] = max(1, (int) ($normalized['width'] ?? 1200));
        $normalized['height'] = max(1, (int) ($normalized['height'] ?? 675));

        return $normalized;
    }

    public static function render(array $block, array $context = [], string $childrenHtml = ''): string
    {
        $src = trim((string) ($block['src'] ?? ''));
        if ($src === '') {
            return '';
        }

        $output = '<figure class="' . nx_esc_attr(self::blockClass($block, ['nexus-image-default', 'nx-builder-media'])) . '" data-item-id="' . nx_esc_attr(self::blockId($block)) . '">';
        $output .= '<img src="' . nx_esc_url($src) . '" alt="' . nx_esc_attr((string) ($block['alt'] ?? '')) . '" width="' . nx_esc_attr((string) max(1, (int) ($block['width'] ?? 1200))) . '" height="' . nx_esc_attr((string) max(1, (int) ($block['height'] ?? 675))) . '" loading="lazy" decoding="async">';

        $caption = trim((string) ($block['caption'] ?? ''));
        if ($caption !== '') {
            $output .= '<figcaption>' . nx_esc_html($caption) . '</figcaption>';
        }

        $output .= '</figure>';

        return $output;
    }
}
