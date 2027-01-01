<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Renames the transliterated "studia" table and permissions to the English "studio".
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('about_studias') && ! Schema::hasTable('about_studios')) {
            Schema::rename('about_studias', 'about_studios');
        }

        $this->renamePermissions('about-studia.', 'about-studio.');
    }

    public function down(): void
    {
        if (Schema::hasTable('about_studios') && ! Schema::hasTable('about_studias')) {
            Schema::rename('about_studios', 'about_studias');
        }

        $this->renamePermissions('about-studio.', 'about-studia.');
    }

    private function renamePermissions(string $from, string $to): void
    {
        $table = config('permission.table_names.permissions', 'permissions');

        if (! Schema::hasTable($table)) {
            return;
        }

        foreach (['view', 'edit'] as $action) {
            DB::table($table)->where('name', $from . $action)->update(['name' => $to . $action]);
        }

        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
