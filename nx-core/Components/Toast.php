<?php

namespace Nexus\Core\Components;

class Toast
{
    /**
     * @param array<string, mixed>|string $type
     * @param array<string, mixed>|string|null $title
     * @param array<string, mixed>|string|null $message
     * @param array<string, mixed>|string|null $button1
     * @param array<string, mixed>|string|null $button2
     */
    public static function render(array|string $type = [], array|string|null $title = null, array|string|null $message = null, array|string|null $button1 = null, array|string|null $button2 = null, ?string $return = null): string
    {
        if (is_array($type)) {
            $config = array_merge([
                'type' => 'neutral',
                'title' => '',
                'message' => '',
                'buttons' => [],
                'return' => '',
                'close' => true,
            ], $type);
        } else {
            $config = [
                'type' => $type,
                'title' => is_string($title) ? $title : '',
                'message' => is_string($message) ? $message : '',
                'buttons' => [],
                'return' => $return ?? '',
                'close' => true,
            ];

            foreach ([$button1, $button2] as $button) {
                $action = self::normalizeAction($button, (string) ($config['return'] ?? ''));
                if ($action !== null) {
                    $config['buttons'][] = $action;
                }
            }
        }

        $typeValue = trim((string) ($config['type'] ?? 'neutral')) ?: 'neutral';
        $titleValue = trim((string) ($config['title'] ?? ''));
        $messageValue = trim((string) ($config['message'] ?? ''));
        $buttons = is_array($config['buttons'] ?? null) ? $config['buttons'] : [];
        $closeEnabled = ($config['close'] ?? true) !== false;

        if ($titleValue === '' && $messageValue === '' && $buttons === []) {
            return '';
        }

        ob_start();
        ?>
        <div class="nx-toast is-<?= nx_esc_attr($typeValue) ?>" data-nx-toast>
            <div class="nx-toast__content">
                <?php if ($titleValue !== ''): ?><p class="nx-toast__title"><?= nx_esc_html($titleValue) ?></p><?php endif; ?>
                <?php if ($messageValue !== ''): ?><p class="nx-toast__message"><?= nx_esc_html($messageValue) ?></p><?php endif; ?>

                <?php if ($buttons !== []): ?>
                    <div class="nx-toast__actions">
                        <?php foreach ($buttons as $button): ?>
                            <?php
                            $label = trim((string) ($button['label'] ?? ''));
                            $href = trim((string) ($button['href'] ?? ''));
                            $kind = trim((string) ($button['kind'] ?? ''));
                            $target = (string) ($button['target'] ?? '');
                            $icon = trim((string) ($button['icon'] ?? ''));
                            if ($label === '') {
                                continue;
                            }
                            $classes = ['btn', 'nx-toast__action'];
                            if ($kind !== '') {
                                $classes[] = $kind;
                            }
                            ?>
                            <?php if ($href !== ''): ?>
                                <a class="<?= nx_esc_attr(implode(' ', $classes)) ?>" href="<?= nx_esc_url($href) ?>"<?= $target === '_blank' ? ' target="_blank" rel="noreferrer noopener"' : '' ?>>
                                    <?php if ($icon !== ''): ?><?= Icons::markup($icon) ?><?php endif; ?>
                                    <span><?= nx_esc_html($label) ?></span>
                                </a>
                            <?php else: ?>
                                <button class="<?= nx_esc_attr(implode(' ', $classes)) ?>" type="button">
                                    <?php if ($icon !== ''): ?><?= Icons::markup($icon) ?><?php endif; ?>
                                    <span><?= nx_esc_html($label) ?></span>
                                </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($closeEnabled): ?>
                <button class="nx-toast__close" type="button" data-nx-toast-close aria-label="<?= nx_esc_attr__('Fechar aviso') ?>" title="<?= nx_esc_attr__('Fechar aviso') ?>">
                    <?= Icons::markup('close') ?>
                </button>
            <?php endif; ?>
        </div>
        <?php

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed>|string|null $button
     * @return array<string, mixed>|null
     */
    private static function normalizeAction(array|string|null $button, string $fallbackHref): ?array
    {
        if ($button === null) {
            return null;
        }

        if (is_string($button)) {
            $label = trim($button);
            if ($label === '') {
                return null;
            }

            return [
                'label' => $label,
                'href' => $fallbackHref,
            ];
        }

        $label = trim((string) ($button['label'] ?? $button['text'] ?? ''));
        if ($label === '') {
            return null;
        }

        return [
            'label' => $label,
            'href' => trim((string) ($button['href'] ?? $button['url'] ?? '')),
            'kind' => trim((string) ($button['kind'] ?? '')),
            'target' => (string) ($button['target'] ?? ''),
            'icon' => trim((string) ($button['icon'] ?? '')),
        ];
    }
}

if (!class_exists('NX_Toast', false)) {
    class_alias(Toast::class, 'NX_Toast');
}
