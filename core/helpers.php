<?php

function app_url(string $path = ''): string
{
    $baseUrl = trim((string) Config::get('URL_BASE', ''), " \t\n\r\0\x0B`");
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function old(string $key, mixed $default = ''): mixed
{
    return Session::get('_old')[$key] ?? $default;
}

function with_old(array $input): void
{
    Session::put('_old', $input);
}

function clear_old(): void
{
    Session::forget('_old');
}

function only_numbers(?string $value): string
{
    return preg_replace('/\D+/', '', (string) $value) ?? '';
}

function format_cnpj(?string $value): string
{
    $numbers = str_pad(only_numbers($value), 14, '0', STR_PAD_LEFT);
    return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $numbers) ?: $numbers;
}

function format_date(?string $date): string
{
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : '-';
}

function now_date(): string
{
    return date('Y-m-d');
}
