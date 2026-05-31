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
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Nama yang diinput manual oleh tamu di form bawah
            $table->enum('kehadiran', ['hadir', 'tidak_hadir', 'ragu_ragu']); // Pilihan status kehadiran
            $table->text('ucapan')->nullable(); // Doa restu / ucapan dari tamu
            $table->timestamps(); // Menggenerasikan kolom created_at dan updated_at secara otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};