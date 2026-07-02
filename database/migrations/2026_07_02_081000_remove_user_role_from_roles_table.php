<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $userRoleId = DB::table('roles')
            ->whereRaw('LOWER(name) = ?', ['user'])
            ->value('id');

        if (! $userRoleId) {
            return;
        }

        $viewerRoleId = DB::table('roles')
            ->whereRaw('LOWER(name) = ?', ['viewer'])
            ->value('id');

        if ($viewerRoleId) {
            DB::table('users')
                ->where('role_id', $userRoleId)
                ->update(['role_id' => $viewerRoleId]);
        }

        DB::table('roles')
            ->where('id', $userRoleId)
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $exists = DB::table('roles')
            ->whereRaw('LOWER(name) = ?', ['user'])
            ->exists();

        if (! $exists) {
            DB::table('roles')->insert([
                'name' => 'User',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};