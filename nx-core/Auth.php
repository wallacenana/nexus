<?php

namespace Nexus\Core;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        if (!Database::isReady()) {
            return false;
        }

        $user = Database::one('SELECT * FROM users WHERE email = :email LIMIT 1', [
            'email' => $email,
        ]);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION[setting('auth.session_key', 'nexus_user_id')] = (int) $user['id'];

        return true;
    }

    public static function check(): bool
    {
        if (!Database::isReady()) {
            return false;
        }

        return isset($_SESSION[setting('auth.session_key', 'nexus_user_id')]);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return Database::one('SELECT * FROM users WHERE id = :id LIMIT 1', [
            'id' => (int) $_SESSION[setting('auth.session_key', 'nexus_user_id')],
        ]);
    }

    public static function requireLogin(): void
    {
        if (!Database::isReady()) {
            render_setup_screen(
                'Nexus ainda nao esta pronto',
                'Inicie o MySQL do XAMPP para habilitar o painel e o login.',
                [
                    'Banco: ' . setting('database.host', '127.0.0.1') . ':' . setting('database.port', 3306),
                    'Erro: ' . (Database::error() ?? 'conexao indisponivel'),
                ]
            );
        }

        if (!self::check()) {
            redirect_to('/dash/login');
        }
    }

    public static function logout(): void
    {
        unset($_SESSION[setting('auth.session_key', 'nexus_user_id')]);
        session_regenerate_id(true);
    }
}
