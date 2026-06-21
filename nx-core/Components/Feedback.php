<?php

namespace Nexus\Core\Components;

class Feedback
{
    /**
     * @param array<string, mixed> $config
     */
    public static function renderShell(array $config = []): string
    {
        $toasts = is_array($config['toasts'] ?? null) ? $config['toasts'] : [];

        ob_start();
        ?>
        <div class="nx-feedback-root" data-nx-feedback-root>
            <div class="nx-confirm-shell" data-nx-confirm-shell hidden aria-hidden="true">
                <div class="nx-confirm-overlay" data-nx-confirm-overlay></div>
                <div class="nx-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="nx-confirm-title" aria-describedby="nx-confirm-message" data-nx-confirm-modal>
                    <div class="nx-confirm-head">
                        <button class="icon-btn icon-only nx-confirm-close" type="button" data-nx-confirm-close aria-label="<?= nx_esc_attr__('Fechar') ?>" title="<?= nx_esc_attr__('Fechar') ?>">
                            <?= Icons::markup('close') ?>
                        </button>
                    </div>
                    <h2 class="nx-confirm-title" id="nx-confirm-title" data-nx-confirm-title><?= nx_esc_html__('Confirmar acao') ?></h2>
                    <p class="nx-confirm-message" id="nx-confirm-message" data-nx-confirm-message></p>
                    <div class="nx-confirm-actions">
                        <button class="btn" type="button" data-nx-confirm-cancel><?= nx_esc_html__('Cancelar') ?></button>
                        <button class="btn primary" type="button" data-nx-confirm-confirm><?= nx_esc_html__('Confirmar') ?></button>
                    </div>
                </div>
            </div>

            <div class="nx-toast-viewport" data-nx-toast-viewport aria-live="polite" aria-atomic="true">
                <?php foreach ($toasts as $toast): ?>
                    <?= Toast::render($toast) ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php

        return (string) ob_get_clean();
    }
}
