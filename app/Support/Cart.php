<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const KEY = 'cart.items';

    public const FREE_SHIPPING_FROM = 10000000;
    public const SHIPPING_COST = 350000;

    public static function raw(): array
    {
        return Session::get(self::KEY, []);
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $items = self::raw();
        $items[$productId] = min(20, ($items[$productId] ?? 0) + $qty);
        Session::put(self::KEY, $items);
    }

    public static function update(int $productId, int $qty): void
    {
        $items = self::raw();

        if ($qty < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min(20, $qty);
        }

        Session::put(self::KEY, $items);
    }

    public static function remove(int $productId): void
    {
        $items = self::raw();
        unset($items[$productId]);
        Session::put(self::KEY, $items);
    }

    public static function clear(): void
    {
        Session::forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function shippingCost(): int
    {
        return (int) en_num(setting('shipping_cost', (string) self::SHIPPING_COST));
    }

    public static function freeFrom(): int
    {
        return (int) en_num(setting('free_shipping_from', (string) self::FREE_SHIPPING_FROM));
    }

    /** @return array{lines: array, subtotal: int, shipping: int, total: int} */
    public static function summary(): array
    {
        $items = self::raw();
        $products = Product::whereIn('id', array_keys($items))->get()->keyBy('id');
        $lines = [];
        $subtotal = 0;

        foreach ($items as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                continue;
            }

            $line = $product->price * $qty;
            $subtotal += $line;
            $lines[] = ['product' => $product, 'qty' => $qty, 'total' => $line];
        }

        $shipping = ($subtotal === 0 || $subtotal >= self::freeFrom()) ? 0 : self::shippingCost();

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
        ];
    }
}
