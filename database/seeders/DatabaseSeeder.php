<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Data user
            $admin = User::updateOrCreate(
                ['username' => 'admin'],
                [
                    'nama_lengkap' => 'Rizky Pratama (Manager)',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'status' => 'aktif',
                ]
            );

            $admin2 = User::updateOrCreate(
                ['username' => 'owner'],
                [
                    'nama_lengkap' => 'Nadia Putri (Owner Titik Temu)',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'status' => 'aktif',
                ]
            );

            $kasir1 = User::updateOrCreate(
                ['username' => 'kasir1'],
                [
                    'nama_lengkap' => 'Dimas Anggara (Kasir Shift Pagi)',
                    'password' => Hash::make('password123'),
                    'role' => 'kasir',
                    'status' => 'aktif',
                ]
            );

            $kasir2 = User::updateOrCreate(
                ['username' => 'kasir2'],
                [
                    'nama_lengkap' => 'Aulia Rahma (Kasir Shift Sore)',
                    'password' => Hash::make('password123'),
                    'role' => 'kasir',
                    'status' => 'aktif',
                ]
            );

            User::updateOrCreate(
                ['username' => 'kasir_nonaktif'],
                [
                    'nama_lengkap' => 'Budi Santoso (Cuti/Nonaktif)',
                    'password' => Hash::make('password123'),
                    'role' => 'kasir',
                    'status' => 'nonaktif',
                ]
            );

            // Data kategori menu
            $categoriesData = [
                ['nama_kategori' => 'Signature Coffee', 'slug' => 'signature-coffee', 'status' => 'aktif'],
                ['nama_kategori' => 'Espresso & Manual Brew', 'slug' => 'espresso-manual-brew', 'status' => 'aktif'],
                ['nama_kategori' => 'Non-Coffee & Matcha', 'slug' => 'non-coffee-matcha', 'status' => 'aktif'],
                ['nama_kategori' => 'Artisan Tea & Mocktail', 'slug' => 'artisan-tea-mocktail', 'status' => 'aktif'],
                ['nama_kategori' => 'Main Course & Rice Bowl', 'slug' => 'main-course-rice-bowl', 'status' => 'aktif'],
                ['nama_kategori' => 'Pastry & Light Bites', 'slug' => 'pastry-light-bites', 'status' => 'aktif'],
            ];

            $categories = [];
            foreach ($categoriesData as $cat) {
                $categories[$cat['slug']] = Category::updateOrCreate(
                    ['slug' => $cat['slug']],
                    $cat
                );
            }

            // Data produk
            $productsData = [
                // Signature Coffee
                [
                    'category_slug' => 'signature-coffee',
                    'kode_produk' => 'TTK-SIG-001',
                    'nama_produk' => 'Kopi Susu Titik Temu (Aren)',
                    'harga_pokok' => 11000,
                    'harga_jual' => 24000,
                    'stok' => 65,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'signature-coffee',
                    'kode_produk' => 'TTK-SIG-002',
                    'nama_produk' => 'Salted Caramel Cloud Latte',
                    'harga_pokok' => 13500,
                    'harga_jual' => 28000,
                    'stok' => 42,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'signature-coffee',
                    'kode_produk' => 'TTK-SIG-003',
                    'nama_produk' => 'Butterscotch Sea Salt Latte',
                    'harga_pokok' => 14000,
                    'harga_jual' => 29000,
                    'stok' => 38,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'signature-coffee',
                    'kode_produk' => 'TTK-SIG-004',
                    'nama_produk' => 'Kopi Susu Pandan Wangi (1 Liter)',
                    'harga_pokok' => 42000,
                    'harga_jual' => 85000,
                    'stok' => 6, // Stok rendah (<= 10)
                    'unit' => 'Botol',
                ],

                // Espresso & Manual Brew
                [
                    'category_slug' => 'espresso-manual-brew',
                    'kode_produk' => 'TTK-ESP-001',
                    'nama_produk' => 'Iced Americano Arabica Gayo',
                    'harga_pokok' => 9000,
                    'harga_jual' => 20000,
                    'stok' => 55,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'espresso-manual-brew',
                    'kode_produk' => 'TTK-ESP-002',
                    'nama_produk' => 'Classic Hot Cappuccino',
                    'harga_pokok' => 11500,
                    'harga_jual' => 25000,
                    'stok' => 40,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'espresso-manual-brew',
                    'kode_produk' => 'TTK-ESP-003',
                    'nama_produk' => 'V60 Single Origin Solok Radjo',
                    'harga_pokok' => 14000,
                    'harga_jual' => 30000,
                    'stok' => 8, // Stok rendah (<= 10)
                    'unit' => 'Cup',
                ],

                // Non-Coffee & Matcha
                [
                    'category_slug' => 'non-coffee-matcha',
                    'kode_produk' => 'TTK-NCF-001',
                    'nama_produk' => 'Uji Matcha Ceremonial Latte',
                    'harga_pokok' => 15000,
                    'harga_jual' => 30000,
                    'stok' => 34,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'non-coffee-matcha',
                    'kode_produk' => 'TTK-NCF-002',
                    'nama_produk' => 'Belgian Dark Chocolate Iced',
                    'harga_pokok' => 13500,
                    'harga_jual' => 27000,
                    'stok' => 45,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'non-coffee-matcha',
                    'kode_produk' => 'TTK-NCF-003',
                    'nama_produk' => 'Red Velvet Cream Cheese Latte',
                    'harga_pokok' => 13000,
                    'harga_jual' => 26000,
                    'stok' => 30,
                    'unit' => 'Cup',
                ],

                // Artisan Tea & Mocktail
                [
                    'category_slug' => 'artisan-tea-mocktail',
                    'kode_produk' => 'TTK-TEA-001',
                    'nama_produk' => 'Lychee Yakult Sparkle Tea',
                    'harga_pokok' => 10500,
                    'harga_jual' => 23000,
                    'stok' => 48,
                    'unit' => 'Cup',
                ],
                [
                    'category_slug' => 'artisan-tea-mocktail',
                    'kode_produk' => 'TTK-TEA-002',
                    'nama_produk' => 'Sunset Berry Espresso Tonic',
                    'harga_pokok' => 12500,
                    'harga_jual' => 26000,
                    'stok' => 25,
                    'unit' => 'Cup',
                ],

                // Main Course & Rice Bowl
                [
                    'category_slug' => 'main-course-rice-bowl',
                    'kode_produk' => 'TTK-MNC-001',
                    'nama_produk' => 'Beef Gyudon Sambal Matah',
                    'harga_pokok' => 22000,
                    'harga_jual' => 42000,
                    'stok' => 28,
                    'unit' => 'Porsi',
                ],
                [
                    'category_slug' => 'main-course-rice-bowl',
                    'kode_produk' => 'TTK-MNC-002',
                    'nama_produk' => 'Chicken Katsu Japanese Curry',
                    'harga_pokok' => 19000,
                    'harga_jual' => 36000,
                    'stok' => 32,
                    'unit' => 'Porsi',
                ],
                [
                    'category_slug' => 'main-course-rice-bowl',
                    'kode_produk' => 'TTK-MNC-003',
                    'nama_produk' => 'Spaghetti Creamy Carbonara Smoked Beef',
                    'harga_pokok' => 18500,
                    'harga_jual' => 35000,
                    'stok' => 5, // Stok rendah (<= 10)
                    'unit' => 'Porsi',
                ],

                // Pastry & Light Bites
                [
                    'category_slug' => 'pastry-light-bites',
                    'kode_produk' => 'TTK-PST-001',
                    'nama_produk' => 'Almond Butter Croissant',
                    'harga_pokok' => 12000,
                    'harga_jual' => 24000,
                    'stok' => 19,
                    'unit' => 'Pcs',
                ],
                [
                    'category_slug' => 'pastry-light-bites',
                    'kode_produk' => 'TTK-PST-002',
                    'nama_produk' => 'Truffle Parmesan French Fries',
                    'harga_pokok' => 11000,
                    'harga_jual' => 22000,
                    'stok' => 36,
                    'unit' => 'Porsi',
                ],
                [
                    'category_slug' => 'pastry-light-bites',
                    'kode_produk' => 'TTK-PST-003',
                    'nama_produk' => 'Mix Platter Titik Temu (Sausage, Fries, Wings)',
                    'harga_pokok' => 21000,
                    'harga_jual' => 38000,
                    'stok' => 4, // Stok rendah (<= 10)
                    'unit' => 'Porsi',
                ],
            ];

            $products = [];
            foreach ($productsData as $prod) {
                $cat = $categories[$prod['category_slug']];
                $p = Product::updateOrCreate(
                    ['kode_produk' => $prod['kode_produk']],
                    [
                        'category_id' => $cat->id,
                        'nama_produk' => $prod['nama_produk'],
                        'harga_pokok' => $prod['harga_pokok'],
                        'harga_jual' => $prod['harga_jual'],
                        'stok' => $prod['stok'],
                        'unit' => $prod['unit'],
                    ]
                );
                $products[$prod['kode_produk']] = $p;
            }

            // Data transaksi awal
            if (Order::withTrashed()->count() === 0) {
                $sampleOrders = [
                    // 6 days ago
                    [
                        'days_ago' => 6,
                        'hour' => 10,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Bapak Hendra',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-03',
                        'metode_bayar' => 'Tunai',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 100000,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-001', 'qty' => 2, 'note' => 'Less sugar'],
                            ['kode' => 'TTK-PST-001', 'qty' => 1, 'note' => 'Hangatkan'],
                        ],
                    ],
                    // 5 days ago
                    [
                        'days_ago' => 5,
                        'hour' => 14,
                        'user' => $kasir2,
                        'nama_pelanggan' => 'Kak Sinta & Teman',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-07',
                        'metode_bayar' => 'QRIS',
                        'diskon_nominal' => 5000,
                        'uang_dibayar' => 136900,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-002', 'qty' => 2, 'note' => 'Normal ice'],
                            ['kode' => 'TTK-MNC-001', 'qty' => 1, 'note' => 'Sambal pisah'],
                            ['kode' => 'TTK-MNC-002', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // 4 days ago
                    [
                        'days_ago' => 4,
                        'hour' => 16,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Reza Oktavian',
                        'tipe_pesanan' => 'Takeaway',
                        'nomor_meja' => null,
                        'metode_bayar' => 'QRIS',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 124300,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-004', 'qty' => 1, 'note' => 'Es batu terpisah'],
                            ['kode' => 'TTK-NCF-001', 'qty' => 1, 'note' => 'Oat milk'],
                        ],
                    ],
                    // 3 days ago
                    [
                        'days_ago' => 3,
                        'hour' => 19,
                        'user' => $kasir2,
                        'nama_pelanggan' => 'Komunitas Desain Padang',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'VIP-01',
                        'metode_bayar' => 'Debit/Kredit',
                        'diskon_nominal' => 10000,
                        'uang_dibayar' => 206800,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-001', 'qty' => 4, 'note' => '2 Less ice, 2 Normal'],
                            ['kode' => 'TTK-PST-003', 'qty' => 2, 'note' => 'Extra saus keju'],
                            ['kode' => 'TTK-TEA-001', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // 2 days ago
                    [
                        'days_ago' => 2,
                        'hour' => 11,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Dinda Kirana',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-02',
                        'metode_bayar' => 'Tunai',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 150000,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-003', 'qty' => 2, 'note' => null],
                            ['kode' => 'TTK-MNC-003', 'qty' => 1, 'note' => 'Keju ekstra'],
                            ['kode' => 'TTK-PST-002', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // 1 day ago (Yesterday) - Order 1
                    [
                        'days_ago' => 1,
                        'hour' => 13,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Fajar Pratama',
                        'tipe_pesanan' => 'Takeaway',
                        'nomor_meja' => null,
                        'metode_bayar' => 'QRIS',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 74800,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-001', 'qty' => 2, 'note' => 'Less ice'],
                            ['kode' => 'TTK-ESP-001', 'qty' => 1, 'note' => 'No sugar'],
                        ],
                    ],
                    // 1 day ago (Yesterday) - Order 2
                    [
                        'days_ago' => 1,
                        'hour' => 20,
                        'user' => $kasir2,
                        'nama_pelanggan' => 'Keluarga Pak Arman',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-09',
                        'metode_bayar' => 'Debit/Kredit',
                        'diskon_nominal' => 5000,
                        'uang_dibayar' => 176000,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-MNC-001', 'qty' => 2, 'note' => '1 Tidak pedas'],
                            ['kode' => 'TTK-NCF-002', 'qty' => 2, 'note' => null],
                            ['kode' => 'TTK-TEA-001', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // Today - Order 1 (Selesai)
                    [
                        'days_ago' => 0,
                        'hour' => 9,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Andi Wijaya',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-01',
                        'metode_bayar' => 'QRIS',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 79200,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-001', 'qty' => 2, 'note' => 'Double shot 1 cup'],
                            ['kode' => 'TTK-PST-001', 'qty' => 1, 'note' => 'Warm'],
                        ],
                    ],
                    // Today - Order 2 (Selesai)
                    [
                        'days_ago' => 0,
                        'hour' => 10,
                        'user' => $kasir1,
                        'nama_pelanggan' => 'Citra Lestari',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-05',
                        'metode_bayar' => 'Tunai',
                        'diskon_nominal' => 5000,
                        'uang_dibayar' => 150000,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-002', 'qty' => 1, 'note' => 'Less sweet'],
                            ['kode' => 'TTK-NCF-001', 'qty' => 1, 'note' => null],
                            ['kode' => 'TTK-MNC-001', 'qty' => 1, 'note' => null],
                            ['kode' => 'TTK-PST-002', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // Today - Order 3 (Selesai)
                    [
                        'days_ago' => 0,
                        'hour' => 11,
                        'user' => $admin,
                        'nama_pelanggan' => 'Rombongan Kantor',
                        'tipe_pesanan' => 'Takeaway',
                        'nomor_meja' => null,
                        'metode_bayar' => 'Transfer',
                        'diskon_nominal' => 10000,
                        'uang_dibayar' => 195800,
                        'status' => 'Selesai',
                        'items' => [
                            ['kode' => 'TTK-SIG-001', 'qty' => 4, 'note' => 'Takeaway cup holder'],
                            ['kode' => 'TTK-ESP-003', 'qty' => 1, 'note' => 'Hot V60'],
                            ['kode' => 'TTK-PST-003', 'qty' => 1, 'note' => null],
                            ['kode' => 'TTK-TEA-002', 'qty' => 1, 'note' => null],
                        ],
                    ],
                    // Today - Order 4 (Diproses - sedang disiapkan barista)
                    [
                        'days_ago' => 0,
                        'hour' => 11,
                        'user' => $kasir2,
                        'nama_pelanggan' => 'Meja 04 - Gilang',
                        'tipe_pesanan' => 'Dine-In',
                        'nomor_meja' => 'M-04',
                        'metode_bayar' => 'Tunai',
                        'diskon_nominal' => 0,
                        'uang_dibayar' => 100000,
                        'status' => 'Diproses',
                        'items' => [
                            ['kode' => 'TTK-MNC-002', 'qty' => 1, 'note' => 'Kuah kari pisah'],
                            ['kode' => 'TTK-NCF-003', 'qty' => 1, 'note' => 'Less ice'],
                        ],
                    ],
                ];

                $dailySeq = [];

                foreach ($sampleOrders as $ordData) {
                    $orderTime = Carbon::now()
                        ->subDays($ordData['days_ago'])
                        ->setTime($ordData['hour'], rand(5, 50), 0);

                    $dateKey = $orderTime->format('Ymd');
                    $dailySeq[$dateKey] = ($dailySeq[$dateKey] ?? 0) + 1;
                    $invoiceNumber = 'INV-POS-' . $dateKey . '-' . str_pad((string) $dailySeq[$dateKey], 4, '0', STR_PAD_LEFT);

                    $subtotal = 0;
                    $detailPayloads = [];

                    foreach ($ordData['items'] as $item) {
                        $prod = $products[$item['kode']];
                        $harga = (float) $prod->harga_jual;
                        $qty = (int) $item['qty'];
                        $lineTotal = $harga * $qty;
                        $subtotal += $lineTotal;

                        $detailPayloads[] = [
                            'product_id' => $prod->id,
                            'harga_satuan' => $harga,
                            'kuantiti' => $qty,
                            'subtotal_baris' => $lineTotal,
                            'catatan_khusus' => $item['note'],
                            'created_at' => $orderTime,
                            'updated_at' => $orderTime,
                        ];
                    }

                    $diskon = (float) $ordData['diskon_nominal'];
                    $dpp = max(0, $subtotal - $diskon);
                    $pajak = round($dpp * 0.10, 2);
                    $grandTotal = $dpp + $pajak;
                    $uangDibayar = max((float) $ordData['uang_dibayar'], $grandTotal);
                    $uangKembali = $uangDibayar - $grandTotal;

                    $order = Order::create([
                        'invoice_number' => $invoiceNumber,
                        'user_id' => $ordData['user']->id,
                        'nama_pelanggan' => $ordData['nama_pelanggan'],
                        'tipe_pesanan' => $ordData['tipe_pesanan'],
                        'nomor_meja' => $ordData['nomor_meja'],
                        'total_subtotal' => $subtotal,
                        'pajak_nominal' => $pajak,
                        'diskon_nominal' => $diskon,
                        'grand_total' => $grandTotal,
                        'metode_bayar' => $ordData['metode_bayar'],
                        'uang_dibayar' => $uangDibayar,
                        'uang_kembali' => $uangKembali,
                        'status' => $ordData['status'],
                        'created_at' => $orderTime,
                        'updated_at' => $orderTime,
                    ]);

                    foreach ($detailPayloads as $dp) {
                        $dp['order_id'] = $order->id;
                        OrderDetail::create($dp);
                    }
                }
            }
        });
    }
}
