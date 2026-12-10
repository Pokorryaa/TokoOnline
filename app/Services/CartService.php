<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    public const SESSION_KEY = 'cart';

    /**
     * @return Collection<int, object{product: Product, qty: int, subtotal: int}>
     */
    public function items(): Collection
    {
        $cart = session()->get(self::SESSION_KEY, []);

        if (empty($cart)) {
            return collect();
        }

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = collect();
        $valid = [];

        foreach ($cart as $productId => $qty) {
            $product = $products->get((int) $productId);

            if (! $product) {
                continue;
            }

            $qty = max(0, min((int) $qty, $product->stock));

            if ($qty < 1) {
                continue;
            }

            $valid[$product->id] = $qty;
            $items->push((object) [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $qty * $product->price,
            ]);
        }

        session()->put(self::SESSION_KEY, $valid);

        return $items;
    }

    public function count(): int
    {
        return (int) array_sum(session()->get(self::SESSION_KEY, []));
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('subtotal');
    }

    public function shipping(): int
    {
        $subtotal = $this->subtotal();

        if ($subtotal <= 0) {
            return 0;
        }

        return $subtotal >= (int) config('shop.free_shipping_min')
            ? 0
            : (int) config('shop.shipping_cost');
    }

    public function total(): int
    {
        return $this->subtotal() + $this->shipping();
    }

    public function freeShippingGap(): int
    {
        return max(0, (int) config('shop.free_shipping_min') - $this->subtotal());
    }

    public function add(Product $product, int $qty = 1): int
    {
        if ($product->stock < 1) {
            throw new \RuntimeException('Maaf, stok produk tersebut sedang habis.');
        }

        $cart = session()->get(self::SESSION_KEY, []);
        $qty = max(1, $qty);
        $newQty = ($cart[$product->id] ?? 0) + $qty;
        $newQty = min($newQty, $product->stock);

        $cart[$product->id] = $newQty;
        session()->put(self::SESSION_KEY, $cart);

        return $newQty;
    }

    public function update(Product $product, int $qty): void
    {
        $cart = session()->get(self::SESSION_KEY, []);

        if ($qty < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, $product->stock);
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = session()->get(self::SESSION_KEY, []);
        unset($cart[$productId]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
