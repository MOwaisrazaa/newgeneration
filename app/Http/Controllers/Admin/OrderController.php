<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the orders.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Order::with('user');

        // Apply Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $cleanSearch = $search;
                if (preg_match('/#GT-(\d+)/i', $search, $matches)) {
                    $cleanSearch = intval($matches[1]);
                }
                
                $q->where('id', $cleanSearch)
                  ->orWhere('billing_address->first_name', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->last_name', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->email', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->phone', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->city', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQ) use ($search) {
                      $userQ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%');
                  });
            });
        }

        // Apply Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $statusVal = strtolower($request->status);
            if ($statusVal === 'processing') {
                $query->whereIn('status', ['paid', 'processing']);
            } elseif ($statusVal === 'delivered') {
                $query->whereIn('status', ['completed', 'delivered']);
            } elseif ($statusVal === 'shipped') {
                $query->whereIn('status', ['shipped', 'out_for_delivery', 'out for delivery']);
            } elseif ($statusVal === 'cancelled') {
                $query->whereIn('status', ['rejected', 'cancelled', 'failed']);
            } else {
                $query->where('status', $statusVal);
            }
        }

        // Apply Payment Method Filter
        if ($request->filled('payment_method') && $request->payment_method !== 'all') {
            $query->where('payment_method', $request->payment_method);
        }

        // Apply Date Range Filter
        if ($request->filled('date_range')) {
            $parts = explode(' - ', $request->date_range);
            if (count($parts) === 2) {
                try {
                    $startDate = Carbon::parse($parts[0])->startOfDay();
                    $endDate = Carbon::parse($parts[1])->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {}
            }
        }

        // Apply Sorting
        $sort = $request->get('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'total_high') {
            $query->orderBy('final_total', 'desc');
        } elseif ($sort === 'total_low') {
            $query->orderBy('final_total', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Get count for each tab status dynamically
        $tabCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::whereIn('status', ['paid', 'processing'])->count(),
            'shipped' => Order::whereIn('status', ['shipped', 'out_for_delivery', 'out for delivery'])->count(),
            'delivered' => Order::whereIn('status', ['completed', 'delivered'])->count(),
            'cancelled' => Order::whereIn('status', ['rejected', 'cancelled', 'failed'])->count(),
        ];

        // Stats Row Data (6 statistics cards)
        $stats = [
            'total' => $this->getStatsData(),
            'pending' => $this->getStatsData('pending'),
            'processing' => $this->getStatsData('paid'),
            'shipped' => $this->getStatsData('shipped'),
            'delivered' => $this->getStatsData('completed'),
            'cancelled' => $this->getStatsData('rejected'),
        ];

        // Paginate
        $perPage = intval($request->get('per_page', 10));
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }
        $orders = $query->paginate($perPage)->withQueryString();

        $users = User::all();
        $products = Product::all();

        return view('admin.orders.index', compact('orders', 'tabCounts', 'stats', 'users', 'products'));
    }

    /**
     * Display the specified order.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View
     */
    public function show(Order $order)
    {
        $cartItems = is_array($order->cart_items) ? $order->cart_items : json_decode($order->cart_items ?? '[]', true);
        $items = [];

        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                if (!is_array($item)) continue;
                $productId = $item['course_id'] ?? $item['id'] ?? $item['product_id'] ?? null;
                $product = $productId ? Product::find($productId) : null;

                $name = $product ? $product->name : ($item['name'] ?? $item['title'] ?? 'Product');
                $imagePath = $product ? $product->image_path : ($item['image_path'] ?? $item['image'] ?? null);
                $quantity = max(1, (int)($item['quantity'] ?? $item['qty'] ?? 1));
                $price = (float)($item['price'] ?? ($product ? ($product->sale_price ?? $product->weekly_price) : 0));

                $items[] = [
                    'type' => 'Product',
                    'name' => $name,
                    'image' => $imagePath,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => (float)($item['total'] ?? ($price * $quantity)),
                ];
            }
        }

        $rawBilling = $order->billing_address;
        $billingAddress = is_array($rawBilling) ? $rawBilling : (json_decode($rawBilling ?? '[]', true) ?? []);

        return view('admin.orders.show', compact('order', 'items', 'billingAddress'));
    }

    /**
     * Approve an order payment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(Request $request, Order $order)
    {
        $oldStatus = $order->status;
        $order->update(['status' => 'paid']);
        $this->processStatusTransition($order, $oldStatus, 'paid');

        return redirect()->route('admin.orders')
            ->with('success', 'Order #' . $order->id . ' has been approved successfully.');
    }

    /**
     * Reject an order payment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(Request $request, Order $order)
    {
        $order->update(['status' => 'rejected']);

        if ($request->has('reason')) {
            $order->update(['rejection_reason' => $request->reason]);
        }

        return redirect()->route('admin.orders')
            ->with('success', 'Order #' . $order->id . ' has been rejected.');
    }

    /**
     * Update order status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,completed,delivered,rejected,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);
        $this->processStatusTransition($order, $oldStatus, $newStatus);

        return back()->with('success', 'Order #' . $order->id . ' status has been updated to ' . ucfirst($newStatus) . '.');
    }

    /**
     * Update shipping address for a specific order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAddress(Request $request, Order $order)
    {
        $request->validate([
            'address' => 'required|string|max:1000',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:100',
        ]);

        $billing = is_array($order->billing_address) 
            ? $order->billing_address 
            : (json_decode($order->billing_address, true) ?? []);

        $billing['address'] = trim($request->address);
        if ($request->has('city')) {
            $billing['city'] = trim($request->city ?? '');
        }
        if ($request->has('state')) {
            $billing['state'] = trim($request->state ?? '');
        }
        if ($request->has('country')) {
            $billing['country'] = trim($request->country ?? '');
        }
        if ($request->has('postal_code')) {
            $billing['postal_code'] = trim($request->postal_code ?? '');
            $billing['zip'] = trim($request->postal_code ?? '');
        }
        if ($request->filled('phone')) {
            $billing['phone'] = trim($request->phone);
        }

        $order->update([
            'billing_address' => json_encode($billing),
        ]);

        return back()->with('success', 'Shipping address updated successfully.');
    }

    /**
     * Update shipping charges for a specific order and recalculate total.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateShipping(Request $request, Order $order)
    {
        $request->validate([
            'shipping_charges' => 'required|numeric|min:0|max:999999.99',
        ], [
            'shipping_charges.required' => 'Shipping charges are required.',
            'shipping_charges.numeric' => 'Shipping charges must be a valid numeric amount.',
            'shipping_charges.min' => 'Shipping charges cannot be negative.',
            'shipping_charges.max' => 'Shipping charges cannot exceed PKR 999,999.99.',
        ]);

        // Prevent unsafe edits on financially finalized orders
        $finalizedStatuses = ['completed', 'delivered', 'cancelled', 'rejected', 'refunded'];
        if (in_array(strtolower((string)$order->status), $finalizedStatuses)) {
            return back()->with('error', 'Shipping charges cannot be modified because this order is already ' . ucfirst($order->status) . '.');
        }

        // Prevent unsafe edits if a completed account transaction already exists
        if (Schema::hasTable('account_transactions') && class_exists(\App\Models\AccountTransaction::class)) {
            $hasCompletedTx = \App\Models\AccountTransaction::where('order_id', $order->id)
                ->where('status', 'completed')
                ->exists();
            if ($hasCompletedTx) {
                return back()->with('error', 'Shipping charges cannot be modified because payment has already been financially finalized.');
            }
        }

        $newShipping = round((float)$request->shipping_charges, 2);

        DB::transaction(function () use ($order, $newShipping) {
            $billing = is_array($order->billing_address)
                ? $order->billing_address
                : (json_decode($order->billing_address ?? '{}', true) ?: []);

            $billing['shipping_cost'] = $newShipping;

            // Recalculate final total using existing components (subtotal, discount, tax)
            $subtotal = (float)($order->total ?? 0);
            $discount = (float)($order->discount ?? 0);
            $tax = (float)($order->tax ?? 0);

            $newFinalTotal = max(0, round($subtotal - $discount + $tax + $newShipping, 2));

            $updateData = [
                'billing_address' => json_encode($billing),
                'final_total' => $newFinalTotal,
            ];

            if (Schema::hasColumn('orders', 'shipping_cost')) {
                $updateData['shipping_cost'] = $newShipping;
            }

            $order->update($updateData);
        });

        return back()->with('success', 'Shipping charges updated to PKR ' . number_format($newShipping, 2) . ' successfully.');
    }

    /**
     * Display printable order slip with product images.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\View\View
     */
    public function printSlipWithImages(Order $order)
    {
        $cartItems = is_array($order->cart_items) ? $order->cart_items : json_decode($order->cart_items ?? '[]', true);
        $items = [];

        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                if (!is_array($item)) continue;
                $productId = $item['course_id'] ?? $item['id'] ?? $item['product_id'] ?? null;
                $product = $productId ? Product::find($productId) : null;

                $name = $product ? $product->name : ($item['name'] ?? $item['title'] ?? 'Product');
                $imagePath = $product ? $product->image_path : ($item['image_path'] ?? $item['image'] ?? null);
                $quantity = max(1, (int)($item['quantity'] ?? $item['qty'] ?? 1));
                $price = (float)($item['price'] ?? ($product ? ($product->sale_price ?? $product->weekly_price) : 0));

                $imageSrc = null;
                if (!empty($imagePath)) {
                    $cleanImg = ltrim(trim((string)$imagePath), '/');
                    if (str_starts_with($cleanImg, 'http://') || str_starts_with($cleanImg, 'https://')) {
                        $imageSrc = $cleanImg;
                    } elseif (file_exists(public_path($cleanImg))) {
                        $imageSrc = asset($cleanImg);
                    } elseif (file_exists(storage_path('app/public/' . $cleanImg))) {
                        $imageSrc = asset('storage/' . $cleanImg);
                    } else {
                        $imageSrc = asset($cleanImg);
                    }
                }

                $options = [];
                if (!empty($item['variation'])) $options[] = $item['variation'];
                if (!empty($item['color'])) $options[] = 'Color: ' . $item['color'];
                if (!empty($item['size'])) $options[] = 'Size: ' . $item['size'];

                $items[] = [
                    'name' => $name,
                    'image_src' => $imageSrc,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => (float)($item['total'] ?? ($price * $quantity)),
                    'options' => implode(' | ', $options),
                ];
            }
        }

        $rawBilling = $order->billing_address;
        $billing = is_array($rawBilling) ? $rawBilling : (json_decode($rawBilling ?? '[]', true) ?? []);

        // Financial totals matching original order slip exactly
        $subtotalVal = (float)($order->total ?? 0);
        $discountVal = (float)($order->discount ?? 0);
        $shippingVal = (float) ($billing['shipping_cost'] ?? $order->shipping_cost ?? max(0, (float)($order->final_total ?? $subtotalVal) - ($subtotalVal - $discountVal)));
        $finalTotalVal = (float)($order->final_total ?? ($subtotalVal - $discountVal + $shippingVal));

        // Payment method display label
        $pm = strtolower((string)($order->payment_method ?? 'cod'));
        if (in_array($pm, ['cash', 'cod'])) {
            $pmLabel = 'Cash on Delivery';
        } elseif ($pm === 'jazzcash') {
            $pmLabel = 'JazzCash';
        } elseif ($pm === 'easypaisa') {
            $pmLabel = 'Easypaisa';
        } elseif (in_array($pm, ['bank', 'banktransfer'])) {
            $pmLabel = 'Bank Transfer';
        } elseif (in_array($pm, ['card', 'stripe'])) {
            $pmLabel = 'Credit / Debit Card';
        } else {
            $pmLabel = ucfirst((string)($order->payment_method ?? 'COD'));
        }

        // Customer details
        $firstName = $billing['first_name'] ?? $billing['name'] ?? '';
        $lastName = $billing['last_name'] ?? '';
        $fullName = trim($firstName . ' ' . $lastName);
        $custName = !empty($fullName) ? $fullName : (optional($order->user)->name ?? 'Guest Customer');
        $custEmail = $billing['email'] ?? optional($order->user)->email ?? 'N/A';
        $custPhone = $billing['phone'] ?? optional($order->user)->phone ?? 'N/A';

        return view('admin.orders.print-slip-images', compact(
            'order',
            'items',
            'billing',
            'subtotalVal',
            'discountVal',
            'shippingVal',
            'finalTotalVal',
            'pmLabel',
            'custName',
            'custEmail',
            'custPhone'
        ));
    }

    private function processStatusTransition(Order $order, $oldStatus, $newStatus)
    {
        $approvedStatuses = ['paid', 'shipped', 'completed'];
        $wasApprovedBefore = in_array($oldStatus, $approvedStatuses);
        $isApprovedNow = in_array($newStatus, $approvedStatuses);

        if ($isApprovedNow && !$wasApprovedBefore) {
            if (Schema::hasTable('account_transactions') && class_exists(\App\Models\AccountTransaction::class)) {
                $exists = \App\Models\AccountTransaction::where('order_id', $order->id)->exists();
                if (!$exists) {
                    \App\Models\AccountTransaction::create([
                        'order_id' => $order->id,
                        'transaction_type' => 'payment_received',
                        'payment_method' => $order->payment_method ?? 'Cash',
                        'amount' => $order->final_total,
                        'status' => 'completed',
                        'description' => 'Payment for Order #' . $order->id,
                    ]);
                }
            }

            if (Schema::hasTable('account_balances') && class_exists(\App\Models\AccountBalance::class)) {
                $method = strtolower($order->payment_method ?? 'cash');
                $accountName = 'main';

                if (str_contains($method, 'cash')) {
                    $accountName = 'cash';
                } elseif (str_contains($method, 'easypaisa')) {
                    $accountName = 'easypaisa';
                } elseif (str_contains($method, 'bank')) {
                    $accountName = 'bank_account_1';
                }

                $balance = \App\Models\AccountBalance::firstOrCreate(
                    ['account_name' => $accountName],
                    ['balance' => 0, 'total_received' => 0, 'total_used' => 0, 'total_transferred' => 0]
                );

                $balance->increment('balance', $order->final_total);
                $balance->increment('total_received', $order->final_total);
            }
        }
    }

    private function getStatsData($status = null)
    {
        $now = Carbon::now();
        
        $queryThisWeek = Order::whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()]);
        $queryLastWeek = Order::whereBetween('created_at', [$now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek()]);
        
        $queryTotal = Order::query();
        
        if ($status) {
            $queryThisWeek->where('status', $status);
            $queryLastWeek->where('status', $status);
            $queryTotal->where('status', $status);
        }
        
        $totalCount = $queryTotal->count();
        $thisWeekCount = $queryThisWeek->count();
        $lastWeekCount = $queryLastWeek->count();
        
        if ($lastWeekCount > 0) {
            $growth = (($thisWeekCount - $lastWeekCount) / $lastWeekCount) * 100;
        } else {
            $growth = $thisWeekCount > 0 ? 100.0 : 0.0;
        }
        
        return [
            'count' => $totalCount,
            'growth' => abs(round($growth, 1)),
            'is_up' => $growth >= 0
        ];
    }

    public function export(Request $request)
    {
        $query = Order::with('user');
        
        if ($request->filled('status') && $request->status !== 'all') {
            $statusVal = $request->status;
            if ($statusVal === 'processing') {
                $query->where('status', 'paid');
            } elseif ($statusVal === 'delivered') {
                $query->where('status', 'completed');
            } elseif ($statusVal === 'cancelled') {
                $query->whereIn('status', ['rejected', 'cancelled']);
            } else {
                $query->where('status', $statusVal);
            }
        }
        if ($request->filled('payment_method') && $request->payment_method !== 'all') {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $cleanSearch = $search;
                if (preg_match('/#GT-(\d+)/i', $search, $matches)) {
                    $cleanSearch = intval($matches[1]);
                }
                
                $q->where('id', $cleanSearch)
                  ->orWhere('billing_address->first_name', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->last_name', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->email', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->phone', 'like', '%' . $search . '%')
                  ->orWhere('billing_address->city', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQ) use ($search) {
                      $userQ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%');
                  });
            });
        }
        if ($request->filled('date_range')) {
            $parts = explode(' - ', $request->date_range);
            if (count($parts) === 2) {
                try {
                    $startDate = Carbon::parse($parts[0])->startOfDay();
                    $endDate = Carbon::parse($parts[1])->endOfDay();
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                } catch (\Exception $e) {}
            }
        }
        
        $orders = $query->orderBy('created_at', 'desc')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="orders_export_' . now()->format('Ymd_His') . '.csv"',
        ];
        
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order ID', 'Customer Name', 'Customer Email', 'Date', 'Payment Method', 'Total (PKR)', 'Discount (PKR)', 'Final Total (PKR)', 'Status']);
            
            foreach ($orders as $order) {
                $billing = json_decode($order->billing_address, true) ?? [];
                $custName = (isset($billing['first_name']) && trim($billing['first_name']) !== '') ? ($billing['first_name'] . ' ' . ($billing['last_name'] ?? '')) : ($order->user ? $order->user->name : 'Guest');
                $custEmail = $order->user ? $order->user->email : ($billing['email'] ?? '');
                
                fputcsv($file, [
                    '#GT-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
                    $custName,
                    $custEmail,
                    $order->created_at ? $order->created_at->format('Y-m-d H:i') : '',
                    $order->payment_method,
                    $order->total,
                    $order->discount ?? 0,
                    $order->final_total,
                    $order->status
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|max:5000',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();
        
        $handle = fopen($filePath, 'r');
        $header = fgetcsv($handle);
        
        if (!$header || count($header) < 5) {
            return redirect()->route('admin.orders')->with('error', 'Invalid CSV header format.');
        }

        $errors = [];
        $successCount = 0;
        $rowNum = 1;
        
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            }
            
            $data = array_combine(array_slice($header, 0, count($row)), $row);
            
            $validator = Validator::make($data, [
                'customer_email' => 'required|email',
                'course_id' => 'required|exists:products,id',
                'total' => 'required|numeric|min:0',
                'discount' => 'nullable|numeric|min:0',
                'payment_method' => 'required|string',
                'status' => 'required|in:pending,paid,shipped,completed,rejected',
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'phone' => 'required|string',
                'address' => 'required|string',
                'city' => 'required|string',
            ]);
            
            if ($validator->fails()) {
                $errors[] = "Row {$rowNum}: " . implode(' ', $validator->errors()->all());
                continue;
            }
            
            $user = User::where('email', $data['customer_email'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => $data['first_name'] . ' ' . $data['last_name'],
                    'email' => $data['customer_email'],
                    'phone' => $data['phone'],
                    'password' => bcrypt('Bawany123!'),
                ]);
            }
            
            $product = Product::findOrFail($data['course_id']);
            $cartItems = collect([[
                'course_id' => $product->id,
                'price' => $data['total'],
            ]]);
            
            $finalTotal = floatval($data['total']) - floatval($data['discount'] ?? 0);
            
            $order = Order::create([
                'user_id' => $user->id,
                'cart_items' => json_encode($cartItems),
                'total' => $data['total'],
                'discount' => $data['discount'] ?? 0,
                'final_total' => $finalTotal,
                'status' => $data['status'],
                'payment_method' => $data['payment_method'],
                'billing_address' => json_encode([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['customer_email'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'country' => 'Pakistan',
                ]),
            ]);
            
            $this->processStatusTransition($order, 'pending', $data['status']);
            $successCount++;
        }
        
        fclose($handle);
        
        if (count($errors) > 0) {
            return redirect()->route('admin.orders')
                ->with('error', 'Import completed with errors. ' . $successCount . ' orders imported. Errors: ' . implode(' | ', array_slice($errors, 0, 5)));
        }
        
        return redirect()->route('admin.orders')
            ->with('success', "Successfully imported {$successCount} orders.");
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:products,id',
            'payment_method' => 'required|string',
            'status' => 'required|string',
            'total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
        ]);

        $product = Product::findOrFail($request->course_id);
        $cartItems = collect([[
            'course_id' => $product->id,
            'price' => $request->total,
        ]]);

        $finalTotal = $request->total - ($request->discount ?? 0);

        $order = Order::create([
            'user_id' => $request->user_id,
            'cart_items' => json_encode($cartItems),
            'total' => $request->total,
            'discount' => $request->discount ?? 0,
            'final_total' => $finalTotal,
            'status' => $request->status,
            'payment_method' => $request->payment_method,
            'billing_address' => json_encode([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'country' => 'Pakistan',
            ]),
        ]);

        $this->processStatusTransition($order, 'pending', $request->status);

        return redirect()->route('admin.orders')->with('success', 'Order #' . $order->id . ' has been created successfully.');
    }

    public function duplicate(Order $order)
    {
        $newOrder = $order->replicate();
        $newOrder->created_at = now();
        $newOrder->updated_at = now();
        $newOrder->save();

        return redirect()->route('admin.orders')
            ->with('success', 'Order #' . $order->id . ' duplicated successfully as Order #' . $newOrder->id . '.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders')
            ->with('success', 'Order #' . $order->id . ' has been deleted successfully.');
    }
}
