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
        Schema::create('tb_aktifitas', function (Blueprint $table) {
            $table->uuid('id_aktifitas')->primary();
            $table->uuid('id_mhs');
            $table->uuid('id_sub');
            $table->uuid('id_thakad');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->integer('poin')->default(0);
            $table->enum('status', ['draft','pending','approved','rejected'])
            ->default('draft');
            $table->timestamp('tanggal');
            $table->timestamps();
            $table->foreign('id_mhs')
                ->references('id_mhs')->on('tb_mhs')
                ->onDelete('cascade');
            $table->foreign('id_sub')
                ->references('id_sub')->on('sub_kategori')
                ->onDelete('cascade');
            $table->foreign('id_thakad')
                ->references('id_thakad')->on('tb_thakad')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_aktifitas');
    }
};
