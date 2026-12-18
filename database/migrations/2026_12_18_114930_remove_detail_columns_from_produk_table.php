<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn([
                'JenisBunga',
                'Warna',
                'CocokUntuk',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('JenisBunga', 100)
                ->nullable()
                ->after('Deskripsi');

            $table->string('Warna', 100)
                ->nullable()
                ->after('JenisBunga');

            $table->string('CocokUntuk', 255)
                ->nullable()
                ->after('Warna');
        });
    }
};