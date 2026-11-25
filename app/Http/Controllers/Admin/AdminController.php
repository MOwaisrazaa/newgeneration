<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Role;
use App\Models\Coupon;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\FooterSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'check.role:Admin,Super Admin']);
    }

    /**
     * Admin dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $searchQuery = trim($request->input('search', ''));
        $searchResults = null;
        if ($searchQuery !== '') {
            $searchResults = [
                'products' => Product::where('name', 'like', "%{$searchQuery}%")->take(5)->get(),
                'orders' => Order::where('id', 'like', "%{$searchQuery}%")
                                 ->orWhere('cart_items', 'like', "%{$searchQuery}%")
                                 ->take(5)->get(),
                'customers' => User::where('name', 'like', "%{$searchQuery}%")
                                   ->orWhere('email', 'like', "%{$searchQuery}%")
                                   ->take(5)->get(),
            ];
        }

        $startDateInput = $request->input('start_date', '');
        $endDateInput = $request->input('end_date', '');

        $hasDateFilter = !empty($startDateInput) && !empty($endDateInput);
        $startDate = null;
        $endDate = null;

        if ($hasDateFilter) {
            try {
                $startDate = \Carbon\Carbon::parse($startDateInput)->startOfDay();
                $endDate = \Carbon\Carbon::parse($endDateInput)->endOfDay();
            } catch (\Exception $e) {
                $hasDateFilter = false;
            }
        }

        $salesQuery = Order::where('status', '!=', 'cancelled');
        $ordersQuery = Order::where('status', '!=', 'cancelled');

        if ($hasDateFilter && $startDate && $endDate) {
            $salesQuery->whereBetween('created_at', [$startDate, $endDate]);
            $ordersQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        $totalSales = (float) $salesQuery->sum('final_total');
        $totalOrders = (int) $ordersQuery->count();
        $totalCustomers = User::whereDoesntHave('roles', function($q) {
            $q->whereIn('name', ['Admin', 'Super Admin']);
        })->count();
        $totalProducts = Product::count();
        
        $avgOrderValue = $totalOrders > 0 ? ($totalSales / $totalOrders) : 0.0;

        $chartLabels = [];
        $chartData = [];

        if ($hasDateFilter && $startDate && $endDate) {
            $current = $startDate->copy();
            while ($current->lte($endDate)) {
                $dayLabel = $current->format('M d');
                $chartLabels[] = $dayLabel;
                
                $daySales = Order::where('status', '!=', 'cancelled')
                    ->whereDate('created_at', $current->format('Y-m-d'))
                    ->sum('final_total');
                $chartData[] = (float) $daySales;
                
                $current->addDay();
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $day = \Carbon\Carbon::today()->subDays($i);
                $chartLabels[] = $day->format('M d');
                $daySales = Order::where('status', '!=', 'cancelled')
                    ->whereDate('created_at', $day->format('Y-m-d'))
                    ->sum('final_total');
                $chartData[] = (float) $daySales;
            }
        }

        $statusCountsQuery = Order::query();
        if ($hasDateFilter && $startDate && $endDate) {
            $statusCountsQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        $deliveredCount = (clone $statusCountsQuery)->whereIn('status', ['completed', 'delivered'])->count();
        $processingCount = (clone $statusCountsQuery)->whereIn('status', ['paid', 'processing'])->count();
        $shippedCount = (clone $statusCountsQuery)->whereIn('status', ['shipped', 'out_for_delivery', 'out for delivery'])->count();
        $pendingCount = (clone $statusCountsQuery)->where('status', 'pending')->count();
        
        $statusTotal = (clone $statusCountsQuery)->count();

        $recentOrders = Order::latest()->take(5)->get()->map(function($o) {
            $billing = json_decode($o->billing_address, true) ?: [];
            $customerName = trim(($billing['first_name'] ?? '') . ' ' . ($billing['last_name'] ?? ''));
            if (!$customerName && $o->user) {
                $customerName = $o->user->name;
            }
            return [
                'id' => $o->id,
                'customer' => $customerName ?: 'Customer',
                'amount' => $o->final_total,
                'status' => $o->status ?: 'pending',
                'statusLabel' => match($o->status) {
                    'completed', 'delivered' => 'Delivered',
                    'shipped', 'out_for_delivery', 'out for delivery' => 'Shipped',
                    'paid', 'processing' => 'Processing',
                    'pending' => 'Pending',
                    default => 'Cancelled'
                }
            ];
        });

        $productSales = [];
        $validOrders = Order::where('status', '!=', 'cancelled')->get();
        foreach ($validOrders as $o) {
            $items = json_decode($o->cart_items, true) ?: [];
            foreach ($items as $item) {
                $productId = $item['course_id'] ?? null;
                if ($productId) {
                    if (!isset($productSales[$productId])) {
                        $productSales[$productId] = ['sold' => 0, 'revenue' => 0.0];
                    }
                    $productSales[$productId]['sold'] += (int)($item['quantity'] ?? 1);
                    $productSales[$productId]['revenue'] += (float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 1);
                }
            }
        }
        
        $bestSellers = Product::all()->map(function($product) use ($productSales) {
            $sales = $productSales[$product->id] ?? null;
            $product->sold = $sales ? $sales['sold'] : 0;
            $product->revenue = $sales ? $sales['revenue'] : 0.0;
            return $product;
        })->filter(fn($p) => $p->sold > 0)->sortByDesc('revenue')->take(5);

        if (Schema::hasColumn('products', 'stock')) {
            $lowStockProducts = Product::whereNotNull('stock')
                ->where('stock', '<=', 8)
                ->orderBy('stock', 'asc')
                ->take(4)
                ->get();
        } else {
            $lowStockProducts = collect();
        }

        return view('admin.dashboard', compact(
            'user', 'totalSales', 'totalOrders', 'totalCustomers', 'totalProducts', 'avgOrderValue',
            'chartLabels', 'chartData', 'deliveredCount', 'processingCount', 'shippedCount', 'pendingCount', 'statusTotal',
            'recentOrders', 'bestSellers', 'lowStockProducts', 'startDateInput', 'endDateInput', 'searchResults', 'searchQuery'
        ));
    }

    /**
     * Manage products
     */
    public function products()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function courses()
    {
        return $this->products();
    }

    /**
     * Show product details
     */
    public function showProduct(Product $product)
    {
        $product->load(['category']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Manage roles
     */
    public function roles()
    {
        $roles = Role::paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Manage users
     */
    public function users()
    {
        $users = User::with('roles')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Manage coupons
     */
    public function coupons()
    {
        return view('admin.coupons.index');
    }

    /**
     * Manage orders
     */
    public function orders()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
}
