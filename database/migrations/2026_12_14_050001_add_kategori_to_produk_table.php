<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('produk', 'Kategori')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->string('Kategori', 50)
                    ->nullable()
                    ->after('NamaProduk');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('produk', 'Kategori')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->dropColumn('Kategori');
            });
        }
    }
};