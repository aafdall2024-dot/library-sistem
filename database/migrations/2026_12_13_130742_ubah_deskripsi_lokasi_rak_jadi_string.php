<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rak', function (Blueprint $table) {
            $table->text('deskripsi_lokasi')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('rak', function (Blueprint $table) {
            $table->integer('deskripsi_lokasi')->nullable()->default(1)->change();
        });
    }
};