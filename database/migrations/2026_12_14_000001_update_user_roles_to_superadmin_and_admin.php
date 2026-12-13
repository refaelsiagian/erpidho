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
        DB::table('users')
            ->where('role', 'Pemilik')
            ->update(['role' => 'Superadmin']);

        DB::table('users')
            ->where('role', 'Keluarga')
            ->update(['role' => 'Admin']);

        DB::table('users')
            ->where('username', 'pemilik')
            ->update([
                'username' => 'superadmin',
                'nama_lengkap' => 'Ridho Pratama (Superadmin)',
            ]);

        DB::table('users')
            ->where('username', 'keluarga')
            ->update([
                'username' => 'admin',
                'nama_lengkap' => 'Siti Aminah (Admin)',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')
            ->where('role', 'Superadmin')
            ->update(['role' => 'Pemilik']);

        DB::table('users')
            ->where('role', 'Admin')
            ->update(['role' => 'Keluarga']);

        DB::table('users')
            ->where('username', 'superadmin')
            ->update([
                'username' => 'pemilik',
                'nama_lengkap' => 'Ridho Pratama (Pemilik)',
            ]);

        DB::table('users')
            ->where('username', 'admin')
            ->update([
                'username' => 'keluarga',
                'nama_lengkap' => 'Siti Aminah (Keluarga)',
            ]);
    }
};
