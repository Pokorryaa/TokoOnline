<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(CartService $cart): View|RedirectResponse
    {
        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('warning', 'Keranjang belanja masih kosong. Pilih produk terlebih dahulu.');
        }

        $user = auth()->user();
        $subtotal = (int) $items->sum('subtotal');
        $shipping = $subtotal >= (int) config('shop.free_shipping_min')
            ? 0
            : (int) config('shop.shipping_cost');
        $total = $subtotal + $shipping;

        return view('checkout.index', compact('items', 'subtotal', 'shipping', 'total', 'user'));
    }

    public function store(Request $request, CartService $cart): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'min:3', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'string', 'in:' . implode(',', array_keys(config('shop.payment_methods')))],
        ], [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_name.min' => 'Nama penerima minimal 3 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon tidak valid (8–20 digit, boleh memakai + atau -).',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.min' => 'Alamat pengiriman minimal 10 karakter agar kurir mudah menemukannya.',
            'notes.max' => 'Catatan pesanan maksimal 500 karakter.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('warning', 'Keranjang belanja masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($data, $items) {
                $orderItems = [];
                $subtotal = 0;

                foreach ($items as $item) {
                    $product = Product::query()
                        ->whereKey($item->product->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $product || ! $product->is_active) {
                        throw new \RuntimeException('Ada produk di keranjang yang sudah tidak tersedia. Silakan perbarui keranjang.');
                    }

                    if ($item->qty > $product->stock) {
                        throw new \RuntimeException(
                            'Stok ' . $product->name . ' tidak mencukupi. Tersisa ' . $product->stock . '.'
                        );
                    }

                    $lineTotal = $item->qty * $product->price;
                    $subtotal += $lineTotal;
                    $orderItems[] = [
                        'product' => $product,
                        'qty' => $item->qty,
                        'price' => $product->price,
                        'subtotal' => $lineTotal,
                    ];
                }

                if (! $orderItems) {
                    throw new \RuntimeException('Keranjang belanja kosong.');
                }

                $shipping = $subtotal >= (int) config('shop.free_shipping_min')
                    ? 0
                    : (int) config('shop.shipping_cost');

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => generate_order_number(),
                    'status' => 'menunggu_pembayaran',
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shipping,
                    'total' => $subtotal + $shipping,
                    'payment_method' => $data['payment_method'],
                    'recipient_name' => $data['recipient_name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['product']->decrement('stock', $item['qty']);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'menunggu_pembayaran',
                    'note' => 'Pesanan dibuat. Silakan lakukan pembayaran lalu konfirmasi.',
                ]);

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()
                ->with('error', $exception->getMessage())
                ->withInput();
        } catch (\Throwable $exception) {
            report($exception);

            return back()
                ->with('error', 'Pesanan gagal dibuat. Silakan coba lagi.')
                ->withInput();
        }

        $cart->clear();

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran dan konfirmasi.');
    }
}
