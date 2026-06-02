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
