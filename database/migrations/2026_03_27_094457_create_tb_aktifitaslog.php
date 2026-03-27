<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_aktifitaslog', function (Blueprint $table) {
            $table->uuid('id_aktifitas');
            $table->uuid('id_thakad');
            $table->uuid('id_sub');
            $table->uuid('id_mhs');
            $table->string('judul');
            $table->integer('poin');
            $table->string('status');
            $table->text('catatan');
            $table->uuid('validated_by');
            $table->text('validated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_aktifitaslog');
    }
};
