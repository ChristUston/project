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
        Schema::create('perjalanan', function (Blueprint $table) {
            $table->bigIncrements('id'); // Primary Key Auto Increment
            $table->unsignedBigInteger('driver_id'); // Foreign Key ke tabel drivers
            $table->date('tanggal_perjalanan'); // Tanggal perjalanan
            $table->dateTime('waktu_mulai'); // Waktu keberangkatan
            $table->dateTime('waktu_selesai_estimasi'); // Waktu selesai yang direncanakan
            $table->dateTime('waktu_selesai_aktual')->nullable(); // Bisa null kalau belum selesai
            $table->boolean('leadtime_tercapai')->default(false); // TRUE jika waktu lebih cepat
            $table->integer('poin_didapat')->default(0); // Poin perjalanan
            $table->text('keterangan')->nullable(); // Keterangan tambahan
            $table->timestamps();

            // Relasi ke tabel drivers
            $table->foreign('driver_id')
                  ->references('id')
                  ->on('drivers')
                  ->onDelete('cascade'); // Jika driver dihapus, perjalanan juga ikut terhapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perjalanan');
    }
};
