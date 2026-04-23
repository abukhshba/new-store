<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['product_variation_id']);
            $table->dropColumn('product_variation_id');
            
            $table->foreignId('product_id')->after('cart_id')->constrained()->cascadeOnDelete();
            $table->json('options')->after('product_id')->nullable();
        });

        // Also update order_items to maintain history
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_variation_id']);
            $table->dropColumn('product_variation_id');
            $table->json('options')->after('product_id')->nullable();
        });
    }
 
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn(['product_id', 'options']);
            $table->foreignId('product_variation_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('options');
            $table->foreignId('product_variation_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }
};
