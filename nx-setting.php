<?php

return array(
  'app' =>
  array(
    'name' => 'Nexus',
    'url' => 'http://localhost/nexus',
    'timezone' => 'America/Sao_Paulo',
    'debug' => true,
    'log_errors' => true,
    'error_log' => 'nx-core/logs/error.log',
    'version' => '0.1.0',
  ),
  'database' =>
  array(
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'nexus',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
  ),
  'auth' =>
  array(
    'session_key' => 'nexus_user_id',
    'cookie_name' => 'nexus_session',
    'two_factor_method' => 'authenticator',
    'default_admin' =>
    array(
      'name' => 'admin',
      'email' => 'walacenatanrodrigues@gmail.com',
      'password' => 'uMwfdBIAN39mj#',
    ),
  ),
  'crypto' =>
  array(
    'key' => '5a45d6670509b2dd02c2e8ba0ee16adceefe5a504faae5fb851ea2bced1c6b6f',
    'cipher' => 'AES-256-CBC',
    'password_algo' => PASSWORD_DEFAULT,
  ),
  'permissions' =>
  array(
    'default_role' => 'admin',
    'roles' =>
    array(
      0 => 'admin',
      1 => 'editor',
      2 => 'author',
      3 => 'user',
    ),
  ),
  'uploads' =>
  array(
    'base_dir' => 'n-user/uploads',
    'month_format' => 'Y/m',
  ),
  'api' =>
  array(
    'prefix' => 'api/v1',
    'name' => 'nx-json',
  ),
  'plugins' =>
  array(
    'active' =>
    array(),
    'regions' =>
    array(
      0 => 'dashboard.topbar.right',
      1 => 'dashboard.sidebar.header',
      2 => 'dashboard.sidebar.menu.after',
      3 => 'dashboard.sidebar.footer',
      4 => 'dashboard.hero.after',
      5 => 'dashboard.stats.after',
      6 => 'dashboard.quick_actions.after',
      7 => 'dashboard.right_panel.after',
      8 => 'page.sidebar.left',
      9 => 'page.content.before',
      10 => 'page.content.after',
      11 => 'editor.toolbar.after',
      12 => 'editor.sidebar',
      13 => 'editor.below_content',
      14 => 'editor.after_content',
      15 => 'pages.list.toolbar',
      16 => 'pages.list.after',
      17 => 'posts.list.toolbar',
      18 => 'posts.list.after',
      19 => 'templates.list.toolbar',
      20 => 'templates.list.after',
      21 => 'menu.editor.sidebar',
      22 => 'settings.sidebar',
      23 => 'settings.after_content',
      24 => 'plugins.screen.header',
      25 => 'plugins.screen.after_cards',
    ),
  ),
  'ui' =>
  array(
    'default_theme' => 'light',
    'allow_theme_toggle' => true,
  ),
  'builder' =>
  array(
    'defaults' =>
    array(
      'typography' =>
      array(
        'font_family' => "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)",
        'text_color' => '',
        'font_weight' => '400',
        'font_style' => 'normal',
        'text_transform' => 'none',
        'text_decoration' => 'none',
        'text_align' => 'left',
        'font_size_unit' => 'px',
        'line_height_unit' => '',
        'letter_spacing_unit' => 'em',
        'word_spacing_unit' => 'px',
        'tags' =>
        array(
          'p' =>
          array(
            'font_size' => 16,
            'font_weight' => '400',
            'line_height' => 1.6,
            'letter_spacing' => 0,
          ),
          'h1' =>
          array(
            'font_size' => 48,
            'font_weight' => '700',
            'line_height' => 1.1,
            'letter_spacing' => -0.03,
          ),
          'h2' =>
          array(
            'font_size' => 40,
            'font_weight' => '700',
            'line_height' => 1.12,
            'letter_spacing' => -0.025,
          ),
          'h3' =>
          array(
            'font_size' => 32,
            'font_weight' => '700',
            'line_height' => 1.15,
            'letter_spacing' => -0.02,
          ),
          'h4' =>
          array(
            'font_size' => 24,
            'font_weight' => '600',
            'line_height' => 1.2,
            'letter_spacing' => -0.01,
          ),
          'h5' =>
          array(
            'font_size' => 20,
            'font_weight' => '600',
            'line_height' => 1.25,
            'letter_spacing' => 0,
          ),
          'h6' =>
          array(
            'font_size' => 16,
            'font_weight' => '600',
            'line_height' => 1.3,
            'letter_spacing' => 0,
          ),
        ),
      ),
      'background' =>
      array(
        'background_mode' => 'solid',
        'background_color' => '',
        'background_gradient_type' => 'linear',
        'background_gradient_angle' => 135,
        'background_gradient_from' => '',
        'background_gradient_to' => '',
        'background_image' => '',
        'background_image_size' => 'cover',
        'background_image_position' => 'center center',
        'background_image_repeat' => 'no-repeat',
        'background_image_attachment' => 'scroll',
        'background_blend_mode' => 'normal',
        'background_image_origin' => 'padding-box',
        'background_image_clip' => 'border-box',
        'background_overlay_color' => '',
        'background_overlay_opacity' => 0,
      ),
    ),
  ),
  'i18n' =>
  array(
    'locale' => 'pt-BR',
    'fallback_locale' => 'pt-BR',
    'textdomain' => 'nexus',
  ),
  'install' =>
  array(
    'completed' => true,
    'installed_at' => '2026-06-14T00:58:52-03:00',
  ),
);
