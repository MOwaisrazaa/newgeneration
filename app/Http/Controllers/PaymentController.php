<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\UserProduct;
use App\Models\PaymentMethod;

class PaymentController extends Controller
{
    public function success($order)
    {
        $order = $order instanceof Order ? $order : Order::findOrFail($order);
        $userId = auth()->id() ?: $order->user_id;

        session([
            'recent_checkout_order_id' => $order->id,
            'last_order_id' => $order->id,
            'recent_order_id' => $order->id,
        ]);
        session()->save();

        // Update order status to 'paid' or 'completed'
        if ($order->status !== 'completed') {
            $order->update(['status' => 'paid']);
        }

        // Grant user access only when the order belongs to a logged-in user
        $cartItems = json_decode($order->cart_items, true);

        // Log the cart items for debugging
        \Illuminate\Support\Facades\Log::info('Cart items in order success:', ['items' => $cartItems]);

        if ($userId && is_array($cartItems)) {
            foreach ($cartItems as $item) {
                \Illuminate\Support\Facades\Log::info('Processing item:', ['item' => $item]);

                if (class_exists(\App\Models\UserProduct::class) && isset($item['course_id'])) {
                    // Check if user already has access to this product
                    $existingAccess = UserProduct::where([
                        'user_id' => $userId,
                        'course_id' => $item['course_id'],
                        'lecture_id' => null,
                        'status' => 'active'
                    ])->first();

                    if (!$existingAccess) {
                        $productAccess = UserProduct::create([
                            'user_id' => $userId,
                            'course_id' => $item['course_id'],
                            'lecture_id' => null,
                            'status' => 'active',
                            'order_id' => $order->id
                        ]);
                        \Illuminate\Support\Facades\Log::info('Created product access:', ['access' => $productAccess]);
                    } else {
                        \Illuminate\Support\Facades\Log::info('User already has product access:', ['course_id' => $item['course_id']]);
                    }
                } else {
                    \Illuminate\Support\Facades\Log::warning('Item has no course_id', ['item' => $item]);
                }
            }
        } elseif ($userId) {
            \Illuminate\Support\Facades\Log::error('Cart items is not an array', ['cart_items' => $order->cart_items]);
        }

        if ($userId) {
            \App\Models\Shoppingcart::where('user_id', $userId)->cart()->delete();
        }

        $context = $this->buildOrderStatusContext($order);

        return view('newgeneration.order-status', [
            'order' => $order,
            'message' => 'Your order has been placed successfully. A confirmation email has been sent to your inbox.',
            'paymentMethod' => PaymentMethod::where('key', $order->payment_method)->first(),
            'statusLabel' => 'Order Confirmed',
            'statusTone' => 'success',
            'actionLabel' => 'Continue Shopping',
            'actionUrl' => route('bawany.collection'),
            'orderNumber' => $context['orderNumber'],
            'orderDate' => $context['orderDate'],
            'estimatedDelivery' => $context['estimatedDelivery'],
            'billingAddress' => $context['billingAddress'],
            'orderedItems' => $context['orderedItems'],
            'recommendations' => $context['recommendations'],
            'paymentLabel' => $context['paymentLabel'],
            'subtotal' => $context['subtotal'],
            'shippingLabel' => $context['shippingLabel'],
            'totalAmount' => $context['totalAmount'],
        ]);
    }

    public function cancel($order)
    {
        $order = $order instanceof Order ? $order : Order::findOrFail($order);

        // Update order status to 'failed'
        $order->update(['status' => 'failed']);

        return redirect()->route('checkout')->with('error', 'Payment was cancelled. Please try again.');
    }

