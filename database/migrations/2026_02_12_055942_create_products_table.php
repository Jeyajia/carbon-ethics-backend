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
        Schema::create('products', function (Blueprint $table) {
        $table->id(); // [cite: 58]
        $table->string('name'); // [cite: 61]
        $table->text('description')->nullable(); // [cite: 62]
        $table->decimal('price', 15, 2); // [cite: 63, 117]
        $table->enum('status', ['active', 'inactive'])->default('active'); // [cite: 64, 119]
        $table->timestamps(); // [cite: 65]
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
