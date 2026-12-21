<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            // Jika punya foreign key (misalnya ke tabel penerbit/publishers):
            // $table->dropForeign(['publisher_id']);

            $table->unsignedBigInteger('publisher_id')->nullable()->change();

            // Jika sebelumnya ada foreign key, pasang lagi dengan nullOnDelete:
            // $table->foreign('publisher_id')->references('id')->on('penerbit')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            // $table->dropForeign(['publisher_id']);
            $table->unsignedBigInteger('publisher_id')->nullable(false)->change();
            // $table->foreign('publisher_id')->references('id')->on('penerbit');
        });
    }
};