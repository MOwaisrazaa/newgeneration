<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Stripe\Stripe;
use Stripe\Exception\ApiErrorException;
use App\Models\Coupon;
use App\Models\UserProduct;
use App\Models\PaymentMethod;
use App\Models\Product;

class Checkout extends Component
{
    public $cartItems = [];
    public $total;
    public $paymentMethod = null; // Start with no default payment method
    public $confirmPayment = false; // Confirmation property
    
    // Unified and extra address fields
    public $fullName = '';
    public $firstName;
    public $lastName;
    public $email;
    public $phone;
    public $address;
    public $address2 = '';
    public $city = '';
    public $area = '';
    public $state = '';
    public $country = 'PK';
    public $postalCode;
    public $orderNotes = '';
    
    // Delivery Method selection
    public $deliveryMethod = 'express';
    public $shippingCost = 250;
    public $useBilling = true;

    // Card details (client-bound only)
    public $cardName = '';
    public $cardNumber;
    public $expiryDate;
    public $cvv;
    
    public $isProcessing = false;
    public $discount = 0;
    public $couponCode = '';
    public $couponError = '';
    public $couponSuccess = '';
    public $appliedCoupon = null;
    public $paymentMethods = []; // Store all available payment methods

    protected $listeners = [
        'paymentMethodUpdated' => 'updatePaymentMethod',
        'address-selected' => 'handleAddressSelected'
    ];

    public function mount()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $this->firstName = $user->first_name ?? '';
            $this->lastName = $user->last_name ?? '';
            $this->email = $user->email ?? '';
            $this->phone = $user->phone ?? '';
            
