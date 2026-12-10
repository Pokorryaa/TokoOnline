<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@toko.test'],
            [
                'name' => 'Administrator',
                'password' => 'admin123',
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Kantor TokoKita, Jl. Sudirman No. 1, Jakarta',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'budi@mail.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'pelanggan123',
                'role' => 'customer',
                'phone' => '081298765432',
                'address' => 'Jl. Melati No. 12, Bandung',
            ]
        );

        $categories = [
            ['name' => 'Kopi & Minuman', 'slug' => 'kopi-minuman'],
            ['name' => 'Fashion', 'slug' => 'fashion'],
            ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $categoryIds = Category::query()->pluck('id', 'slug');

        $products = [
            [
                'category_id' => $categoryIds['kopi-minuman'],
                'name' => 'Kopi Arabika Gayo 250g',
                'slug' => 'kopi-arabika-gayo-250g',
                'description' => 'Biji kopi arabika single origin dari dataran tinggi Gayo, Aceh. Profil rasa bersih dengan sentuhan cokelat dan buah-buahan, cocok untuk pour over maupun espresso.',
                'price' => 85000,
                'stock' => 23,
                'image' => 'kopi-gayo.svg',
            ],
            [
                'category_id' => $categoryIds['kopi-minuman'],
                'name' => 'Kopi Robusta Lampung 250g',
                'slug' => 'kopi-robusta-lampung-250g',
                'description' => 'Robusta pilihan dari Lampung dengan body tebal dan aroma kuat. Nikmat diseduh dengan gula aren atau dijadikan kopi susu rumahan.',
                'price' => 65000,
                'stock' => 30,
                'image' => 'kopi-robusta.svg',
            ],
            [
                'category_id' => $categoryIds['fashion'],
                'name' => 'Kaos Katun Premium',
                'slug' => 'kaos-katun-premium',
                'description' => 'Kaos berbahan 100% katun combed 30s yang adem dan nyaman dipakai harian. Potongan unisex dengan jahitan rapi dan warna yang tidak mudah pudar.',
                'price' => 120000,
                'stock' => 40,
                'image' => 'kaos.svg',
            ],
            [
                'category_id' => $categoryIds['fashion'],
                'name' => 'Tote Bag Kanvas',
                'slug' => 'tote-bag-kanvas',
                'description' => 'Tote bag kanvas tebal dengan ruang lega untuk laptop 14 inci, buku, dan perlengkapan harian. Dilengkapi kantong dalam dan tali yang kuat.',
                'price' => 75000,
                'stock' => 19,
                'image' => 'totebag.svg',
            ],
            [
                'category_id' => $categoryIds['elektronik'],
                'name' => 'Headphone Wireless',
                'slug' => 'headphone-wireless',
                'description' => 'Headphone nirkabel dengan driver 40mm, baterai tahan hingga 30 jam, dan mikrofon bawaan untuk panggilan. Nyaman digunakan sepanjang hari.',
                'price' => 350000,
                'stock' => 11,
                'image' => 'headphone.svg',
            ],
            [
                'category_id' => $categoryIds['aksesoris'],
                'name' => 'Tumbler Stainless 500ml',
                'slug' => 'tumbler-stainless-500ml',
                'description' => 'Tumbler stainless steel 500ml dengan teknologi double wall. Menjaga minuman dingin hingga 12 jam dan panas hingga 6 jam.',
                'price' => 95000,
                'stock' => 35,
                'image' => 'tumbler.svg',
            ],
            [
                'category_id' => $categoryIds['aksesoris'],
                'name' => 'Notebook A5 Dotted',
                'slug' => 'notebook-a5-dotted',
                'description' => 'Notebook A5 dengan 120 lembar kertas dotted 100gsm. Cocok untuk jurnal, catatan rapat, maupun bullet journaling.',
                'price' => 45000,
                'stock' => 49,
                'image' => 'notebook.svg',
            ],
            [
                'category_id' => $categoryIds['fashion'],
                'name' => 'Sepatu Sneakers Casual',
                'slug' => 'sepatu-sneakers-casual',
                'description' => 'Sneakers casual dengan upper kanvas dan sol karet anti-slip. Desain minimalis yang mudah dipadukan dengan gaya sehari-hari.',
                'price' => 425000,
                'stock' => 10,
                'image' => 'sepatu.svg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product + ['is_active' => true]
            );
        }

        $productIds = Product::query()->pluck('id', 'slug');

        $demoOrders = [
            [
                'order_number' => 'ORD-DEMO-0001',
                'status' => 'menunggu_pembayaran',
                'payment_method' => 'transfer_bca',
                'items' => [['kopi-arabika-gayo-250g', 1]],
                'histories' => [['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.']],
            ],
            [
                'order_number' => 'ORD-DEMO-0002',
                'status' => 'menunggu_verifikasi',
                'payment_method' => 'qris',
                'items' => [['headphone-wireless', 1]],
                'payment' => ['status' => 'menunggu_verifikasi', 'amount' => 350000, 'sender_name' => 'Budi Santoso'],
                'histories' => [
                    ['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.'],
                    ['menunggu_verifikasi', 'Pembayaran dikonfirmasi oleh pelanggan. Menunggu verifikasi admin.'],
                ],
            ],
            [
                'order_number' => 'ORD-DEMO-0003',
                'status' => 'diproses',
                'payment_method' => 'transfer_bri',
                'items' => [['tumbler-stainless-500ml', 1]],
                'payment' => ['status' => 'diterima', 'amount' => 115000, 'sender_name' => 'Budi Santoso'],
                'histories' => [
                    ['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.'],
                    ['menunggu_verifikasi', 'Pembayaran dikonfirmasi oleh pelanggan. Menunggu verifikasi admin.'],
                    ['diproses', 'Pembayaran diverifikasi oleh admin. Pesanan mulai diproses.'],
                ],
            ],
            [
                'order_number' => 'ORD-DEMO-0004',
                'status' => 'dikirim',
                'payment_method' => 'transfer_bca',
                'items' => [['kaos-katun-premium', 1], ['notebook-a5-dotted', 1]],
                'payment' => ['status' => 'diterima', 'amount' => 185000, 'sender_name' => 'Budi Santoso'],
                'histories' => [
                    ['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.'],
                    ['menunggu_verifikasi', 'Pembayaran dikonfirmasi oleh pelanggan. Menunggu verifikasi admin.'],
                    ['diproses', 'Pembayaran diverifikasi oleh admin. Pesanan mulai diproses.'],
                    ['dikirim', 'Pesanan dikirim kepada pelanggan.'],
                ],
            ],
            [
                'order_number' => 'ORD-DEMO-0005',
                'status' => 'selesai',
                'payment_method' => 'qris',
                'items' => [['tote-bag-kanvas', 1]],
                'payment' => ['status' => 'diterima', 'amount' => 95000, 'sender_name' => 'Budi Santoso'],
                'histories' => [
                    ['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.'],
                    ['menunggu_verifikasi', 'Pembayaran dikonfirmasi oleh pelanggan. Menunggu verifikasi admin.'],
                    ['diproses', 'Pembayaran diverifikasi oleh admin. Pesanan mulai diproses.'],
                    ['dikirim', 'Pesanan dikirim kepada pelanggan.'],
                    ['selesai', 'Pesanan telah diterima dan selesai.'],
                ],
            ],
            [
                'order_number' => 'ORD-DEMO-0006',
                'status' => 'dibatalkan',
                'payment_method' => 'transfer_bca',
                'items' => [['sepatu-sneakers-casual', 1]],
                'payment' => ['status' => 'ditolak', 'amount' => 425000, 'sender_name' => 'Budi Santoso'],
                'histories' => [
                    ['menunggu_pembayaran', 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.'],
                    ['dibatalkan', 'Pesanan dibatalkan oleh pelanggan.'],
                ],
            ],
        ];

        foreach ($demoOrders as $demo) {
            $items = [];
            $subtotal = 0;

            foreach ($demo['items'] as [$slug, $qty]) {
                $product = Product::query()->where('slug', $slug)->firstOrFail();
                $lineTotal = $product->price * $qty;
                $subtotal += $lineTotal;
                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'qty' => $qty,
                    'subtotal' => $lineTotal,
                ];
            }

            $shipping = $subtotal >= (int) config('shop.free_shipping_min')
                ? 0
                : (int) config('shop.shipping_cost');

            $order = Order::firstOrCreate(
                ['order_number' => $demo['order_number']],
                [
                    'user_id' => $customer->id,
                    'status' => $demo['status'],
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shipping,
                    'total' => $subtotal + $shipping,
                    'payment_method' => $demo['payment_method'],
                    'recipient_name' => $customer->name,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'notes' => null,
                ]
            );

            if (! $order->wasRecentlyCreated) {
                continue;
            }

            foreach ($items as $item) {
                OrderItem::create(['order_id' => $order->id] + $item);
            }

            if (isset($demo['payment'])) {
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $demo['payment']['amount'],
                    'sender_name' => $demo['payment']['sender_name'],
                    'note' => null,
                    'proof_path' => null,
                    'status' => $demo['payment']['status'],
                    'admin_note' => $demo['payment']['status'] === 'ditolak' ? 'Pesanan dibatalkan oleh pelanggan.' : null,
                    'verified_by' => $admin->id,
                    'verified_at' => $demo['payment']['status'] === 'menunggu_verifikasi' ? null : now(),
                ]);
            }

            foreach ($demo['histories'] as [$status, $note]) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $status,
                    'note' => $note,
                ]);
            }
        }
    }
}
