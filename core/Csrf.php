<?php

class Csrf
{
    public static function token(): string
    {
        $token = Session::get('_csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            Session::put('_csrf_token', $token);
        }

        return $token;
    }

    public static function validate(?string $token): bool
    {
        $sessionToken = Session::get('_csrf_token');
        return is_string($token) && is_string($sessionToken) && hash_equals($sessionToken, $token);
    }

    public static function ensure(): void
    {
        if (Request::method() === 'POST' && !self::validate((string) Request::input('_token', ''))) {
            http_response_code(419);
            exit('Token CSRF invalido.');
        }
    }
}
