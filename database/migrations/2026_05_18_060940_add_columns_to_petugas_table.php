<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('petugas', function (Blueprint $table) {
            $table->string('nama');
            $table->string('nip')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->foreignId('unit_id')->nullable()->constrained('units')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('petugas', function (Blueprint $table) {
            $table->dropColumn(['nama', 'nip', 'email', 'telepon', 'unit_id']);
        });
    }
};  // <-- pastikan ini ada!