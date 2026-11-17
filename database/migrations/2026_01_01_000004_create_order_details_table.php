<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->integer('kuantiti')->default(1);
            $table->decimal('subtotal_baris', 15, 2)->default(0);
            $table->string('catatan_khusus', 255)->nullable();
            $table->timestamps();

            $table->index(['order_id', 'product_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
