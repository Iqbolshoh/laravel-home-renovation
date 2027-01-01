<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Ties a resource's create / edit / delete pages and actions to the
 * "<prefix>.<action>" permissions seeded by RolePermissionSeeder.
 *
 * Without this, Filament allows every action when no model policy exists,
 * so a read-only user could still open the create and edit pages by URL.
 */
trait AuthorizesWithPermissions
{
    abstract protected static function permissionPrefix(): string;

    protected static function userCan(string $action): bool
    {
        return auth()->user()?->can(static::permissionPrefix() . '.' . $action) ?? false;
    }

    public static function canAccess(): bool
    {
        return static::userCan('view');
    }

    public static function canViewAny(): bool
    {
        return static::userCan('view');
    }

    public static function canView(Model $record): bool
    {
        return static::userCan('view');
    }

    public static function canCreate(): bool
    {
        return static::userCan('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::userCan('edit');
    }

    public static function canDelete(Model $record): bool
    {
        return static::userCan('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::userCan('delete');
    }
}
