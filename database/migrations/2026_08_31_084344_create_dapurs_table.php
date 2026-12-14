<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dapurs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('sppg_id')->nullable();
            $table->string('name');
            $table->string('location')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dapurs');
    }
};