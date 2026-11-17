<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('kode_produk', 40)->unique();
            $table->string('nama_produk', 150);
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->decimal('harga_pokok', 15, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->string('unit', 30)->default('Cup');
            $table->timestamps();

            $table->index(['category_id', 'stok']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
