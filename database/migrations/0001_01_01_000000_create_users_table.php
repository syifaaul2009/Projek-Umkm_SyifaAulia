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
        Schema::create('tb_users', function (Blueprint $table) {
            // id : int(11) sesuai dokumen
            $table->id(); 
            
            // nama : varchar(255)
            $table->string('nama', 255);
            
            // email : varchar(255)
            $table->string('email', 255)->unique();
            
            // username : varchar(255)
            $table->string('username', 255)->unique();
            
            // password : varchar(255)
            $table->string('password', 255);
            
            // hp : varchar(255)
            $table->string('hp', 255);
            
            // alamat : varchar(255)
            $table->string('alamat', 255);
            
            // role : enum('admin', 'pelanggan')
            $table->enum('role', ['admin', 'pelanggan']);
            
            // Tambahan default Laravel untuk tracking waktu buat & update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_users');
    }
};