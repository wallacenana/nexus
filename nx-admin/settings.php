<?php

if (!defined('NEXUS_ROOT')) {
    define('NEXUS_ROOT', dirname(__DIR__));
}

if (!defined('NEXUS_BOOTSTRAP_ONLY')) {
    define('NEXUS_BOOTSTRAP_ONLY', true);
}

require_once NEXUS_ROOT . '/index.php';

use Nexus\Admin\Componentes\Layout;
use Nexus\Core\Auth;
use Nexus\Core\Database;

if (!is_installed()) {
    redirect_to('/install');
}

if (!Database::isReady()) {
    render_setup_screen(
        nx__('Nexus ainda nao esta pronto'),
        nx__('Inicie o MySQL do XAMPP para habilitar o painel.'),
        [
            'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
        ]
    );
}

Auth::requireLogin();

$user = Auth::user();
$currentSettings = setting();
$saved = (string) ($_GET['saved'] ?? '') === '1';
$notice = '';

$hexColor = static function (mixed $value, string $fallback): string {
    $value = trim((string) $value);

    if (preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value) === 1) {
        return strtoupper($value);
    }

    return strtoupper($fallback);
};

$currentApp = (array) ($currentSettings['app'] ?? []);
$currentUi = (array) ($currentSettings['ui'] ?? []);
$currentBuilder = (array) ($currentSettings['builder']['defaults'] ?? []);
$currentTypography = (array) ($currentBuilder['typography'] ?? []);
$currentBackground = (array) ($currentBuilder['background'] ?? []);

