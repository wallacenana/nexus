<?php

require_once base_path('nx-core/functions.php');

$GLOBALS['nexus_setting'] = setting();

date_default_timezone_set(setting('app.timezone', 'America/Sao_Paulo'));

$debugEnabled = nexus_debug_enabled();
$logErrorsEnabled = nexus_log_errors_enabled();
$logPath = nexus_error_log_path();

error_reporting(E_ALL);
ini_set('display_errors', $debugEnabled ? '1' : '0');
ini_set('display_startup_errors', $debugEnabled ? '1' : '0');
ini_set('html_errors', '0');
ini_set('log_errors', $logErrorsEnabled ? '1' : '0');

if ($logErrorsEnabled) {
    $logDir = dirname($logPath);
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }

    ini_set('error_log', $logPath);
}

$fatalErrorTypes = [
    E_ERROR,
    E_PARSE,
    E_CORE_ERROR,
    E_COMPILE_ERROR,
    E_USER_ERROR,
    E_RECOVERABLE_ERROR,
];

$renderMinimalErrorPage = static function (string $headline, string $message, array $details = []): void {
    $theme = theme_mode();
    http_response_code(500);
    echo '<!doctype html><html lang="pt-BR" data-theme="' . e($theme) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($headline) . ' - Nexus</title><link rel="stylesheet" href="' . e(site_path('/nx-admin/assets/css/nx-style.css')) . '"><link rel="stylesheet" href="' . e(site_path('/nx-core/assets/css/setup.css')) . '"></head><body><main class="setup-shell"><section class="setup-card"><div class="setup-top"><div><p class="setup-kicker">Nexus</p><h1>' . nx_esc_html($headline) . '</h1></div></div><p class="setup-message">' . nx_esc_html($message) . '</p>';
    if ($details !== []) {
        echo '<pre class="setup-code">';
        foreach ($details as $line) {
            echo nx_esc_html((string) $line) . "\n";
        }
        echo '</pre>';
    }
    echo '</section></main></body></html>';
};

set_error_handler(static function (int $severity, string $message, string $file, int $line) use ($debugEnabled): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    nexus_log($message, [
        'severity' => $severity,
        'file' => $file,
        'line' => $line,
    ], 'WARNING');

    return true;
});

set_exception_handler(static function (\Throwable $throwable) use ($renderMinimalErrorPage): void {
    nexus_log($throwable->getMessage(), [
        'type' => get_class($throwable),
        'file' => $throwable->getFile(),
        'line' => $throwable->getLine(),
        'trace' => $throwable->getTraceAsString(),
    ], 'ERROR');

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $throwable->getMessage() . PHP_EOL);
        exit(1);
    }

    $details = nexus_debug_enabled()
        ? [
            'Tipo: ' . get_class($throwable),
            'Arquivo: ' . $throwable->getFile(),
            'Linha: ' . $throwable->getLine(),
            'Trace: ' . $throwable->getTraceAsString(),
        ]
        : [
            'Log: ' . nexus_error_log_path(),
        ];

    if (!headers_sent()) {
        try {
            render_setup_screen(
                'Nexus encontrou um erro',
                nexus_debug_enabled() ? $throwable->getMessage() : 'Ocorreu um erro inesperado. Verifique o log.',
                $details
            );
        } catch (\Throwable $renderError) {
            $renderMinimalErrorPage(
                'Nexus encontrou um erro',
                nexus_debug_enabled() ? $throwable->getMessage() : 'Ocorreu um erro inesperado. Verifique o log.',
                $details
            );
        }

        return;
    }

    $renderMinimalErrorPage(
        'Nexus encontrou um erro',
        nexus_debug_enabled() ? $throwable->getMessage() : 'Ocorreu um erro inesperado. Verifique o log.',
        $details
    );
});

register_shutdown_function(static function () use ($fatalErrorTypes, $renderMinimalErrorPage): void {
    $error = error_get_last();
    if (!is_array($error) || !isset($error['type']) || !in_array($error['type'], $fatalErrorTypes, true)) {
        return;
    }

    nexus_log($error['message'] ?? 'Fatal error', [
        'type' => $error['type'],
        'file' => $error['file'] ?? '',
        'line' => $error['line'] ?? 0,
    ], 'ERROR');

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, ($error['message'] ?? 'Fatal error') . PHP_EOL);
        exit(1);
    }

    $details = nexus_debug_enabled()
        ? [
            'Tipo: ' . (string) ($error['type'] ?? ''),
            'Arquivo: ' . (string) ($error['file'] ?? ''),
            'Linha: ' . (string) ($error['line'] ?? ''),
            'Log: ' . nexus_error_log_path(),
        ]
        : [
            'Log: ' . nexus_error_log_path(),
        ];

    if (!headers_sent()) {
        try {
            render_setup_screen(
                'Nexus encontrou um erro fatal',
                nexus_debug_enabled() ? (string) ($error['message'] ?? 'Erro fatal') : 'Ocorreu um erro inesperado. Verifique o log.',
                $details
            );
        } catch (\Throwable $renderError) {
            $renderMinimalErrorPage(
                'Nexus encontrou um erro fatal',
                nexus_debug_enabled() ? (string) ($error['message'] ?? 'Erro fatal') : 'Ocorreu um erro inesperado. Verifique o log.',
                $details
            );
        }

        return;
    }

    $renderMinimalErrorPage(
        'Nexus encontrou um erro fatal',
        nexus_debug_enabled() ? (string) ($error['message'] ?? 'Erro fatal') : 'Ocorreu um erro inesperado. Verifique o log.',
        $details
    );
});

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once base_path('nx-core/Database.php');
require_once base_path('nx-core/Auth.php');
require_once base_path('nx-core/Upload.php');
require_once base_path('nx-core/Plugins.php');

\Nexus\Core\Database::boot();
\Nexus\Core\Plugins::boot();
