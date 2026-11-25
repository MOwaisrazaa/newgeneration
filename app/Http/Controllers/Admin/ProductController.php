<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'check.role:Admin,Super Admin', 'admin.permission:courses']);
    }

    /**
     * Display listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // 1. Search (keyword: name, SKU, slug, category, description)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($catQ) use ($search) {
                      $catQ->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // 2. Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Stock status filter
        if ($request->filled('stock_status')) {
            $statusFilter = $request->stock_status;
            if ($statusFilter === 'in_stock') {
                $query->where('stock', '>', DB::raw('low_stock_threshold'));
            } elseif ($statusFilter === 'low_stock') {
                $query->where('stock', '>', 0)
                      ->where('stock', '<=', DB::raw('low_stock_threshold'));
            } elseif ($statusFilter === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        // 4. Price type filter
        if ($request->filled('price_type')) {
            $pt = $request->price_type;
            if ($pt === 'regular') {
                $query->whereNull('sale_price');
            } elseif ($pt === 'on_sale') {
                $query->whereNotNull('sale_price');
            } elseif ($pt === 'free') {
                $query->where(function($q) {
                    $q->where('weekly_price', 0)->orWhere('is_free', true);
                });
            }
        }

        // Fetch sales map from orders for Best Selling sort and insights
        $orders = Order::all();
        $salesMap = [];
        foreach ($orders as $order) {
            $items = json_decode($order->cart_items, true) ?? [];
            foreach ($items as $item) {
                $productId = $item['course_id'] ?? null;
                if ($productId) {
                    $salesMap[$productId] = ($salesMap[$productId] ?? 0) + 1;
                }
            }
        }

        $hasStatusCol = Schema::hasColumn('products', 'status');
        $hasStockCol = Schema::hasColumn('products', 'stock');
        $hasFeaturedCol = Schema::hasColumn('products', 'is_featured');

        // 5. Product status tabs filter
        $tab = $request->input('status_tab', 'all');
        if ($tab === 'active' && $hasStatusCol) {
            $query->where('status', 'active');
        } elseif ($tab === 'draft' && $hasStatusCol) {
            $query->where('status', 'draft');
        } elseif ($tab === 'out_of_stock') {
            $outOfStockIds = Product::all()->filter(fn($p) => $p->stock <= 0)->pluck('id');
            $query->whereIn('id', $outOfStockIds);
        } elseif ($tab === 'low_stock') {
            $lowStockIds = Product::all()->filter(fn($p) => $p->stock > 0 && $p->stock <= $p->low_stock_threshold)->pluck('id');
            $query->whereIn('id', $lowStockIds);
        } elseif ($tab === 'featured' && $hasFeaturedCol) {
            $query->where('is_featured', true);
        }

        // 6. Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('weekly_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('weekly_price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $perPage = $request->input('per_page', 25);
        $products = $query->paginate($perPage)->withQueryString();

        // 7. Dynamic totals count for KPIs
        $totalProductsCount = Product::count();
        $allProductsColl = Product::all();
        $activeProductsCount = $hasStatusCol ? Product::where('status', 'active')->count() : $totalProductsCount;
        $outOfStockCount = $allProductsColl->filter(fn($p) => $p->stock <= 0)->count();
        $lowStockCount = $allProductsColl->filter(fn($p) => $p->stock > 0 && $p->stock <= $p->low_stock_threshold)->count();
        $draftProductsCount = $hasStatusCol ? Product::where('status', 'draft')->count() : 0;

        // 8. Tab counts
        $allTabCount = $totalProductsCount;
        $activeTabCount = $activeProductsCount;
        $draftTabCount = $draftProductsCount;
        $outOfStockTabCount = $outOfStockCount;
        $lowStockTabCount = $lowStockCount;
        $featuredTabCount = $hasFeaturedCol ? Product::where('is_featured', true)->count() : 0;

        // 9. Right Insights - Top Selling Products filter by Selected period
        $period = $request->input('period', 'this_month');
        $startDate = now()->startOfMonth();
        if ($period === 'this_week') {
            $startDate = now()->startOfWeek();
        } elseif ($period === 'last_3_months') {
            $startDate = now()->subMonths(3);
        } elseif ($period === 'this_year') {
            $startDate = now()->startOfYear();
        }

        $filteredOrders = Order::where('created_at', '>=', $startDate)->get();
        $periodSalesMap = [];
        foreach ($filteredOrders as $order) {
            $items = json_decode($order->cart_items, true) ?? [];
            foreach ($items as $item) {
                $productId = $item['course_id'] ?? null;
                if ($productId) {
                    $periodSalesMap[$productId] = ($periodSalesMap[$productId] ?? 0) + 1;
                }
            }
        }

        // Fetch top 5 products sorted by quantity sold in selected period
        arsort($periodSalesMap);
        $topSellingIds = array_slice(array_keys($periodSalesMap), 0, 5, true);
        $topSellingProducts = [];
        foreach ($topSellingIds as $id) {
            $prod = Product::find($id);
            if ($prod) {
                $qty = $periodSalesMap[$id];
                $revenue = $qty * $prod->weekly_price;
                $topSellingProducts[] = [
                    'product' => $prod,
                    'qty' => $qty,
                    'revenue' => $revenue
                ];
            }
        }

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'totalProductsCount',
            'activeProductsCount',
            'outOfStockCount',
            'lowStockCount',
            'draftProductsCount',
            'allTabCount',
            'activeTabCount',
            'draftTabCount',
            'outOfStockTabCount',
            'lowStockTabCount',
            'featuredTabCount',
            'topSellingProducts'
        ));
    }

    /**
     * Show creation form.
     */
    public function create()
    {
        $product = new Product([
            'weekly_price' => 1000,
            'monthly_price' => null,
            'purchase_model' => 'flexible',
            'is_free' => false,
            'stock' => 10,
            'low_stock_threshold' => 5,
            'status' => 'active',
        ]);

        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    /**
     * Store new product.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_free'] = false;
        $validated['purchase_model'] = 'flexible';
        $colorsInput = $request->input('colors');
        if (is_array($colorsInput)) {
            $colorsList = [];
            foreach ($colorsInput as $c) {
                if (is_array($c) && !empty(trim($c['name'] ?? ''))) {
                    $colorsList[] = [
                        'name' => trim($c['name']),
                        'code' => !empty(trim($c['code'] ?? '')) ? trim($c['code']) : '#111111'
                    ];
                }
            }
            $validated['colors'] = $colorsList;
        } else {
            $validated['colors'] = [];
        }

        // Auto-assign SKU if empty and column exists
        if (Schema::hasColumn('products', 'sku')) {
            if (empty($validated['sku'])) {
                $validated['sku'] = 'BT-P-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                while (Product::where('sku', $validated['sku'])->exists()) {
                    $validated['sku'] = 'BT-P-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                }
            }
        } else {
            unset($validated['sku']);
        }

        $validated['image_path'] = '';
        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $this->storeImage($request->file('image_path'));
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file && $file->isValid()) {
                    $galleryPaths[] = $this->storeImage($file);
                }
            }
        }
        $validated['gallery'] = $galleryPaths;

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['monthly_price'] = 0;
        $validated['description'] = !empty($validated['description']) ? trim($validated['description']) : '';

        Product::create($this->filterValidColumns($validated));

        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }

    /**
     * Show detail page.
     */
    public function show(Product $product)
    {
        $product = $product;
        $product->load('category');

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show edit form.
     */
    public function edit(Product $product)
    {
        $product = $product;
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    /**
     * Update product.
     */
    public function update(Request $request, Product $product)
    {
        $product = $product;
        $validated = $this->validateProduct($request, $product->id);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_free'] = false;
        $validated['purchase_model'] = 'flexible';

        $colorsInput = $request->input('colors');
        if (is_array($colorsInput)) {
            $colorsList = [];
            foreach ($colorsInput as $c) {
                if (is_array($c) && !empty(trim($c['name'] ?? ''))) {
                    $colorsList[] = [
                        'name' => trim($c['name']),
                        'code' => !empty(trim($c['code'] ?? '')) ? trim($c['code']) : '#111111'
                    ];
                }
            }
            $validated['colors'] = $colorsList;
        } else {
            $validated['colors'] = [];
        }

        if ($request->hasFile('image_path')) {
            $this->deleteStoredImage($product->image_path);
            $validated['image_path'] = $this->storeImage($request->file('image_path'));
        }

        $existingGallery = is_array($product->gallery) ? $product->gallery : [];

        if ($request->has('remove_gallery_images') && is_array($request->input('remove_gallery_images'))) {
            $toRemove = array_map(fn($item) => ltrim(trim((string)$item), '/'), $request->input('remove_gallery_images'));
            $updatedGallery = [];
            foreach ($existingGallery as $img) {
                $cleanImg = ltrim(trim((string)$img), '/');
                if (in_array($cleanImg, $toRemove)) {
                    $this->deleteStoredImage($img);
                } else {
                    $updatedGallery[] = $img;
                }
            }
            $existingGallery = $updatedGallery;
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file && $file->isValid()) {
                    $existingGallery[] = $this->storeImage($file);
                }
            }
        }

        $validated['gallery'] = array_values($existingGallery);

        $validated['is_featured'] = $request->boolean('is_featured');

        if (array_key_exists('description', $validated)) {
            $validated['description'] = $validated['description'] !== null ? trim($validated['description']) : '';
        }

        $product->update($this->filterValidColumns($validated));

        return redirect()->route('admin.products')->with('success', 'Product updated successfully.');
    }

    /**
     * Filter payload keys against existing physical DB columns and mutators.
     */
    private function filterValidColumns(array $data): array
    {
        $productTable = (new Product())->getTable();
        $filtered = [];
        foreach ($data as $key => $value) {
            if (method_exists(Product::class, 'set' . Str::studly($key) . 'Attribute') || Schema::hasColumn($productTable, $key)) {
                $filtered[$key] = $value;
            }
        }
        return $filtered;
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product)
    {
        $product = $product;
        
        // Safety check: do not delete product if assigned in orders history
        $ordersCount = Order::where('cart_items', 'like', '%"course_id":' . $product->id . '%')
            ->orWhere('cart_items', 'like', '%"course_id": ' . $product->id . '%')
            ->count();
        if ($ordersCount > 0) {
            return redirect()->route('admin.products')
                ->with('error', 'Cannot delete product: ' . $product->name . ' is referenced in ' . $ordersCount . ' orders. Please deactivate or set to Draft instead.');
        }

        if (Schema::hasTable('homepage_section_product')) {
            DB::table('homepage_section_product')->where('course_id', $product->id)->delete();
        }
        if (Schema::hasTable('navigation_page_product')) {
            DB::table('navigation_page_product')->where('course_id', $product->id)->delete();
        }

        $this->deleteStoredImage($product->image_path);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully.');
    }

    /**
     * Fast toggle status.
     */
    public function toggleStatus(Request $request, Product $product)
    {
        $status = $request->input('status');
        if (!in_array($status, ['active', 'inactive', 'draft'])) {
            return back()->with('error', 'Invalid status selection.');
        }

        $product->update(['status' => $status]);

        return back()->with('success', 'Product status updated successfully.');
    }

    /**
     * Fast toggle featured status.
     */
    public function toggleFeatured(Request $request, Product $product)
    {
        $product->update(['is_featured' => !$product->is_featured]);

        return back()->with('success', 'Product featured status updated successfully.');
    }

    /**
     * Quick stock updates.
     */
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $product->update(['stock' => $request->stock]);

        return back()->with('success', 'Stock inventory updated successfully.');
    }

    /**
     * Export products to CSV.
     */
    public function export(Request $request)
    {
        $query = Product::with('category');

        // Apply same filters as main table
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_export_' . now()->format('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Product ID', 'Product Name', 'SKU', 'Slug', 'Category', 'Price (PKR)', 'Sale Price (PKR)', 'Cost Price (PKR)', 'Stock', 'Low Stock Threshold', 'Status', 'Is Featured', 'Description']);

            foreach ($products as $p) {
                fputcsv($file, [
                    $p->id,
                    $p->name,
                    $p->sku,
                    $p->slug,
                    $p->category->name ?? 'None',
                    $p->weekly_price,
                    $p->sale_price,
                    $p->cost_price,
                    $p->stock,
                    $p->low_stock_threshold,
                    $p->status,
                    $p->is_featured ? 'Yes' : 'No',
                    $p->description
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Batch import products from CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();

        if (($handle = fopen($filePath, 'r')) !== false) {
            $headers = fgetcsv($handle, 1000, ',');
            
            // Normalize headers
            $headers = array_map(function($h) {
                return trim(strtolower(str_replace([' ', '(pkr)'], ['_', ''], $h)));
            }, $headers);

            $rowNum = 1;
            $errors = [];

            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                $rowNum++;
                if (count($headers) !== count($data)) {
                    $errors[] = "Row {$rowNum}: Column count mismatch.";
                    continue;
                }

                $row = array_combine($headers, $data);
                $row = array_map('trim', $row);

                $productTable = (new Product())->getTable();
                $hasSkuColumn = Schema::hasColumn($productTable, 'sku');

                // Row validations
                $validator = Validator::make($row, [
                    'product_name' => 'required|string|max:255',
                    'sku' => 'nullable|string|max:255' . ($hasSkuColumn ? "|unique:{$productTable},sku" : ''),
                    'category' => 'required|string',
                    'price' => 'required|numeric|min:0',
                    'sale_price' => 'nullable|numeric|min:0',
                    'cost_price' => 'nullable|numeric|min:0',
                    'stock' => 'nullable|integer|min:0',
                    'low_stock_threshold' => 'nullable|integer|min:0',
                    'status' => 'required|string|in:active,draft,inactive',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Row {$rowNum}: " . implode(' ', $validator->errors()->all());
                    continue;
                }

                // Resolve Category reference
                $catName = $row['category'];
                $category = Category::where('name', $catName)
                    ->orWhere('slug', Str::slug($catName))
                    ->first();
                if (!$category) {
                    $category = Category::create([
                        'name' => $catName,
                        'slug' => Str::slug($catName),
                    ]);
                }

                // Make unique slug
                $slug = Str::slug($row['product_name']);
                $baseSlug = $slug;
                $counter = 1;
                while (Product::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                // Resolve unique SKU if empty
                $sku = $row['sku'];
                if (empty($sku)) {
                    $sku = 'BT-P-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                    while (Product::where('sku', $sku)->exists()) {
                        $sku = 'BT-P-' . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                    }
                }

                Product::create([
                    'name' => $row['product_name'],
                    'slug' => $slug,
                    'sku' => $sku,
                    'category_id' => $category->id,
                    'weekly_price' => floatval($row['price']),
                    'monthly_price' => floatval($row['price']),
                    'sale_price' => $row['sale_price'] !== '' ? floatval($row['sale_price']) : null,
                    'cost_price' => $row['cost_price'] !== '' ? floatval($row['cost_price']) : null,
                    'stock' => $row['stock'] !== '' ? intval($row['stock']) : 10,
                    'low_stock_threshold' => $row['low_stock_threshold'] !== '' ? intval($row['low_stock_threshold']) : 5,
                    'status' => $row['status'],
                    'is_featured' => isset($row['is_featured']) ? filter_var($row['is_featured'], FILTER_VALIDATE_BOOLEAN) : false,
                    'description' => $row['description'] ?? 'No short description',
                    'long_description' => $row['long_description'] ?? null,
                    'purchase_model' => 'flexible',
                    'is_free' => false,
                    'image_path' => '',
                ]);
            }
            fclose($handle);

            if (!empty($errors)) {
                return back()->with('error', 'Import failed with errors:<br>' . implode('<br>', $errors));
            }

            return redirect()->route('admin.products')->with('success', 'Products imported successfully.');
        }

        return back()->with('error', 'Failed to read import CSV file.');
    }

    /**
     * Shared validator schema.
     */
    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $productTable = (new Product())->getTable();
        $hasSkuColumn = Schema::hasColumn($productTable, 'sku');

        $rules = [
            'name' => "required|string|max:255|unique:{$productTable},name" . ($ignoreId ? ',' . $ignoreId : ''),
            'sku' => 'nullable|string|max:255' . ($hasSkuColumn ? "|unique:{$productTable},sku" . ($ignoreId ? ',' . $ignoreId : '') : ''),
            'category_id' => ($ignoreId ? 'nullable' : 'required') . '|exists:categories,id',
            'weekly_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'status' => 'required|string|in:active,draft,inactive',
            'description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'image_path' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:4096',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:4096',
            'remove_gallery_images' => 'nullable|array',
            'intro_video_url' => 'nullable|url|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ];

        $messages = [
            'name.required' => 'Product name is required.',
            'name.unique' => 'A product with this name already exists.',
            'name.max' => 'Product name cannot exceed 255 characters.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category is invalid.',
            'weekly_price.required' => 'Product price is required.',
            'weekly_price.numeric' => 'Product price must be a valid number.',
            'weekly_price.min' => 'Product price must be at least 0.',
            'sale_price.numeric' => 'Sale price must be a valid number.',
            'sale_price.min' => 'Sale price must be at least 0.',
            'cost_price.numeric' => 'Cost price must be a valid number.',
            'cost_price.min' => 'Cost price must be at least 0.',
            'stock.required' => 'Stock quantity is required.',
            'stock.integer' => 'Stock quantity must be a whole number.',
            'stock.min' => 'Stock quantity must be at least 0.',
            'low_stock_threshold.required' => 'Low stock threshold is required.',
            'low_stock_threshold.integer' => 'Low stock threshold must be a whole number.',
            'low_stock_threshold.min' => 'Low stock threshold must be at least 0.',
            'status.required' => 'Product status is required.',
            'status.in' => 'Please select a valid product status.',
            'image_path.mimes' => 'Please upload a JPG, PNG, or WEBP image.',
            'image_path.max' => 'Image size must not exceed 4MB.',
            'gallery_images.*.mimes' => 'Please upload a JPG, PNG, or WEBP image for gallery images.',
            'gallery_images.*.max' => 'Gallery image size must not exceed 4MB.',
            'intro_video_url.url' => 'Please enter a valid video URL (e.g. https://www.youtube.com/watch?v=...).',
            'intro_video_url.max' => 'Video URL cannot exceed 255 characters.',
        ];

        $validated = $request->validate($rules, $messages);

        $regularPrice = (float) ($validated['weekly_price'] ?? 0);

        if ($request->filled('sale_price')) {
            $salePrice = (float) $request->input('sale_price');
            if ($salePrice > 0) {
                if ($salePrice >= $regularPrice) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'sale_price' => ['Sale price must be lower than the regular price.'],
                    ]);
                }
                $validated['sale_price'] = $salePrice;
            } else {
                $validated['sale_price'] = null;
            }
        } else {
            $validated['sale_price'] = null;
        }

        return $validated;
    }

    /**
     * File upload helper.
     */
    private function storeImage($file): string
    {
        $directory = public_path('bawanytraders/assets/products');

        // Handle path conflict if a file named 'products' exists instead of a directory
        if (File::exists($directory) && is_file($directory)) {
            File::move($directory, $directory . '.bak.' . time());
        }

        File::ensureDirectoryExists($directory, 0755, true);

        if (!is_writable($directory)) {
            @chmod($directory, 0755);
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $nameSlug = Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 25, '');
        $filename = ($nameSlug ?: 'img')
            . '-' . time() . '-' . Str::random(4)
            . '.' . $extension;

        $file->move($directory, $filename);

        return 'bawanytraders/assets/products/' . $filename;
    }

    /**
     * Delete stored image asset helper.
     */
    private function deleteStoredImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