if (is_post() && (string) ($_POST['action'] ?? '') === 'save_global_settings') {
    $postedApp = (array) ($_POST['app'] ?? []);
    $postedUi = (array) ($_POST['ui'] ?? []);
    $postedTypography = (array) (($_POST['builder']['defaults']['typography'] ?? []));
    $postedBackground = (array) (($_POST['builder']['defaults']['background'] ?? []));

    $nextSettings = array_replace_recursive($currentSettings, [
        'app' => [
            'name' => trim((string) ($postedApp['name'] ?? $currentApp['name'] ?? 'Nexus')),
            'url' => trim((string) ($postedApp['url'] ?? $currentApp['url'] ?? current_site_url())),
            'timezone' => trim((string) ($postedApp['timezone'] ?? $currentApp['timezone'] ?? 'America/Sao_Paulo')),
            'debug' => !empty($postedApp['debug']),
            'log_errors' => !empty($postedApp['log_errors']),
            'error_log' => trim((string) ($postedApp['error_log'] ?? $currentApp['error_log'] ?? 'nx-core/logs/error.log')),
            'version' => trim((string) ($currentApp['version'] ?? '0.1.0')),
        ],
        'ui' => [
            'default_theme' => in_array((string) ($postedUi['default_theme'] ?? $currentUi['default_theme'] ?? 'light'), ['light', 'dark'], true)
                ? (string) ($postedUi['default_theme'] ?? $currentUi['default_theme'] ?? 'light')
                : 'light',
            'allow_theme_toggle' => !empty($postedUi['allow_theme_toggle']),
        ],
        'builder' => [
            'defaults' => [
                'typography' => [
                    'font_family' => trim((string) ($postedTypography['font_family'] ?? $currentTypography['font_family'] ?? "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)")),
                    'text_color' => $hexColor($postedTypography['text_color'] ?? ($currentTypography['text_color'] ?? ''), $currentTypography['text_color'] ?? '#111111'),
                    'font_weight' => trim((string) ($postedTypography['font_weight'] ?? $currentTypography['font_weight'] ?? '400')),
                    'font_style' => trim((string) ($postedTypography['font_style'] ?? $currentTypography['font_style'] ?? 'normal')),
                    'text_transform' => trim((string) ($postedTypography['text_transform'] ?? $currentTypography['text_transform'] ?? 'none')),
                    'text_decoration' => trim((string) ($postedTypography['text_decoration'] ?? $currentTypography['text_decoration'] ?? 'none')),
                    'text_align' => trim((string) ($postedTypography['text_align'] ?? $currentTypography['text_align'] ?? 'left')),
                    'font_size' => max(0, (int) ($postedTypography['font_size'] ?? $currentTypography['font_size'] ?? 16)),
                    'font_size_unit' => in_array((string) ($postedTypography['font_size_unit'] ?? $currentTypography['font_size_unit'] ?? 'px'), ['px', 'rem', 'em', 'vw', '%'], true)
                        ? (string) ($postedTypography['font_size_unit'] ?? $currentTypography['font_size_unit'] ?? 'px')
                        : 'px',
                    'line_height' => max(0, (float) ($postedTypography['line_height'] ?? $currentTypography['line_height'] ?? 1.6)),
                    'line_height_unit' => trim((string) ($postedTypography['line_height_unit'] ?? $currentTypography['line_height_unit'] ?? '')),
                    'letter_spacing' => (float) ($postedTypography['letter_spacing'] ?? $currentTypography['letter_spacing'] ?? 0),
                    'letter_spacing_unit' => in_array((string) ($postedTypography['letter_spacing_unit'] ?? $currentTypography['letter_spacing_unit'] ?? 'em'), ['px', 'em', 'rem', 'vw', '%'], true)
                        ? (string) ($postedTypography['letter_spacing_unit'] ?? $currentTypography['letter_spacing_unit'] ?? 'em')
                        : 'em',
                    'word_spacing' => (float) ($postedTypography['word_spacing'] ?? $currentTypography['word_spacing'] ?? 0),
                    'word_spacing_unit' => in_array((string) ($postedTypography['word_spacing_unit'] ?? $currentTypography['word_spacing_unit'] ?? 'px'), ['px', 'em', 'rem', 'vw', '%'], true)
                        ? (string) ($postedTypography['word_spacing_unit'] ?? $currentTypography['word_spacing_unit'] ?? 'px')
                        : 'px',
                    'tags' => (array) ($currentTypography['tags'] ?? []),
                ],
                'background' => [
                    'background_mode' => in_array((string) ($postedBackground['background_mode'] ?? $currentBackground['background_mode'] ?? 'solid'), ['solid', 'gradient', 'image'], true)
                        ? (string) ($postedBackground['background_mode'] ?? $currentBackground['background_mode'] ?? 'solid')
                        : 'solid',
                    'background_color' => $hexColor($postedBackground['background_color'] ?? ($currentBackground['background_color'] ?? ''), $currentBackground['background_color'] ?? '#FFFFFF'),
                    'background_gradient_type' => in_array((string) ($postedBackground['background_gradient_type'] ?? $currentBackground['background_gradient_type'] ?? 'linear'), ['linear', 'radial'], true)
                        ? (string) ($postedBackground['background_gradient_type'] ?? $currentBackground['background_gradient_type'] ?? 'linear')
                        : 'linear',
                    'background_gradient_angle' => max(0, min(360, (int) ($postedBackground['background_gradient_angle'] ?? $currentBackground['background_gradient_angle'] ?? 135))),
                    'background_gradient_from' => $hexColor($postedBackground['background_gradient_from'] ?? ($currentBackground['background_gradient_from'] ?? ''), $currentBackground['background_gradient_from'] ?? '#FFFFFF'),
                    'background_gradient_to' => $hexColor($postedBackground['background_gradient_to'] ?? ($currentBackground['background_gradient_to'] ?? ''), $currentBackground['background_gradient_to'] ?? '#000000'),
                    'background_image' => trim((string) ($postedBackground['background_image'] ?? $currentBackground['background_image'] ?? '')),
                    'background_image_size' => trim((string) ($postedBackground['background_image_size'] ?? $currentBackground['background_image_size'] ?? 'cover')),
                    'background_image_position' => trim((string) ($postedBackground['background_image_position'] ?? $currentBackground['background_image_position'] ?? 'center center')),
                    'background_image_repeat' => trim((string) ($postedBackground['background_image_repeat'] ?? $currentBackground['background_image_repeat'] ?? 'no-repeat')),
                    'background_image_attachment' => trim((string) ($postedBackground['background_image_attachment'] ?? $currentBackground['background_image_attachment'] ?? 'scroll')),
                    'background_blend_mode' => trim((string) ($postedBackground['background_blend_mode'] ?? $currentBackground['background_blend_mode'] ?? 'normal')),
                    'background_image_origin' => trim((string) ($postedBackground['background_image_origin'] ?? $currentBackground['background_image_origin'] ?? 'padding-box')),
                    'background_image_clip' => trim((string) ($postedBackground['background_image_clip'] ?? $currentBackground['background_image_clip'] ?? 'border-box')),
                    'background_overlay_color' => $hexColor($postedBackground['background_overlay_color'] ?? ($currentBackground['background_overlay_color'] ?? ''), $currentBackground['background_overlay_color'] ?? '#000000'),
                    'background_overlay_opacity' => max(0, min(100, (int) ($postedBackground['background_overlay_opacity'] ?? $currentBackground['background_overlay_opacity'] ?? 0))),
                ],
            ],
        ],
    ]);

    if (nexus_write_settings($nextSettings)) {
        redirect_to(site_path('/dash/settings?saved=1'));
    }

    $notice = nx__('Nao foi possivel salvar as configuracoes.');
}

