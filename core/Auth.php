<?php

class Auth
{
    public static function bootstrap(): void
    {
        if (!Session::get('user')) {
            return;
        }
    }

    public static function attempt(string $email, string $password): bool
    {
        $model = new User();
        $user = $model->findByEmail($email);

        if (!$user || !(bool) $user['is_active']) {
            return false;
        }

        if (!password_verify($password, (string) $user['password'])) {
            return false;
        }

        Session::regenerate();
        unset($user['password']);
        Session::put('user', $user);
        return true;
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function guest(): bool
    {
        return !self::check();
    }

    public static function logout(): void
    {
        Session::destroy();
        Session::start();
    }

    public static function hasRole(array|string $roles): bool
    {
        $roles = (array) $roles;
        $currentRole = self::user()['role'] ?? null;
        return in_array($currentRole, $roles, true);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Faca login para continuar.');
            redirect('/login');
        }
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            redirect('/dashboard');
        }
    }

    public static function requireRole(array|string $roles): void
    {
        if (!self::hasRole($roles)) {
            Session::flash('error', 'Voce nao possui permissao para acessar este recurso.');
            redirect('/dashboard');
        }
    }
}
