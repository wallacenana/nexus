<?php

if (!function_exists('nexus_normalize_locale')) {
    function nexus_normalize_locale(?string $locale = null): string
    {
        $locale = trim((string) ($locale ?? setting('i18n.locale', setting('app.locale', 'pt-BR'))));

        return $locale !== '' ? $locale : 'pt-BR';
    }
}

if (!function_exists('nexus_fallback_locale')) {
    function nexus_fallback_locale(): string
    {
        return nexus_normalize_locale((string) setting('i18n.fallback_locale', 'pt-BR'));
    }
}

if (!function_exists('nexus_translation_registry')) {
    function nexus_translation_registry(): array
    {
        if (!isset($GLOBALS['nexus_translation_registry']) || !is_array($GLOBALS['nexus_translation_registry'])) {
            $GLOBALS['nexus_translation_registry'] = [];
        }

        return $GLOBALS['nexus_translation_registry'];
    }
}

if (!function_exists('nexus_set_translation_registry')) {
    function nexus_set_translation_registry(array $registry): void
    {
        $GLOBALS['nexus_translation_registry'] = $registry;
    }
}

if (!function_exists('nexus_translation_cache')) {
    function nexus_translation_cache(): array
    {
        if (!isset($GLOBALS['nexus_translation_cache']) || !is_array($GLOBALS['nexus_translation_cache'])) {
            $GLOBALS['nexus_translation_cache'] = [];
        }

        return $GLOBALS['nexus_translation_cache'];
    }
}

if (!function_exists('nexus_set_translation_cache')) {
    function nexus_set_translation_cache(array $cache): void
    {
        $GLOBALS['nexus_translation_cache'] = $cache;
    }
}

if (!function_exists('nexus_register_translations')) {
    function nexus_register_translations(string $locale, string $domain, array $messages): void
    {
        $locale = nexus_normalize_locale($locale);
        $domain = trim($domain) !== '' ? trim($domain) : 'core';

        $registry = nexus_translation_registry();
        if (!isset($registry[$locale]) || !is_array($registry[$locale])) {
            $registry[$locale] = [];
        }

        if (!isset($registry[$locale][$domain]) || !is_array($registry[$locale][$domain])) {
            $registry[$locale][$domain] = [];
        }

        $registry[$locale][$domain] = array_replace($registry[$locale][$domain], array_filter($messages, static fn (mixed $value): bool => is_string($value)));
        nexus_set_translation_registry($registry);

        $cache = nexus_translation_cache();
        unset($cache[$locale]);
        nexus_set_translation_cache($cache);
    }
}

if (!function_exists('nexus_merge_translation_catalog')) {
    function nexus_merge_translation_catalog(array $catalog, array $loaded): array
    {
        $isNested = false;
        foreach ($loaded as $value) {
            if (is_array($value)) {
                $isNested = true;
                break;
            }
        }

        if (!$isNested) {
            $loaded = [
                'core' => array_filter($loaded, static fn (mixed $value): bool => is_string($value)),
            ];
        }

        foreach ($loaded as $domain => $messages) {
            if (!is_array($messages)) {
                continue;
            }

            if (!isset($catalog[$domain]) || !is_array($catalog[$domain])) {
                $catalog[$domain] = [];
            }

            $catalog[$domain] = array_replace(
                $catalog[$domain],
                array_filter($messages, static fn (mixed $value): bool => is_string($value))
            );
        }

        return $catalog;
    }
}

if (!function_exists('nexus_translation_catalog')) {
    function nexus_translation_catalog(?string $locale = null): array
    {
        $locale = nexus_normalize_locale($locale);
        $cache = nexus_translation_cache();

        if (isset($cache[$locale]) && is_array($cache[$locale])) {
            return $cache[$locale];
        }

        $catalog = [];
        $files = [
            base_path('nx-core/lang/' . $locale . '.php'),
            base_path('nx-user/lang/' . $locale . '.php'),
        ];

        foreach ($files as $file) {
            if (!is_file($file)) {
                continue;
            }

            $loaded = require $file;
            if (is_array($loaded)) {
                $catalog = nexus_merge_translation_catalog($catalog, $loaded);
            }
        }

        $registry = nexus_translation_registry();
        if (isset($registry[$locale]) && is_array($registry[$locale])) {
            $catalog = nexus_merge_translation_catalog($catalog, $registry[$locale]);
        }

        $cache[$locale] = $catalog;
        nexus_set_translation_cache($cache);

        return $catalog;
    }
}

if (!function_exists('nexus_translate')) {
    function nexus_translate(string $text, array $replace = [], ?string $domain = null, ?string $locale = null): string
    {
        $catalog = nexus_translation_catalog($locale);
        $translated = $text;

        if ($domain !== null && isset($catalog[$domain][$text])) {
            $translated = (string) $catalog[$domain][$text];
        } else {
            foreach ($catalog as $messages) {
                if (isset($messages[$text])) {
                    $translated = (string) $messages[$text];
                    break;
                }
            }
        }

        foreach ($replace as $needle => $value) {
            $translated = str_replace((string) $needle, (string) $value, $translated);
        }

        return $translated;
    }
}

if (!function_exists('nx__')) {
    function nx__(string $text, ?string $domain = null, ?string $locale = null): string
    {
        return nexus_translate($text, [], $domain, $locale);
    }
}

if (!function_exists('nx_e')) {
    function nx_e(string $text, ?string $domain = null, ?string $locale = null): void
    {
        echo nx__($text, $domain, $locale);
    }
}

if (!function_exists('nx_esc_html')) {
    function nx_esc_html(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('nx_esc_html__')) {
    function nx_esc_html__(string $text, ?string $domain = null, ?string $locale = null): string
    {
        return nx_esc_html(nx__($text, $domain, $locale));
    }
}

if (!function_exists('nx_esc_html_e')) {
    function nx_esc_html_e(string $text, ?string $domain = null, ?string $locale = null): void
    {
        echo nx_esc_html__($text, $domain, $locale);
    }
}

if (!function_exists('nx_esc_attr')) {
    function nx_esc_attr(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('nx_esc_attr__')) {
    function nx_esc_attr__(string $text, ?string $domain = null, ?string $locale = null): string
    {
        return nx_esc_attr(nx__($text, $domain, $locale));
    }
}

if (!function_exists('nx_esc_attr_e')) {
    function nx_esc_attr_e(string $text, ?string $domain = null, ?string $locale = null): void
    {
        echo nx_esc_attr__($text, $domain, $locale);
    }
}

if (!function_exists('nx_esc_textarea')) {
    function nx_esc_textarea(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('nx_esc_textarea__')) {
    function nx_esc_textarea__(string $text, ?string $domain = null, ?string $locale = null): string
    {
        return nx_esc_textarea(nx__($text, $domain, $locale));
    }
}

if (!function_exists('nx_esc_url')) {
    function nx_esc_url(mixed $url): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }

        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        $scheme = strtolower((string) (parse_url($url, PHP_URL_SCHEME) ?? ''));
        if ($scheme !== '' && !in_array($scheme, ['http', 'https', 'mailto', 'tel', 'ftp', 'ftps'], true)) {
            return '';
        }

        return htmlspecialchars($url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
