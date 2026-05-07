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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Ini membuat nomor ID unik otomatis
            $table->string('name'); // Kolom untuk Nama
            $table->string('nik', 16)->unique()->nullable();
            $table->string('email')->unique()->nullable(); // Kolom Email (tidak boleh ada yang sama)
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // Kolom Password
            

            // Kolom role untuk membedakan 5 jenis user
            $table->enum('role', ['admin', 'pendonor', 'pelayanan', 'screening', 'stok_darah'])->default('pendonor');
            
            // Kolom tambahan untuk data pendonor
            $table->string('no_hp')->nullable(); 
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O'])->nullable();
            $table->text('alamat')->nullable();
            // --------------------------------------

            $table->rememberToken();
            $table->timestamps(); // Otomatis mencatat kapan akun dibuat dan diupdate
        });
    }
};
