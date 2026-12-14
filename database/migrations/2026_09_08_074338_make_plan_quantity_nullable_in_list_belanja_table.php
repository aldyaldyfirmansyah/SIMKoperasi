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
        Schema::table('list_belanja', function (Blueprint $table) {
            // Mengubah kolom plan_quantity menjadi nullable (opsional)
            // Sesuaikan tipe datanya dengan yang ada di database kamu (misal: decimal, integer, atau double)
            $table->decimal('plan_quantity', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('list_belanja', function (Blueprint $table) {
            // Mengembalikan ke posisi semula (tidak boleh null)
            $table->decimal('plan_quantity', 10, 2)->nullable(false)->change();
        });
    }
};