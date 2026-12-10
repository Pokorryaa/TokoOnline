<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        $items = $cart->items();
        $subtotal = (int) $items->sum('subtotal');
        $shipping = $subtotal <= 0
            ? 0
            : ($subtotal >= (int) config('shop.free_shipping_min') ? 0 : (int) config('shop.shipping_cost'));
        $total = $subtotal + $shipping;
        $freeShippingGap = max(0, (int) config('shop.free_shipping_min') - $subtotal);

        return view('cart.index', compact('items', 'subtotal', 'shipping', 'total', 'freeShippingGap'));
    }

    public function add(Request $request, CartService $cart): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('is_active', true)
            ->findOrFail($data['product_id']);

        try {
            $cart->add($product, (int) $data['qty']);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $product->name . ' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product, CartService $cart): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        if (! $product->is_active) {
            $cart->remove($product->id);

            return back()->with('warning', 'Produk tidak tersedia dan dihapus dari keranjang.');
        }

        $cart->update($product, (int) $data['qty']);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Product $product, CartService $cart): RedirectResponse
    {
        $cart->remove($product->id);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $cart->clear();

        return back()->with('success', 'Keranjang belanja dikosongkan.');
    }
}
