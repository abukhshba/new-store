<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_number')->unique();
            $table->foreignId('status_id')->default(1);
            $table->integer('total_amount')->comment('In cents');
            $table->integer('discount_amount')->default(0);
            $table->integer('shipping_amount')->default(0);
            $table->integer('tax_amount')->default(0);
            $table->foreignId('shipping_method_id')->nullable()->constrained()->nullOnDelete();
            $table->json('billing_address')->comment('Snapshot');
            $table->json('shipping_address')->comment('Snapshot');
            $table->text('notes')->nullable();
            $table->timestamp('placed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