if ($saved) {
    $notice = nx__('Configuracoes globais salvas com sucesso.');
}

$siteName = (string) setting('app.name', 'Nexus');
$hostName = parse_url((string) setting('app.url', current_site_url()), PHP_URL_HOST) ?: 'site local';
$apiVersion = preg_replace('#^api/#', '', trim((string) setting('api.prefix', 'api/v1'), '/'));
$apiVersion = $apiVersion !== '' ? $apiVersion : 'v1';
$apiName = trim((string) setting('api.name', 'nx-json'), '/');
$apiBaseUrl = rtrim(current_site_url(), '/') . '/' . $apiVersion . '/' . $apiName;
$displayName = (string) ($user['name'] ?? 'admin');

Layout::render([
    'site_name' => $siteName,
    'host_name' => $hostName,
    'display_name' => $displayName,
    'page_title' => nx__('Configuracoes globais') . ' - ' . $siteName,
    'page_label' => nx__('Configuracoes'),
    'active_nav' => 'settings',
    'page_count' => (int) (Database::one('SELECT COUNT(*) AS total FROM pages')['total'] ?? 0),
    'api_version' => $apiVersion,
    'api_name' => $apiName,
    'api_base_url' => $apiBaseUrl,
    'show_search' => true,
], static function (array $context) use ($notice, $currentSettings, $currentTypography, $currentBackground): void {
    $app = (array) ($currentSettings['app'] ?? []);
    $ui = (array) ($currentSettings['ui'] ?? []);
    $builderDefaults = (array) ($currentSettings['builder']['defaults'] ?? []);
    $typography = (array) ($builderDefaults['typography'] ?? []);
    $background = (array) ($builderDefaults['background'] ?? []);
    ?>
    <form class="settings-grid" method="post" action="<?= e(site_path('/dash/settings')) ?>">
        <input type="hidden" name="action" value="save_global_settings">

        <section class="panel settings-panel">
            <div class="panel-head-row">
                <div>
                    <h2><?= nx_esc_html__('Aplicacao') ?></h2>
                    <div class="panel-sub"><?= nx_esc_html__('Nome, URL, fuso horario e log do sistema.') ?></div>
                </div>
            </div>
            <?php if ($notice !== ''): ?>
                <div class="notice" style="margin:0 0 16px;"><?= e($notice) ?></div>
            <?php endif; ?>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('Nome do site') ?></span>
                <input class="nx-input" type="text" name="app[name]" value="<?= e((string) ($app['name'] ?? 'Nexus')) ?>">
            </label>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('URL do site') ?></span>
                <input class="nx-input" type="url" name="app[url]" value="<?= e((string) ($app['url'] ?? current_site_url())) ?>">
            </label>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('Timezone') ?></span>
                <input class="nx-input" type="text" name="app[timezone]" value="<?= e((string) ($app['timezone'] ?? 'America/Sao_Paulo')) ?>">
            </label>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('Arquivo de log') ?></span>
                <input class="nx-input" type="text" name="app[error_log]" value="<?= e((string) ($app['error_log'] ?? 'nx-core/logs/error.log')) ?>">
            </label>
            <div class="field">
                <label class="settings-check">
                    <input type="checkbox" name="app[debug]" value="1"<?= !empty($app['debug']) ? ' checked' : '' ?>>
                    <span><?= nx_esc_html__('Habilitar debug') ?></span>
                </label>
                <label class="settings-check">
                    <input type="checkbox" name="app[log_errors]" value="1"<?= !empty($app['log_errors']) ? ' checked' : '' ?>>
                    <span><?= nx_esc_html__('Salvar erros no arquivo') ?></span>
                </label>
            </div>

            <div class="panel settings-inline-panel">
                <div class="panel-head-row">
                    <div>
                        <h2><?= nx_esc_html__('Interface') ?></h2>
                        <div class="panel-sub"><?= nx_esc_html__('Tema padrao e alternancia do tema.') ?></div>
                    </div>
                </div>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Tema padrao') ?></span>
                    <select class="nx-select" name="ui[default_theme]">
                        <option value="light"<?= (string) ($ui['default_theme'] ?? 'light') === 'light' ? ' selected' : '' ?>><?= nx_esc_html__('Claro') ?></option>
                        <option value="dark"<?= (string) ($ui['default_theme'] ?? 'light') === 'dark' ? ' selected' : '' ?>><?= nx_esc_html__('Escuro') ?></option>
                    </select>
                </label>
                <label class="settings-check">
                    <input type="checkbox" name="ui[allow_theme_toggle]" value="1"<?= !empty($ui['allow_theme_toggle']) ? ' checked' : '' ?>>
                    <span><?= nx_esc_html__('Permitir alternar tema') ?></span>
                </label>
            </div>
        </section>

        <section class="panel settings-panel">
            <div class="panel-head-row">
                <div>
                    <h2><?= nx_esc_html__('Tipografia padrao') ?></h2>
                    <div class="panel-sub"><?= nx_esc_html__('Valores usados como base no editor e no front.') ?></div>
                </div>
            </div>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('Familia') ?></span>
                <input class="nx-input" type="text" name="builder[defaults][typography][font_family]" value="<?= e((string) ($typography['font_family'] ?? $currentTypography['font_family'] ?? "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)")) ?>">
            </label>
            <label class="field">
                <span class="nx-label"><?= nx_esc_html__('Cor do texto') ?></span>
                <input class="nx-input" type="text" name="builder[defaults][typography][text_color]" value="<?= e((string) ($typography['text_color'] ?? $currentTypography['text_color'] ?? '')) ?>" placeholder="#111111">
            </label>
            <div class="settings-pair">
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Tamanho') ?></span>
                    <input class="nx-input" type="number" name="builder[defaults][typography][font_size]" min="0" step="1" value="<?= e((string) ((int) ($typography['font_size'] ?? $currentTypography['font_size'] ?? 16))) ?>">
                </label>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Unidade') ?></span>
                    <select class="nx-select" name="builder[defaults][typography][font_size_unit]">
                        <?php foreach (['px', 'rem', 'em', 'vw', '%'] as $unit): ?>
                            <option value="<?= e($unit) ?>"<?= (string) ($typography['font_size_unit'] ?? $currentTypography['font_size_unit'] ?? 'px') === $unit ? ' selected' : '' ?>><?= e($unit) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div class="settings-pair">
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Peso') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][typography][font_weight]" value="<?= e((string) ($typography['font_weight'] ?? $currentTypography['font_weight'] ?? '400')) ?>">
                </label>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Estilo') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][typography][font_style]" value="<?= e((string) ($typography['font_style'] ?? $currentTypography['font_style'] ?? 'normal')) ?>">
                </label>
            </div>
            <div class="settings-pair">
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Transformacao') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][typography][text_transform]" value="<?= e((string) ($typography['text_transform'] ?? $currentTypography['text_transform'] ?? 'none')) ?>">
                </label>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Decoracao') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][typography][text_decoration]" value="<?= e((string) ($typography['text_decoration'] ?? $currentTypography['text_decoration'] ?? 'none')) ?>">
                </label>
            </div>
            <div class="settings-pair">
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Altura da linha') ?></span>
                    <input class="nx-input" type="number" name="builder[defaults][typography][line_height]" min="0" step="0.01" value="<?= e((string) ((float) ($typography['line_height'] ?? $currentTypography['line_height'] ?? 1.6))) ?>">
                </label>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Alinhamento') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][typography][text_align]" value="<?= e((string) ($typography['text_align'] ?? $currentTypography['text_align'] ?? 'left')) ?>">
                </label>
            </div>

            <div class="panel settings-inline-panel">
                <div class="panel-head-row">
                    <div>
                        <h2><?= nx_esc_html__('Background padrao') ?></h2>
                        <div class="panel-sub"><?= nx_esc_html__('Cor, degradê, imagem e overlay usados como base.') ?></div>
                    </div>
                </div>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Modo') ?></span>
                    <select class="nx-select" name="builder[defaults][background][background_mode]">
                        <?php foreach (['solid' => 'Cor', 'gradient' => 'Degrade', 'image' => 'Imagem'] as $value => $label): ?>
                            <option value="<?= e($value) ?>"<?= (string) ($background['background_mode'] ?? $currentBackground['background_mode'] ?? 'solid') === $value ? ' selected' : '' ?>><?= nx_esc_html($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="settings-pair">
                    <label class="field">
                        <span class="nx-label"><?= nx_esc_html__('Cor') ?></span>
                        <input class="nx-input" type="text" name="builder[defaults][background][background_color]" value="<?= e((string) ($background['background_color'] ?? $currentBackground['background_color'] ?? '')) ?>" placeholder="#FFFFFF">
                    </label>
                    <label class="field">
                        <span class="nx-label"><?= nx_esc_html__('Opacidade do overlay') ?></span>
                        <input class="nx-input" type="number" name="builder[defaults][background][background_overlay_opacity]" min="0" max="100" step="1" value="<?= e((string) ((int) ($background['background_overlay_opacity'] ?? $currentBackground['background_overlay_opacity'] ?? 0))) ?>">
                    </label>
                </div>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Cor do overlay') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][background][background_overlay_color]" value="<?= e((string) ($background['background_overlay_color'] ?? $currentBackground['background_overlay_color'] ?? '')) ?>" placeholder="#000000">
                </label>
                <label class="field">
                    <span class="nx-label"><?= nx_esc_html__('Imagem de fundo') ?></span>
                    <input class="nx-input" type="text" name="builder[defaults][background][background_image]" value="<?= e((string) ($background['background_image'] ?? $currentBackground['background_image'] ?? '')) ?>" placeholder="https://...">
                </label>
            </div>

            <div class="settings-actions">
                <button class="btn btn-primary" type="submit"><?= nx_esc_html__('Salvar configuracoes') ?></button>
            </div>
        </section>

        <aside class="panel settings-panel settings-summary">
            <div class="panel-head-row">
                <div>
                    <h2><?= nx_esc_html__('Resumo atual') ?></h2>
                    <div class="panel-sub"><?= nx_esc_html__('Configuracoes carregadas agora pelo sistema.') ?></div>
                </div>
            </div>
            <div class="settings-summary-item">
                <strong><?= nx_esc_html__('Tema') ?></strong>
                <span><?= nx_esc_html__((string) setting('ui.default_theme', 'light')) ?></span>
            </div>
            <div class="settings-summary-item">
                <strong><?= nx_esc_html__('Familia') ?></strong>
                <span><?= nx_esc_html__((string) setting('builder.defaults.typography.font_family', "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)")) ?></span>
            </div>
            <div class="settings-summary-item">
                <strong><?= nx_esc_html__('Background') ?></strong>
                <span><?= nx_esc_html__((string) setting('builder.defaults.background.background_mode', 'solid')) ?></span>
            </div>
            <div class="settings-summary-item">
                <strong><?= nx_esc_html__('Log') ?></strong>
                <span><?= nx_esc_html__((string) setting('app.error_log', 'nx-core/logs/error.log')) ?></span>
            </div>

            <?= nexus_render_region('settings.sidebar', $context) ?>
            <?= nexus_render_region('settings.after_content', $context) ?>
        </aside>
    </form>
    <?php
});
