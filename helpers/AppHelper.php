<?php

function status_badge_class(string $status): string
{
    return match ($status) {
        'Vigente' => 'badge badge-success',
        'Proxima do vencimento' => 'badge badge-warning',
        'Vencida' => 'badge badge-danger',
        'Pendente' => 'badge badge-muted',
        'Renovada' => 'badge badge-info',
        default => 'badge badge-muted',
    };
}

function active_menu(string $needle): string
{
    return str_contains(Request::path(), $needle) ? 'menu-link active' : 'menu-link';
}
