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
        Schema::create('tb_murid', function (Blueprint $table) {
            $table->id('id_murid');
            $table->string('murid_nis', 64)->unique(); // NIS harus unik
            $table->string('murid_nama', 128);
            $table->string('murid_telpon', 20);
            $table->unsignedBigInteger('id_kelas'); // tipe disamakan dengan kelas.id_kelas

            $table->timestamps();

            // 🔗 Relasi ke tabel kelas
            $table->foreign('id_kelas')
                  ->references('id_kelas')
                  ->on('kelas')
                  ->onDelete('cascade')   // hapus murid jika kelas dihapus
                  ->onUpdate('cascade');  // update otomatis jika id kelas berubah
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('murids');
    }
};
