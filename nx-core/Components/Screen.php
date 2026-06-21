<?php

namespace Nexus\Core\Components;

class Screen
{
    /**
     * @param array<string, mixed> $regions
     * @param array<string, mixed> $options
     */
    public static function render(array $regions = [], array $options = []): void
    {
        $mainClass = trim((string) ($options['main_class'] ?? 'page-screen'));
        $toolbarClass = trim((string) ($options['toolbar_class'] ?? 'page-screen-toolbar'));
        $contentClass = trim((string) ($options['content_class'] ?? 'page-screen-content'));
        $principalClass = trim((string) ($options['principal_class'] ?? 'page-screen-principal'));
        $sidebarLeftClass = trim((string) ($options['sidebar_left_class'] ?? 'page-screen-sidebar page-screen-sidebar--left'));
        $sidebarRightClass = trim((string) ($options['sidebar_right_class'] ?? 'page-screen-sidebar page-screen-sidebar--right'));
        $footerClass = trim((string) ($options['footer_class'] ?? 'page-screen-footer'));

        $top = self::renderSlot($regions['top'] ?? ($regions['header'] ?? ''));
        $toolbar = self::renderSlot($regions['toolbar'] ?? '');
        $footer = self::renderSlot($regions['footer'] ?? '');

        $content = $regions['content'] ?? '';
        $hasPrincipal = '';
        $hasSidebarLeft = self::renderSlot($regions['sidebar_left'] ?? '');
        $hasSidebarRight = self::renderSlot($regions['sidebar_right'] ?? ($regions['sidebar'] ?? ''));

        if (is_array($content)) {
            $hasPrincipal = self::renderSlot($content['main'] ?? ($content['principal'] ?? ''));
            if ($hasSidebarLeft === '') {
                $hasSidebarLeft = self::renderSlot($content['sidebar_left'] ?? '');
            }
            if ($hasSidebarRight === '') {
                $hasSidebarRight = self::renderSlot($content['sidebar_right'] ?? ($content['sidebar'] ?? ''));
            }
        } else {
            $hasPrincipal = self::renderSlot($content);
        }

        $contentState = [];
        if ($hasSidebarLeft !== '') {
            $contentState[] = 'has-sidebar-left';
        }
        if ($hasSidebarRight !== '') {
            $contentState[] = 'has-sidebar-right';
        }
        if ($contentState === []) {
            $contentState[] = 'no-sidebar';
        }

        echo '<main class="' . nx_esc_attr($mainClass) . '">';

        if ($top !== '') {
            echo $top;
        }

        if ($toolbar !== '') {
            echo '<div class="' . nx_esc_attr($toolbarClass) . '">' . $toolbar . '</div>';
        }

        echo '<div class="panel ' . nx_esc_attr($contentClass . ' ' . implode(' ', $contentState)) . '">';

        if ($hasSidebarLeft !== '') {
            echo '<div class="' . nx_esc_attr($sidebarLeftClass) . '">' . $hasSidebarLeft . '</div>';
        }

        if ($hasPrincipal !== '') {
            echo '<div class="' . nx_esc_attr($principalClass) . '">' . $hasPrincipal . '</div>';
        }

        if ($hasSidebarRight !== '') {
            echo '<div class="' . nx_esc_attr($sidebarRightClass) . '">' . $hasSidebarRight . '</div>';
        }

        echo '</div>';

        if ($footer !== '') {
            echo '<div class="' . nx_esc_attr($footerClass) . '">' . $footer . '</div>';
        }

        echo '</main>';
    }

    /**
     * @param mixed $slot
     */
    private static function renderSlot(mixed $slot): string
    {
        if ($slot === null) {
            return '';
        }

        if (is_string($slot)) {
            return $slot;
        }

        if (is_callable($slot)) {
            ob_start();
            $result = $slot();
            $buffer = (string) ob_get_clean();

            if (is_string($result)) {
                return $result . $buffer;
            }

            if ($result !== null) {
                return (string) $result . $buffer;
            }

            return $buffer;
        }

        if (is_object($slot) && method_exists($slot, '__toString')) {
            return (string) $slot;
        }

        return (string) $slot;
    }
}

if (!class_exists('NX_Screen', false)) {
    class_alias(Screen::class, 'NX_Screen');
}
