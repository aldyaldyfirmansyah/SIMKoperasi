<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('list_belanja')) {
            return;
        }

        Schema::create('list_belanja', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Pre-Order Header & Master Item
            $table->foreignId('pre_order_id')->constrained('pre_orders')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            
            // Kuantitas & Financial Data
            $table->decimal('plan_quantity', 10, 2);                      // Kebutuhan awal dari Pre-Order
            $table->decimal('actual_quantity', 10, 2)->default(0);        // Realisasi oleh Supplier/Tim Belanja
            $table->decimal('unit_price', 12, 2)->default(0);             // Harga satuan barang
            $table->decimal('total_price', 12, 2)->default(0);            // Total belanja (actual_quantity * unit_price)
            
            // Status Alur Belanja
            $table->enum('status', [
                'Belum Di-order', 
                'Sudah Di-order', 
                'Barang Sampai', 
                'Barang Reject'
            ])->default('Belum Di-order');
            
            $table->text('notes')->nullable();                             // Catatan tambahan / alasan reject
            
            // Audit Trail (Role Supplier & Aslap)
            $table->foreignId('ordered_by')->nullable()->constrained('users')->onDelete('set null');  // Diisi oleh Supplier
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null'); // Diisi oleh Aslap
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_belanja');
    }
};