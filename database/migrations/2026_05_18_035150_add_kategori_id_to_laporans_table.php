<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            // Tambah kolom kategori_id setelah kolom 'kategori' lama
            $table->unsignedBigInteger('kategori_id')->nullable()->after('kategori');

            // Foreign key ke tabel kategoris
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategoris')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};