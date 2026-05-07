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
        Schema::create('antreans', function (Blueprint $table) {
            $table->id();
            
            // Menyambungkan antrean ini dengan siapa yang daftar (Pendonor)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            $table->date('tanggal_donor');
            $table->string('lokasi')->default('Gedung PMI Probolinggo'); 
            
            // Status perjalanannya: dari ruang tunggu -> ruang dokter -> selesai
            $table->enum('status', ['menunggu', 'layak', 'tunda', 'selesai'])->default('menunggu');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antreans');
    }
};