            if (empty($this->firstName) && empty($this->lastName) && !empty($user->name)) {
                $parts = explode(' ', trim($user->name), 2);
                $this->firstName = $parts[0] ?? '';
                $this->lastName = $parts[1] ?? '';
            }
            $this->fullName = trim($this->firstName . ' ' . $this->lastName);
            $this->country = $user->country ?? 'PK';
            $this->city = $user->city ?? '';
            $this->state = $user->state ?? '';
            $this->address = $user->address ?? '';
            $this->postalCode = $user->postal_code ?? '';
        } else {
            $this->country = 'PK';
        }

        // Get cart items and total from request or database shopping cart
        $cartSource = [];
        if (auth()->check()) {
            $dbCart = \App\Models\Shoppingcart::where('user_id', auth()->id())->cart()->get();
            foreach ($dbCart as $dbItem) {
                $cartSource[] = [
                    'course_id' => $dbItem->course_id,
                    'price' => (float)$dbItem->price,
                    'quantity' => (int)$dbItem->quantity,
                ];
            }
        }
        
        if (empty($cartSource)) {
            $cartSource = request('cartItems', session('bawany_cart') ?? session('bawany_cart', []));
        }

        $this->cartItems = collect($cartSource)->map(function ($item) {
            if (isset($item['product']) && $item['product'] !== null) {
                return [
                    'name' => $item['product']['name'] ?? 'Unknown Product',
                    'type' => 'Product',
                    'price' => (float)($item['price']),
                    'quantity' => $item['quantity'] ?? 1,
                    'course_id' => $item['product']['id'] ?? ($item['course_id'] ?? null),
                    'image_path' => $item['product']['image_path'] ?? null,
                ];
            } elseif (isset($item['course']) && $item['course'] !== null) {
                return [
                    'name' => $item['course']['name'] ?? 'Unknown Product',
                    'type' => 'Product',
                    'price' => (float)($item['price']),
                    'quantity' => $item['quantity'] ?? 1,
                    'course_id' => $item['course']['id'] ?? ($item['course_id'] ?? null),
                    'image_path' => $item['course']['image_path'] ?? null,
                ];
            } elseif (isset($item['course_id'])) {
                $product = Product::find($item['course_id']);
                if ($product) {
                    return [
                        'name' => $product->name,
                        'type' => 'Product',
                        'price' => (float) ($item['price'] ?? $product->weekly_price),
                        'quantity' => $item['quantity'] ?? 1,
                        'course_id' => $product->id,
                        'image_path' => $product->image_path,
                    ];
                }
            }
            return null;
        })->filter()->values();

        // Calculate subtotal
        $subtotal = 0;
        foreach ($this->cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $this->total = (float) request('total', $subtotal);

        // If no items or total is 0, redirect back to cart
        if ($this->cartItems->isEmpty() || $this->total <= 0) {
            session()->flash('error', 'Your cart is empty or invalid.');
            return redirect()->route('shopping-cart');
        }

        // Load only active payment methods from the database
        $this->wasCityKarachi = $this->isKarachi();
        $this->loadPaymentMethods(true);

        // Initialize shipping cost
        $this->recalculateShippingCost();
    }

    public function isKarachi(): bool
    {
        $cleanCity = strtolower(trim((string) $this->city));
        return $cleanCity === '' || $cleanCity === 'karachi';
    }

    public function recalculateShippingCost()
    {
        if (!$this->isKarachi()) {
            if ($this->deliveryMethod === 'pickup') {
                $this->deliveryMethod = 'express';
            }
            $this->shippingCost = 300;
        } else {
            if ($this->deliveryMethod === 'express') {
                $this->shippingCost = 250;
            } else {
                $this->shippingCost = 0;
            }
        }
    }

    public function updatedCity($value)
    {
        $wasKarachi = $this->wasCityKarachi ?? false;
        $isNowKarachi = $this->isKarachi();

        $this->recalculateShippingCost();

        if (!$wasKarachi && $isNowKarachi) {
            // City changed INTO Karachi -> default to Cash Payment
            $this->loadPaymentMethods(true);
        } elseif ($wasKarachi && !$isNowKarachi) {
            // City changed OUT OF Karachi -> default to first available method
            $this->loadPaymentMethods(true);
        } else {
            // City unchanged region -> preserve user selection if valid
            $this->loadPaymentMethods(false);
        }

        $this->wasCityKarachi = $isNowKarachi;
    }

    public function updatedDeliveryMethod($value)
    {
        $this->recalculateShippingCost();
    }

    public function createOrder()
    {
        $this->isProcessing = true;

        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            $this->isProcessing = false;
            return;
        }

        // Split Full Name into First and Last names dynamically
        $parts = explode(' ', trim($this->fullName), 2);
        $this->firstName = !empty($parts[0]) ? $parts[0] : 'Customer';
        $this->lastName = !empty($parts[1]) ? $parts[1] : $this->firstName;
        
        // Auto-assign state
        $this->state = $this->city;

        // Validate that no free items are in the cart
        foreach ($this->cartItems as $item) {
            if (isset($item['course_id'])) {
                $product = \App\Models\Product::find($item['course_id']);
                if ($product && $product->is_free) {
                    $this->isProcessing = false;
                    session()->flash('error', 'Free products cannot be purchased. Please remove "' . $product->name . '" from your cart and use the free enrollment option instead.');
                    return redirect()->route('shopping-cart');
                }
            }
        }

        // Calculate final total after discount and shipping
        $finalTotal = max(0, $this->total - $this->discount + $this->shippingCost);

        // If total is 0 after discount/shipping, set payment method to free
        if ($finalTotal <= 0) {
            $this->paymentMethod = 'free';
        }

        $this->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'country' => 'required',
            'city' => 'required',
            'area' => 'nullable|string|max:255',
            'postalCode' => 'nullable|string|max:20',
            'paymentMethod' => 'required',
        ]);

        // Server-side protection: Cash Payment is available only for Karachi
        $isCashPayment = in_array($this->paymentMethod, ['cash', 'cod'], true);
        $isKarachiCity = strtolower(trim((string) $this->city)) === 'karachi';
        if ($isCashPayment && !$isKarachiCity) {
            $this->isProcessing = false;
            session()->flash('error', 'Cash Payment is currently available only for Karachi.');
            return;
        }

        $order = Order::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'cart_items' => $this->cartItems->toJson(),
            'total' => $this->total,
            'discount' => $this->discount,
            'final_total' => $finalTotal,
            'status' => ($finalTotal <= 0 || $this->paymentMethod === 'free') ? 'completed' : 'pending',
            'payment_method' => $this->paymentMethod,
            'billing_address' => json_encode([
                'first_name' => $this->firstName,
                'last_name' => $this->lastName,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'address2' => $this->address2,
                'country' => $this->country,
                'state' => $this->state,
                'city' => $this->city,
                'area' => $this->area,
                'postal_code' => $this->postalCode,
                'notes' => $this->orderNotes,
                'delivery_method' => $this->deliveryMethod,
                'shipping_cost' => $this->shippingCost,
            ]),
            'coupon_code' => $this->appliedCoupon ? $this->appliedCoupon->code : null,
        ]);

        session([
            'recent_checkout_order_id' => $order->id,
            'last_order_id' => $order->id,
            'recent_order_id' => $order->id,
        ]);
        session()->save();

        if ($this->appliedCoupon) {
            $this->appliedCoupon->incrementUses();
        }

        // Clear the cart after successful order
        if (auth()->check()) {
            \App\Models\Shoppingcart::where('user_id', auth()->id())->cart()->delete();
        } else {
            session()->forget('bawany_cart');
            session()->save();
        }

        // For free orders (zero amount after coupon), redirect to success page directly
        if ($finalTotal <= 0 || $this->paymentMethod === 'free') {
            $this->isProcessing = false;

            // Grant user access to the purchased products
            $userId = auth()->id();
            if ($userId) {
                foreach ($this->cartItems as $item) {
                    if (isset($item['course_id'])) {
                        // Check if user already has access to this product
                        $existingAccess = \App\Models\UserProduct::where([
                            'user_id' => $userId,
                            'course_id' => $item['course_id'],
                            'lecture_id' => null,
                            'status' => 'active'
                        ])->first();

                        if (!$existingAccess) {
                            \App\Models\UserProduct::create([
                                'user_id' => $userId,
                                'course_id' => $item['course_id'],
                                'lecture_id' => null,
                                'status' => 'active',
                                'order_id' => $order->id
                            ]);
                        }
                    }
                }
            }

            return redirect()->route('payment.success', ['order' => $order->id])
                ->with('success', 'Your order has been completed successfully!');
        }

        $this->isProcessing = false;
        return $this->initiatePayment($order);
    }

    public function initiatePayment($order)
    {
        try {
            // Get the selected payment method details
            $selectedMethod = PaymentMethod::active()->where('key', $this->paymentMethod)->first();
            if (!$selectedMethod) {
                $fallbackKey = match($this->paymentMethod) {
                    'cod' => 'cash',
                    'cash' => 'cod',
                    'stripe' => 'card',
                    'card' => 'stripe',
                    'bank' => 'banktransfer',
                    'banktransfer' => 'bank',
                    default => $this->paymentMethod
                };
                $selectedMethod = PaymentMethod::active()->where('key', $fallbackKey)->first();
            }

            if ($this->paymentMethod === 'card') {
                // Initialize Stripe
                Stripe::setApiKey(env('STRIPE_SECRET'));

                // Calculate the final total after discount and shipping
                $finalTotal = max(0, $this->total - $this->discount + $this->shippingCost);

                // Create a Stripe session
                $session = \Stripe\Checkout\Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => 'Order Total',
                            ],
                            'unit_amount' => $finalTotal * 100, // Convert to cents
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => route('payment.success', ['order' => $order->id]),
                    'cancel_url' => route('payment.cancel', ['order' => $order->id]),
                    'customer_email' => $this->email,
                    'billing_address_collection' => 'required',
                    'shipping_address_collection' => [
                        'allowed_countries' => ['US', 'CA', 'GB', 'PK'],
                    ],
                ]);

                // Save the Stripe session ID to the order
                $order->update([
                    'payment_data' => json_encode(['session_id' => $session->id])
                ]);

                return redirect($session->url);
            } else {
                // For manual payment methods - cash, bank transfer, mobile payments
                return redirect()->route('payment.pending', ['order' => $order->id])
                    ->with('success', 'Your order has been placed. ' . $selectedMethod->instructions);
            }
        } catch (ApiErrorException $e) {
            $this->isProcessing = false;
            return redirect()->back()->with('error', 'Payment could not be processed: ' . $e->getMessage());
        } catch (\Exception $e) {
            $this->isProcessing = false;
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public $wasCityKarachi = false;

    public function loadPaymentMethods($forceDefaultReset = false)
    {
        if (PaymentMethod::count() === 0) {
            (new \Database\Seeders\PaymentMethodSeeder())->run();
        }

        $isKarachiCity = $this->isKarachi();

        $query = PaymentMethod::active();

        if (!$isKarachiCity) {
            $query->whereNotIn('key', ['cod', 'cash']);
        }

        $this->paymentMethods = $query->orderBy('sort_order')->get();

        $activeKeys = $this->paymentMethods->pluck('key')->toArray();

        // 1. If Karachi and Cash Payment is enabled and (forced or no selection), default to Cash Payment
        $cashMethod = $this->paymentMethods->first(function ($pm) {
            return in_array(strtolower($pm->key), ['cash', 'cod'], true);
        });

        if ($isKarachiCity && $cashMethod && ($forceDefaultReset || empty($this->paymentMethod))) {
            $this->paymentMethod = $cashMethod->key;
        } elseif (empty($this->paymentMethod) || !$this->isMatchingKey($this->paymentMethod, $activeKeys)) {
            $this->paymentMethod = $this->paymentMethods->first()?->key;
        }
    }

    private function isMatchingKey($selectedKey, array $activeKeys): bool
    {
        if (in_array($selectedKey, $activeKeys, true)) {
            return true;
        }
        $equivalents = [
            'cod' => 'cash',
            'cash' => 'cod',
            'card' => 'stripe',
            'stripe' => 'card',
            'bank' => 'banktransfer',
            'banktransfer' => 'bank',
        ];
        if (isset($equivalents[$selectedKey]) && in_array($equivalents[$selectedKey], $activeKeys, true)) {
            return true;
        }
        return false;
    }

    public function render()
    {
        $this->loadPaymentMethods();
        return view('livewire.checkout');
    }

    public function updatePaymentMethod($method)
    {
        $this->paymentMethod = $method;
        $this->confirmPayment = false;
    }

    public function updatedConfirmPayment($value)
    {
    }

    public function updatedPaymentMethod($value)
    {
        $this->confirmPayment = false;
    }

    public function applyCoupon()
    {
        $this->validate([
            'couponCode' => 'required|string'
        ]);

        $coupon = Coupon::where('code', strtoupper(trim($this->couponCode)))->first();

        if (!$coupon) {
            $this->couponError = 'Invalid coupon code';
            $this->couponSuccess = '';
            $this->discount = 0;
            $this->appliedCoupon = null;
            return;
        }

        // Call our unified robust validator
        $validation = $coupon->isValidForCart($this->cartItems, $this->total, auth()->id());
        if (!$validation['valid']) {
            $this->couponError = $validation['error'];
            $this->couponSuccess = '';
            $this->discount = 0;
            $this->appliedCoupon = null;
            return;
        }

        $this->discount = $coupon->calculateDiscount($this->total);
        if ($coupon->free_shipping) {
            $this->discount += $this->shippingCost;
        }

        $this->couponSuccess = 'Coupon applied successfully!';
        $this->couponError = '';
        $this->appliedCoupon = $coupon;

        // Ensure discount doesn't make total negative
        if (($this->total - $this->discount + $this->shippingCost) < 0) {
            $this->discount = $this->total + $this->shippingCost;
        }

        // Check if the total after discount is zero
        if (($this->total - $this->discount + $this->shippingCost) <= 0) {
            $user = auth()->user();

            if (empty($this->firstName)) {
                $this->firstName = $user->first_name ?? explode(' ', $user->name)[0] ?? 'User';
            }
            if (empty($this->lastName)) {
                $this->lastName = $user->last_name ?? (count(explode(' ', $user->name)) > 1 ? explode(' ', $user->name)[1] : 'Customer');
            }
            $this->fullName = trim($this->firstName . ' ' . $this->lastName);
            if (empty($this->email)) {
                $this->email = $user->email;
            }
            if (empty($this->phone)) {
                $this->phone = $user->phone ?? '';
            }
            if (empty($this->address)) {
                $this->address = $user->address ?? 'Not Provided';
            }
            if (empty($this->country)) {
                $this->country = $user->country ?? 'PK';
            }
            if (empty($this->state)) {
                $this->state = $user->state ?? 'Not Provided';
            }
            if (empty($this->city)) {
                $this->city = $user->city ?? 'Not Provided';
            }
            if (empty($this->postalCode)) {
                $this->postalCode = $user->postal_code ?? '00000';
            }

            $this->paymentMethod = 'free';
            $this->confirmPayment = true;
        }
    }

    public function removeCoupon()
    {
        $this->couponCode = '';
        $this->discount = 0;
        $this->couponError = '';
        $this->couponSuccess = '';
        $this->appliedCoupon = null;
    }

    public function handleAddressSelected($addressData)
    {
        $this->address = $addressData['address'];
        $this->city = $addressData['city'];
        $this->state = $addressData['state'];
        $this->country = $addressData['country'];
        $this->postalCode = $addressData['postalCode'];
    }
}
