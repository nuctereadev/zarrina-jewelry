<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $summary = Cart::summary();

        if (count($summary['lines']) === 0) {
            return redirect()->route('cart.index')->with('status', 'سبد خرید خالی است.');
        }

        return view('pages.checkout', $summary);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:60'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $summary = Cart::summary();

        if (count($summary['lines']) === 0) {
            return redirect()->route('cart.index')->with('status', 'سبد خرید خالی است.');
        }

        $order = DB::transaction(function () use ($data, $summary) {
            $order = Order::create($data + [
                'number' => 'ZR-'.now()->format('ymd').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
                'subtotal' => $summary['subtotal'],
                'shipping' => $summary['shipping'],
                'total' => $summary['total'],
                'status' => 'pending',
            ]);

            foreach ($summary['lines'] as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'qty' => $line['qty'],
                    'total' => $line['total'],
                ]);

                Product::where('id', $line['product']->id)
                    ->where('stock', '>=', $line['qty'])
                    ->decrement('stock', $line['qty']);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('order.success', $order);
    }

    public function success(Order $order)
    {
        return view('pages.order-success', ['order' => $order->load('items')]);
    }
}
