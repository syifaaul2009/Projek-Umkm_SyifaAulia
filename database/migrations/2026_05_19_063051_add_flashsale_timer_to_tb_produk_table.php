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
        Schema::table('tb_produk', function (Blueprint $table) {

            // waktu flash sale mulai
            $table->timestamp('flashsale_mulai')
                  ->nullable()
                  ->after('diskon');

            // waktu flash sale selesai
            $table->timestamp('flashsale_selesai')
                  ->nullable()
                  ->after('flashsale_mulai');

            // status flash sale
            $table->boolean('is_flashsale')
                  ->default(false)
                  ->after('flashsale_selesai');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_produk', function (Blueprint $table) {

            $table->dropColumn([
                'flashsale_mulai',
                'flashsale_selesai',
                'is_flashsale'
            ]);

        });
    }
};