<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutService
{
    public function createOrder(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $totalAmount = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                // 1. جلب المنتج من قاعدة البيانات مع قفل الصف لمنع تضارب المخزون
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                // 2. التحقق من توفر الكمية المطلوبة في المخزون
                if ($product->stock_quantity < $item['quantity']) {
                    throw new Exception("الكمية غير متوفرة للمنتج: {$product->name}");
                }

                // 3. حساب السعر من قاعدة البيانات حصراً (حماية مالية)
                $itemPrice = $product->price;
                $totalAmount += $itemPrice * $item['quantity'];

                // 4. خصم الكمية المشتراة من المخزون
                $product->decrement('stock_quantity', $item['quantity']);

                // 5. تجهيز سطر الفاتورة
                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $itemPrice,
                ];
            }

            // 6. إنشاء رأس الفاتورة برقم فريد
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'],
            ]);

            // 7. حفظ تفاصيل المنتجات داخل الفاتورة
            $order->items()->createMany($orderItems);

            // 8. إرجاع الفاتورة كاملة مع المنتجات لعرضها للزبون
            return $order->load('items.product');
        });
    }
}
