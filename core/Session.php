<?php

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name((string) Config::get('SESSION_NAME', 'app_session'));
            self::configureSavePath();
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
            session_start();
        }

        self::enforceTimeout();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function consumeFlash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
    }

    private static function enforceTimeout(): void
    {
        $timeout = (int) Config::get('SESSION_TIMEOUT', 1800);
        $lastActivity = (int) ($_SESSION['_last_activity'] ?? time());

        if (!empty($_SESSION['user']) && (time() - $lastActivity) > $timeout) {
            $message = 'Sua sessao expirou por inatividade.';
            self::destroy();
            self::start();
            self::flash('error', $message);
        }

        $_SESSION['_last_activity'] = time();
    }

    private static function configureSavePath(): void
    {
        $configuredPath = (string) Config::get('SESSION_SAVE_PATH', '');
        $currentPath = (string) session_save_path();
        $savePath = $configuredPath !== '' ? $configuredPath : $currentPath;

        if ($savePath === '') {
            return;
        }

        if (!is_dir($savePath)) {
            mkdir($savePath, 0775, true);
        }

        if (is_dir($savePath) && is_writable($savePath)) {
            session_save_path($savePath);
        }
    }
}
