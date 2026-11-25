<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Shoppingcart as Cart;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Shoppingcart extends Component
{
    public $cartitems = [];
    public $totalAmount = 0;
    public $isGuest = false;

    public function mount()
    {
        $this->isGuest = !auth()->check();
        $this->loadCartItems();
    }

    private function sessionCart(): array
    {
        $cart = session()->get('bawany_cart');
        if ($cart === null || !is_array($cart)) {
            $cart = session()->get('bawany_cart', []);
            if (!empty($cart) && is_array($cart)) {
                session()->put('bawany_cart', array_values($cart));
                session()->save();
            }
        }
        return is_array($cart) ? array_values($cart) : [];
    }

    private function saveSessionCart(array $items): void
    {
        $cleanItems = array_values($items);
        session()->put('bawany_cart', $cleanItems);
        session()->put('bawany_cart', $cleanItems);
        session()->save();
    }

    public function loadCartItems()
    {
        if (auth()->check()) {
            $this->cartitems = Cart::with('product')
                ->where('user_id', auth()->id())
                ->cart()
                ->get();

            $userId = auth()->id();
            foreach ($this->cartitems as $item) {
                $shouldRemove = false;

                $product = $item->product ?? $item->course;
                if ($product && $product->is_free) {
                    \App\Services\FreeProductService::enrollInFreeProduct($userId, $item->course_id);
                    $shouldRemove = true;
                }

                if ($shouldRemove) {
                    $item->delete();
                }
            }

            $this->cartitems = Cart::with('product')
                ->where('user_id', auth()->id())
                ->cart()
                ->get();
        } else {
            $this->cartitems = collect($this->sessionCart())->map(function ($item) {
                $product = Product::find($item['course_id'] ?? null);
                if (!$product) {
                    return null;
                }

                $cartItem = new \stdClass();
                $cartItem->id = $product->id;
                $cartItem->course_id = $product->id;
                $cartItem->lecture_id = null;
                $cartItem->price = (float) ($item['price'] ?? $product->effective_price);
                $cartItem->quantity = (int) ($item['quantity'] ?? 1);
                $cartItem->discount_amount = 0;
                $cartItem->discount_reason = null;
                $cartItem->product = (object) [
                    'name' => $product->name,
                    'image_path' => $product->image_path,
                    'is_free' => $product->is_free,
                ];
                $cartItem->course = $cartItem->product;
                return $cartItem;
            })->filter()->values();
        }

        $this->calculateTotalAmount();
    }

    public function calculateTotalAmount()
    {
        $this->totalAmount = collect($this->cartitems)->sum(function ($item) {
            $isObject = is_object($item);
            $productObj = $isObject ? ($item->product ?? $item->course ?? null) : ($item['product'] ?? $item['course'] ?? null);

            if ($productObj instanceof Product) {
                $price = (float) $productObj->effective_price;
            } else {
                $price = (float) ($isObject ? ($item->price ?? 0) : ($item['price'] ?? 0));
            }

            $quantity = (int) ($isObject ? ($item->quantity ?? 1) : ($item['quantity'] ?? 1));

            return $price * $quantity;
        });
    }

    public function incrementQuantity($itemId)
    {
        if (auth()->check()) {
            $cartItem = Cart::where(function ($query) use ($itemId) {
                $query->where('id', $itemId)->orWhere('course_id', $itemId);
            })
            ->where('user_id', auth()->id())
            ->first();

            if ($cartItem) {
                $cartItem->quantity = max(1, (int) $cartItem->quantity + 1);
                $cartItem->save();
            }
        } else {
            $cart = $this->sessionCart();

            foreach ($cart as &$item) {
                $id = $item['id'] ?? $item['course_id'] ?? 0;
                $courseId = $item['course_id'] ?? $id;
                if ((int) $id === (int) $itemId || (int) $courseId === (int) $itemId) {
                    $item['quantity'] = max(1, (int) ($item['quantity'] ?? 1) + 1);
                    break;
                }
            }
            unset($item);

            $this->saveSessionCart($cart);
        }

        $this->loadCartItems();
        $this->dispatch('cartUpdated');
        $this->dispatch('show-toast', [
            'message' => 'Product quantity updated in your cart.',
            'type' => 'info',
            'actionText' => 'View Cart',
            'actionUrl' => route('shopping-cart')
        ]);
    }

    public function decrementQuantity($itemId)
    {
        if (auth()->check()) {
            $cartItem = Cart::where(function ($query) use ($itemId) {
                $query->where('id', $itemId)->orWhere('course_id', $itemId);
            })
            ->where('user_id', auth()->id())
            ->first();

            if ($cartItem && (int) $cartItem->quantity > 1) {
                $cartItem->quantity = (int) $cartItem->quantity - 1;
                $cartItem->save();
            }
        } else {
            $cart = $this->sessionCart();

            foreach ($cart as &$item) {
                $id = $item['id'] ?? $item['course_id'] ?? 0;
                $courseId = $item['course_id'] ?? $id;
                if ((int) $id === (int) $itemId || (int) $courseId === (int) $itemId) {
                    $currentQuantity = (int) ($item['quantity'] ?? 1);
                    $item['quantity'] = max(1, $currentQuantity - 1);
                    break;
                }
            }
            unset($item);

            $this->saveSessionCart($cart);
        }

        $this->loadCartItems();
        $this->dispatch('cartUpdated');
        $this->dispatch('show-toast', [
            'message' => 'Product quantity updated in your cart.',
            'type' => 'info',
            'actionText' => 'View Cart',
            'actionUrl' => route('shopping-cart')
        ]);
    }

    public function removeFromCart($itemId)
    {
        $removedItem = collect($this->cartitems)->first(function ($item) use ($itemId) {
            $isObject = is_object($item);
            $id = $isObject ? ($item->id ?? null) : ($item['id'] ?? null);
            $productId = $isObject ? ($item->course_id ?? null) : ($item['course_id'] ?? null);
            return (int) $id === (int) $itemId || (int) $productId === (int) $itemId;
        });

        $name = 'Product';
        $price = null;
        $img = null;

        if ($removedItem) {
            $isObject = is_object($removedItem);
            $productObj = $isObject ? ($removedItem->product ?? $removedItem->course ?? null) : ($removedItem['product'] ?? $removedItem['course'] ?? null);
            $productObj = is_array($productObj) ? (object) $productObj : $productObj;
            if ($productObj && !empty($productObj->name)) {
                $name = $productObj->name;
            }
            if ($productObj && !empty($productObj->image_path)) {
                $img = asset($productObj->image_path);
            }
            $price = (float) ($isObject ? ($removedItem->price ?? 0) : ($removedItem['price'] ?? 0));
        }

        if (auth()->check()) {
            Cart::where(function ($query) use ($itemId) {
                $query->where('id', $itemId)->orWhere('course_id', $itemId);
            })->where('user_id', auth()->id())->delete();
        } else {
            $cart = $this->sessionCart();
            $cart = array_values(array_filter($cart, fn ($item) => (int) ($item['course_id'] ?? 0) !== (int) $itemId));
            $this->saveSessionCart($cart);
        }

        $this->loadCartItems();
        $this->dispatch('cartUpdated', count: collect($this->cartitems)->sum('quantity'));
        $this->dispatch('show-toast', [
            'heading' => 'Removed from Cart',
            'name' => $name,
            'subtitle' => 'Item removed from your cart',
            'price' => $price,
            'image' => $img,
            'type' => 'amber'
        ]);
    }

    public function checkout()
    {
        if ($this->cartitems->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        return redirect()->route('checkout', [
            'cartItems' => $this->cartitems->map(function ($item) {
                $productObj = is_object($item) ? ($item->product ?? $item->course ?? null) : ($item['product'] ?? $item['course'] ?? null);
                $productObj = is_array($productObj) ? (object) $productObj : $productObj;
                $name = $productObj ? ($productObj->name ?? 'Product') : 'Product';

                $payload = [
                    'product' => ['name' => $name, 'id' => is_object($item) ? $item->course_id : ($item['course_id'] ?? null)],
                    'course' => ['name' => $name, 'id' => is_object($item) ? $item->course_id : ($item['course_id'] ?? null)],
                    'course_id' => is_object($item) ? $item->course_id : ($item['course_id'] ?? null),
                    'quantity' => is_object($item) ? ($item->quantity ?? 1) : ($item['quantity'] ?? 1),
                    'price' => is_object($item) ? $item->price : ($item['price'] ?? 0),
                ];

                if (is_object($item) && !empty($item->discount_amount)) {
                    $payload['original_price'] = $item->original_price;
                    $payload['discount_amount'] = $item->discount_amount;
                    $payload['discount_reason'] = $item->discount_reason;
                }

                return $payload;
            })->toArray(),
            'total' => $this->totalAmount,
        ]);
    }

    public function clearCart()
    {
        if (auth()->check()) {
            Cart::where('user_id', auth()->id())->cart()->delete();
        } else {
            session()->forget('bawany_cart');
            session()->forget('bawany_cart');
        }

        $this->loadCartItems();
        $this->dispatch('cartUpdated', count: 0);
        $this->dispatch('show-toast', [
            'heading' => 'Cart Cleared',
            'name' => 'Shopping Cart',
            'subtitle' => 'All items removed from your cart',
            'type' => 'amber'
        ]);
    }

    public function render()
    {
        $this->loadCartItems();
        return view('livewire.shoppingcart', [
            'cartitems' => $this->cartitems,
            'totalAmount' => $this->totalAmount,
        ])->layout('layouts.app');
    }
}
