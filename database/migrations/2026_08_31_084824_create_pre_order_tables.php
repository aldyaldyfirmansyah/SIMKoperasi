<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Header Pre-Order
        Schema::create('pre_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dapur_id')->constrained('dapurs')->onDelete('cascade');
            $table->date('order_date');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 2. Tabel Detail Item Pre-Order
        Schema::create('pre_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pre_order_id')->constrained('pre_orders')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->string('unit')->default('kg');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('list_belanja');
        Schema::dropIfExists('pre_order_items');
        Schema::dropIfExists('pre_orders');
    }
};