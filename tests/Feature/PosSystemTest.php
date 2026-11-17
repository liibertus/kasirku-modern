<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_pos_transaction_deducts_stock_atomically(): void
    {
        $kasir = User::factory()->create([
            'username' => 'kasir_test',
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $category = Category::create([
            'nama_kategori' => 'Signature Coffee',
            'slug' => 'signature-coffee',
            'status' => 'aktif',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'kode_produk' => 'TTK-TEST-01',
            'nama_produk' => 'Kopi Susu Aren',
            'harga_pokok' => 10000,
            'harga_jual' => 20000,
            'stok' => 10,
            'unit' => 'Cup',
        ]);

        $response = $this->actingAs($kasir)->post('/pos', [
            'nama_pelanggan' => 'Budi',
            'tipe_pesanan' => 'Dine-In',
            'nomor_meja' => 'M-01',
            'diskon_nominal' => 0,
            'metode_bayar' => 'Tunai',
            'uang_dibayar' => 50000,
            'items' => [
                [
                    'product_id' => $product->id,
                    'kuantiti' => 2,
                    'catatan_khusus' => 'Less ice',
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertEquals(8, $product->fresh()->stok);
        $this->assertEquals(1, Order::count());
    }
}