    public function pending($order)
    {
        $order = $order instanceof Order ? $order : Order::findOrFail($order);

        session([
            'recent_checkout_order_id' => $order->id,
            'last_order_id' => $order->id,
            'recent_order_id' => $order->id,
        ]);
        session()->save();

        // Get payment method details from database
        $orderMethodKey = strtolower(trim((string) $order->payment_method));
        $paymentMethod = \App\Models\PaymentMethod::where('key', $orderMethodKey)->first();

        if (!$paymentMethod) {
            $fallbackKey = match($orderMethodKey) {
                'cod' => 'cash',
                'cash' => 'cod',
                'stripe' => 'card',
                'card' => 'stripe',
                'bank' => 'banktransfer',
                'banktransfer' => 'bank',
                default => $orderMethodKey
            };
            $paymentMethod = \App\Models\PaymentMethod::where('key', $fallbackKey)->first();
        }

        // Get payment instructions from current Admin configuration for this payment method
        if ($paymentMethod && !empty(trim((string) $paymentMethod->instructions))) {
            $instructions = trim($paymentMethod->instructions);
        } else {
            $instructions = $this->getDefaultInstructions($orderMethodKey);
        }
        $context = $this->buildOrderStatusContext($order);

        return view('newgeneration.order-status', [
            'order' => $order,
            'message' => $instructions,
            'paymentMethod' => $paymentMethod,
            'statusLabel' => 'Order Received',
            'statusTone' => 'pending',
            'actionLabel' => 'Continue Shopping',
            'actionUrl' => route('bawany.collection'),
            'orderNumber' => $context['orderNumber'],
            'orderDate' => $context['orderDate'],
            'estimatedDelivery' => $context['estimatedDelivery'],
            'billingAddress' => $context['billingAddress'],
            'orderedItems' => $context['orderedItems'],
            'recommendations' => $context['recommendations'],
            'paymentLabel' => $context['paymentLabel'],
            'subtotal' => $context['subtotal'],
            'shippingLabel' => $context['shippingLabel'],
            'totalAmount' => $context['totalAmount'],
        ]);
    }

