<?php

function can_manage(): bool
{
    return Auth::hasRole(['Administrador', 'Gestor']);
}

function is_admin(): bool
{
    return Auth::hasRole('Administrador');
}

function action_button_class(string $action): string
{
    return match ($action) {
        'view' => 'btn btn-action btn-action-view',
        'edit' => 'btn btn-action btn-action-edit',
        'delete' => 'btn btn-action btn-action-delete',
        'status' => 'btn btn-action btn-action-status',
        default => 'btn btn-action btn-secondary',
    };
}

function delete_button_attrs(bool $blocked, string $reason = ''): string
{
    $attrs = [
        'data-delete-blocked="' . ($blocked ? '1' : '0') . '"',
    ];

    if ($reason !== '') {
        $attrs[] = 'data-delete-block-reason="' . e($reason) . '"';
    }

    if ($blocked) {
        $attrs[] = 'title="' . e($reason) . '"';
        $attrs[] = 'aria-disabled="true"';
    }

    return implode(' ', $attrs);
}
