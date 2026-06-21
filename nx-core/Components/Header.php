<?php

namespace Nexus\Core\Components;

class Header
{
    /**
     * @param array<string, mixed>|string $title
     */
    public static function render(array|string $title = [], ?string $subtitle = null, ?string $buttonText = null, ?string $buttonAction = null): void
    {
        if (is_array($title)) {
            $config = array_merge([
                'title' => '',
                'subtitle' => '',
                'button_text' => '',
                'button_action' => '',
            ], $title);
        } else {
            $config = [
                'title' => $title,
                'subtitle' => $subtitle ?? '',
                'button_text' => $buttonText ?? '',
                'button_action' => $buttonAction ?? '',
            ];
        }

        $titleValue = trim((string) ($config['title'] ?? ''));
        $subtitleValue = trim((string) ($config['subtitle'] ?? ''));
        $buttonTextValue = trim((string) ($config['button_text'] ?? ''));
        $buttonActionValue = trim((string) ($config['button_action'] ?? ''));
        $titleStyles = Tipografia::styles(['role' => 'title']);
        $buttonStyles = Tipografia::styles(['role' => 'button']);

        if ($titleValue === '' && $subtitleValue === '' && ($buttonTextValue === '' || $buttonActionValue === '')) {
            return;
        }

        $titleStyleAttr = self::styleAttribute($titleStyles['outer'] ?? []);
        $buttonStyleAttr = self::styleAttribute($buttonStyles['outer'] ?? []);

        ?>
        <header class="page-screen-top">
            <div class="page-copy">
                <?php if ($titleValue !== ''): ?>
                    <h1 class="page-title"<?= $titleStyleAttr !== '' ? ' style="' . nx_esc_attr($titleStyleAttr) . '"' : '' ?>><?= nx_esc_html($titleValue) ?></h1>
                <?php endif; ?>
                <?php if ($subtitleValue !== ''): ?>
                    <p class="page-text"><?= nx_esc_html($subtitleValue) ?></p>
                <?php endif; ?>
            </div>

            <?php if ($buttonTextValue !== '' && $buttonActionValue !== ''): ?>
                <a class="hero-cta" href="<?= nx_esc_url($buttonActionValue) ?>"<?= $buttonStyleAttr !== '' ? ' style="' . nx_esc_attr($buttonStyleAttr) . '"' : '' ?>>
                    <span><?= nx_esc_html($buttonTextValue) ?></span>
                    <?= Icons::markup('plus') ?>
                </a>
            <?php endif; ?>
        </header>
        <?php
    }

    /**
     * @param array<int, string> $rules
     */
    private static function styleAttribute(array $rules): string
    {
        $rules = array_values(array_filter(array_map(static fn ($rule) => trim((string) $rule), $rules)));

        return implode(';', $rules);
    }
}

if (!class_exists('NX_Header', false)) {
    class_alias(Header::class, 'NX_Header');
}
