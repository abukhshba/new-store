<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name')->comment('e.g., Red / XL');
            $table->json('attributes')->nullable()->comment('e.g., {"Color": "Red", "Size": "XL"}');
            $table->string('sku')->unique();
            $table->integer('price_adjustment')->default(0)->comment('In cents. Added to base_price');
            $table->integer('stock_quantity')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
