<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('isbn', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Sengaja tidak dikembalikan ke NOT NULL, karena akan gagal kalau sudah ada buku tanpa ISBN.
    }
};