    private function buildOrderStatusContext(Order $order): array
    {
        $cartItems = json_decode($order->cart_items, true);
        $orderedItems = [];
        $excludeIds = [];
        $subtotal = (float) ($order->total ?? 0);
        $totalAmount = (float) ($order->final_total ?? $order->total ?? 0);

        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                $product = isset($item['course_id']) ? Product::find($item['course_id']) : null;
                $name = $product ? $product->name : ($item['name'] ?? 'Item');
                $slug = $product ? $product->slug : '#';
                $imagePath = $product ? $product->image_path : ($item['image_path'] ?? null);
                $quantity = (int) ($item['quantity'] ?? 1);
                $price = (float) ($item['price'] ?? ($product ? $product->weekly_price : 0));

                $orderedItems[] = [
                    'name' => $name,
                    'slug' => $slug,
                    'image' => (!empty($imagePath) && file_exists(public_path(ltrim($imagePath, '/')))) ? asset(ltrim($imagePath, '/')) : asset('bawanytraders/assets/baby_lotion.png'),
                    'quantity' => $quantity,
                    'unit_price' => $price,
                    'line_total' => $price * $quantity,
                ];
                if ($product) {
                    $excludeIds[] = $product->id;
                }
            }
        }

        if (empty($orderedItems)) {
            $fallbackProducts = Product::query()->orderBy('id')->take(3)->get();
            foreach ($fallbackProducts as $product) {
                $orderedItems[] = [
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'image' => $product->image_path ? asset($product->image_path) : asset('bawanytraders/assets/baby_lotion.png'),
                    'quantity' => 1,
                    'unit_price' => (float) ($product->weekly_price ?? 0),
                    'line_total' => (float) ($product->weekly_price ?? 0),
                ];
                $excludeIds[] = $product->id;
            }
        }

        $recommendations = Product::query()
            ->when(!empty($excludeIds), function ($query) use ($excludeIds) {
                $query->whereNotIn('id', $excludeIds);
            })
            ->orderBy('id')
            ->take(4)
            ->get();

        $billingAddressData = json_decode($order->billing_address ?? '{}', true);
        if (!is_array($billingAddressData)) {
            $billingAddressData = [];
        }

        $fullName = trim(($billingAddressData['first_name'] ?? '') . ' ' . ($billingAddressData['last_name'] ?? ''));
        $addressLines = array_filter([
            $billingAddressData['address'] ?? null,
            trim(($billingAddressData['city'] ?? '') . (!empty($billingAddressData['state']) ? ', ' . $billingAddressData['state'] : '')),
            trim(($billingAddressData['country'] ?? '') . (!empty($billingAddressData['postal_code']) ? ' ' . $billingAddressData['postal_code'] : '')),
        ]);

        $rawEmail = $order->email
            ?? ($billingAddressData['email'] ?? null)
            ?? optional($order->user)->email
            ?? optional(auth()->user())->email
            ?? '';

        $rawPhone = $order->phone
            ?? ($billingAddressData['phone'] ?? null)
            ?? optional($order->user)->phone
            ?? optional(auth()->user())->phone
            ?? '';

        $delMethodRaw = strtolower(
            $order->shipping_method
            ?? $order->delivery_method
            ?? ($billingAddressData['delivery_method'] ?? '')
            ?? ($billingAddressData['shipping_method'] ?? '')
            ?? ($billingAddressData['delivery_option'] ?? '')
        );

        $isStorePickup = in_array($delMethodRaw, ['pickup', 'store_pickup', 'store pickup', 'self_pickup', 'click_and_collect']);

        $deliveryMethodLabel = match($delMethodRaw) {
            'pickup', 'store_pickup', 'store pickup', 'self_pickup', 'click_and_collect' => 'Store Pickup',
            'express' => 'Express Shipping',
            default => 'Home Delivery',
        };

        $storePickupAddress = \App\Services\StoreSettingsService::getFormattedAddress();
        if (empty($storePickupAddress)) {
            $storePickupAddress = store_setting('footer_address', store_setting('address_line_1', 'Shop # 12, Main Market, DHA Phase 6, Lahore, Pakistan'));
        }

        $fullAddressParts = array_filter([
            $billingAddressData['address'] ?? null,
            $billingAddressData['address2'] ?? null,
            $billingAddressData['area'] ?? null,
            trim(($billingAddressData['city'] ?? '') . (!empty($billingAddressData['state']) ? ', ' . $billingAddressData['state'] : '')),
            trim(($billingAddressData['country'] ?? '') . (!empty($billingAddressData['postal_code']) ? ' ' . $billingAddressData['postal_code'] : '')),
        ]);

        $shippingAddressStr = !empty($fullAddressParts)
            ? implode(', ', $fullAddressParts)
            : ($order->shipping_address ?? optional($order->user)->address ?? null);

        $rawAddress = $isStorePickup ? $storePickupAddress : ($shippingAddressStr ?: 'Address Not Specified');
        $rawCity = $billingAddressData['city'] ?? null;
        $rawPostalCode = $billingAddressData['postal_code'] ?? ($billingAddressData['zip'] ?? null);

        $paymentLabel = $this->formatPaymentLabel($order->payment_method);

        return [
            'orderNumber' => sprintf('BWT-%s-%05d', now()->format('Y'), $order->id),
            'orderDate' => optional($order->created_at)->format('F j, Y') ?? now()->format('F j, Y'),
            'estimatedDelivery' => now()->addDays(4)->format('M j') . ' - ' . now()->addDays(8)->format('M j, Y'),
            'isStorePickup' => $isStorePickup,
            'deliveryMethodLabel' => $deliveryMethodLabel,
            'pickupLocation' => $storePickupAddress,
            'shippingAddressStr' => $shippingAddressStr,
            'billingAddress' => [
                'name' => $fullName ?: 'New Generation Customer',
                'email' => $rawEmail ?: null,
                'phone' => $rawPhone ?: null,
                'address' => $rawAddress,
                'city' => $rawCity,
                'postalCode' => $rawPostalCode,
                'delivery_method' => $delMethodRaw,
            ],
            'orderedItems' => $orderedItems,
            'recommendations' => $recommendations,
            'paymentLabel' => $paymentLabel,
            'subtotal' => $subtotal,
            'shippingLabel' => $isStorePickup ? 'FREE (Pickup)' : 'FREE',
            'totalAmount' => $totalAmount,
        ];
    }

    private function formatPaymentLabel(?string $method): string
    {
        return match (strtolower((string) $method)) {
            'cod', 'cash' => 'Cash on Delivery',
            'easypaisa' => 'Easypaisa',
            'jazzcash' => 'JazzCash',
            'bank_transfer', 'bank' => 'Bank Transfer',
            default => $method ? ucwords(str_replace(['_', '-'], ' ', $method)) : 'Online Payment',
        };
    }

    private function getDefaultInstructions($paymentMethod)
    {
        switch (strtolower($paymentMethod ?? '')) {
            case 'cash':
            case 'cod':
                $storeAddress = \App\Services\StoreSettingsService::getFormattedAddress();
                return "You will need to pay cash at following address: {$storeAddress}";

            case 'jazzcash':
                return 'Please send your payment to our Jazz Cash account: +92 333 1234567 and send the screenshot to +92 312 9876543.';

            case 'easypaisa':
                return 'Please send your payment to our Easypaisa account: +92 345 1234567 and send the screenshot to +92 312 9876543.';

            case 'banktransfer':
                return 'Please transfer the amount to our bank account: 1234-5678-9012-3456 (HBL Pakistan) and send the payment confirmation to +92 312 9876543.';

            default:
                return 'Your order is being processed. You will receive further instructions shortly.';
        }
    }
}
