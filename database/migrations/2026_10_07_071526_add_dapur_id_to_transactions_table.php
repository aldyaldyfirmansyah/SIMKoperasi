<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Menambahkan kolom dapur_id (foreign key ke tabel dapurs)
            $table->foreignId('dapur_id')
                  ->nullable()
                  ->after('item_id')
                  ->constrained('dapurs')
                  ->nullOnDelete();

            // Tambahkan kolom price jika belum ada di tabel transactions
            if (!Schema::hasColumn('transactions', 'price')) {
                $table->decimal('price', 15, 2)->default(0)->after('quantity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['dapur_id']);
            $table->dropColumn('dapur_id');
        });
    }
};