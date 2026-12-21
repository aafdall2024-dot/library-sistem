<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('penulis', 'email')) {
            Schema::table('penulis', function (Blueprint $table) {
                $table->string('email', 100)->nullable();
            });
        }

        if (! Schema::hasColumn('penulis', 'no_telepon')) {
            Schema::table('penulis', function (Blueprint $table) {
                $table->string('no_telepon', 20)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong: kolom bisa sudah ada sebelum migrasi ini,
        // jadi rollback tidak boleh menghapus datanya.
    }
};