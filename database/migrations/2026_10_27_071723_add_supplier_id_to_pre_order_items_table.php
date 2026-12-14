<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('pre_order_items', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('merek');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pre_order_items', function (Blueprint $table) {
            $table->dropColumn('supplier_id');
        });
    }
};
