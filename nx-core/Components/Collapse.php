<?php

namespace Nexus\Core\Components;

class Collapse
{
    /**
     * @param array<string, mixed>|string $title
     */
    public static function render(array|string $title = [], ?string $body = null, bool $open = true, ?string $name = null): void
    {
        if (is_array($title)) {
            $config = array_merge([
                'title' => '',
                'body' => '',
                'open' => true,
                'name' => '',
            ], $title);
        } else {
            $config = [
                'title' => $title,
                'body' => $body ?? '',
                'open' => $open,
                'name' => $name ?? '',
            ];
        }

        $titleValue = trim((string) ($config['title'] ?? ''));
        $bodyValue = (string) ($config['body'] ?? '');
        $openValue = (bool) ($config['open'] ?? true);
        $nameValue = trim((string) ($config['name'] ?? ''));

        if ($titleValue === '' && $bodyValue === '') {
            return;
        }
        ?>
        <details class="nx-collapse editor-accordion"<?= $openValue ? ' open' : '' ?><?= $nameValue !== '' ? ' data-collapse-name="' . nx_esc_attr($nameValue) . '"' : '' ?>>
            <summary class="nx-collapse__summary editor-accordion-summary"<?= $titleValue !== '' ? ' title="' . nx_esc_attr($titleValue) . '"' : '' ?>>
                <?php if ($titleValue !== ''): ?>
                    <strong class="nx-collapse__title editor-accordion-title"><?= nx_esc_html($titleValue) ?></strong>
                <?php endif; ?>
                <span class="nx-collapse__toggle editor-accordion-toggle"><?= Icons::markup('chevron-down') ?></span>
            </summary>
            <div class="nx-collapse__body editor-accordion-body">
                <?= $bodyValue ?>
            </div>
        </details>
        <?php
    }
}

if (!class_exists('NX_Collapse', false)) {
    class_alias(Collapse::class, 'NX_Collapse');
}
