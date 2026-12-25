<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\StorefrontApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request, StorefrontApi $api): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'note' => ['nullable', 'string', 'max:2000'],
            'payment' => ['required', 'in:cod,card,transfer'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.slug' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $orderItems = [];
        $total = 0;

        foreach ($data['items'] as $cartItem) {
            $product = $api->product($cartItem['slug']);
            if (!$product) {
                return response()->json(['message' => 'Một sản phẩm trong giỏ không còn tồn tại.'], 422);
            }

            $price = (float) $product['price'];
            $subtotal = $price * (int) $cartItem['quantity'];
            $total += $subtotal;
            $orderItems[] = [
                'product_slug' => $product['slug'],
                'name' => $product['name'],
                'unit' => $product['unit'],
                'price' => $price,
                'quantity' => (int) $cartItem['quantity'],
                'subtotal' => $subtotal,
            ];
        }

        $order = DB::transaction(function () use ($request, $data, $orderItems, $total) {
            $order = $request->user()->orders()->create([
                'number' => 'AVU-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 10)),
                'status' => 'pending',
                'payment_method' => $data['payment'],
                'customer_name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'total' => $total,
            ]);

            $order->items()->createMany($orderItems);

            return $order;
        });

        return response()->json([
            'number' => $order->number,
            'total' => $order->total,
            'redirect' => route('checkout.success'),
        ]);
    }
}
