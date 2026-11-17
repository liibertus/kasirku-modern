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
            $table->string('invoice_number', 40)->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('nama_pelanggan', 100)->nullable();
            $table->enum('tipe_pesanan', ['Dine-In', 'Takeaway'])->default('Dine-In');
            $table->string('nomor_meja', 20)->nullable();
            $table->decimal('total_subtotal', 15, 2)->default(0);
            $table->decimal('pajak_nominal', 15, 2)->default(0);
            $table->decimal('diskon_nominal', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->string('metode_bayar', 40)->default('Tunai');
            $table->decimal('uang_dibayar', 15, 2)->default(0);
            $table->decimal('uang_kembali', 15, 2)->default(0);
            $table->enum('status', ['Diproses', 'Selesai', 'Dibatalkan'])->default('Selesai');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['created_at', 'status']);
            $table->index(['metode_bayar', 'status']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
