<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\Admin\SuggestionController as AdminSuggestionController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\NewGenerationController;
use App\Http\Controllers\InvoiceController;

/*
|--------------------------------------------------------------------------
| Web Routes - New Generation E-Commerce
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['XSS']], function() {

    // Storefront Core Routes
    Route::get('/', [NewGenerationController::class, 'home'])->name('home');
    Route::get('/shop', [NewGenerationController::class, 'collection'])->name('bawany.collection');
    Route::get('/smart-watches', [NewGenerationController::class, 'smartwatches'])->name('bawany.smartwatches');
    Route::get('/audio-earbuds', [NewGenerationController::class, 'audio'])->name('bawany.audio');
    Route::get('/charging-cables', [NewGenerationController::class, 'charging'])->name('bawany.charging');
    Route::get('/smart-home', [NewGenerationController::class, 'smarthome'])->name('bawany.smarthome');
    Route::get('/car-accessories', [NewGenerationController::class, 'caraccessories'])->name('bawany.caraccessories');
    Route::get('/electronics', [NewGenerationController::class, 'electronics'])->name('bawany.electronics');
    Route::get('/baby-care', [NewGenerationController::class, 'babycare'])->name('bawany.babycare');
    Route::get('/bikes', [NewGenerationController::class, 'bikes'])->name('bawany.bikes');
    Route::get('/cars', [NewGenerationController::class, 'cars'])->name('bawany.cars');
    Route::get('/deals', [NewGenerationController::class, 'deals'])->name('bawany.deals');
    Route::get('/wishlist', [NewGenerationController::class, 'wishlist'])->name('bawany.wishlist');
    Route::post('/wishlist/toggle', [NewGenerationController::class, 'toggleWishlist'])->name('bawany.wishlist.toggle');
    Route::get('/wishlist/state', [NewGenerationController::class, 'wishlistState'])->name('bawany.wishlist.state');
    Route::get('/track-order', [NewGenerationController::class, 'trackOrder'])->name('bawany.track-order');
    Route::get('/product/{slug}', [NewGenerationController::class, 'product'])->name('bawany.product');
    Route::get('/about', [NewGenerationController::class, 'about'])->name('bawany.about');
    Route::get('/contact', [NewGenerationController::class, 'contact'])->name('bawany.contact');
    Route::post('/contact', [NewGenerationController::class, 'storeContactForm'])->name('bawany.contact.store');
    Route::get('/shipping-returns', [NewGenerationController::class, 'shippingReturns'])->name('bawany.shipping-returns');
    Route::get('/shipping-delivery', [NewGenerationController::class, 'shippingDelivery'])->name('bawany.shipping');
    Route::get('/returns-refunds', [NewGenerationController::class, 'returnsRefunds'])->name('bawany.returns');
    Route::redirect('/shipping-policy', '/shipping-returns', 301);
    Route::redirect('/returns-exchanges', '/shipping-returns', 301);
    Route::redirect('/shipping', '/shipping-returns', 301);
    Route::redirect('/returns', '/shipping-returns', 301);
    Route::get('/faq', [NewGenerationController::class, 'faq'])->name('bawany.faq');
    Route::post('/faq/ask', [NewGenerationController::class, 'storeFaqQuestion'])->name('bawany.faq.ask');
    Route::get('/terms-conditions', [NewGenerationController::class, 'termsConditions'])->name('bawany.terms');
    Route::get('/privacy-policy', [NewGenerationController::class, 'privacyPolicy'])->name('bawany.privacy');
    Route::get('/blogs', [NewGenerationController::class, 'blogs'])->name('bawany.blogs');
    Route::get('/blog/{slug}', [NewGenerationController::class, 'blogDetail'])->name('bawany.blog.detail');
    Route::post('/cart/add/{slug}', [NewGenerationController::class, 'addToCart'])->name('bawany.cart.add');
    Route::get('/page/{slug}', [NewGenerationController::class, 'showCustomPage'])->name('bawany.custom-page');

    // Cart & Checkout
    Route::get('/shopping-cart', [NewGenerationController::class, 'cart'])->name('shopping-cart');
    Route::get('/cart', function () {
        return redirect()->route('shopping-cart');
    });
    Route::get('/checkout', [NewGenerationController::class, 'checkout'])->name('checkout');

    // Orders & Invoices
    Route::get('/orders/{order}/invoice', [InvoiceController::class, 'show'])->name('orders.invoice');
    Route::get('/orders/{order}/invoice/print', [InvoiceController::class, 'print'])->name('orders.invoice.print');
    Route::get('/orders/{order}/invoice/pdf', [InvoiceController::class, 'pdf'])->name('orders.invoice.pdf');

    // Payment Callback Routes
    Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel/{order}', [PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::get('/payment/pending/{order}', [PaymentController::class, 'pending'])->name('payment.pending');

    // Product Ratings & Reviews
    Route::post('/products/{product}/rate', [RatingController::class, 'storeProductRating'])->name('products.rate');
    Route::get('/products/{product}/ratings', [RatingController::class, 'getProductRatings'])->name('products.ratings');

    // Search & Sitemap
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

    // Legacy Educational URLs Redirects
    Route::get('/courses', function () {
        return redirect()->route('bawany.collection');
    })->name('courses');

    Route::get('/course/{slug}', function (string $slug) {
        return redirect()->route('bawany.product', ['slug' => $slug]);
    })->name('course.detail');

    Route::get('/instructors', function () {
        return redirect()->route('bawany.about');
    })->name('instructor-profiles');

    // Authentication Routes
    Route::redirect('/signin', '/sign-in');
    Route::redirect('/signup', '/sign-up');

    Route::get('/sign-up', [RegisterController::class, 'create'])->middleware('guest')->name('sign-up');
    Route::post('/sign-up', [RegisterController::class, 'store'])->middleware(['guest', 'password.strength', 'XSS']);
    Route::get('/sign-in', [LoginController::class, 'create'])->middleware('guest')->name('sign-in');
    Route::post('/sign-in', [LoginController::class, 'store'])->middleware(['guest', 'XSS', 'throttle:5,1']);
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('guest')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest')->name('google.callback');
    Route::get('/device-restriction-error', function () { return view('auth.device-restriction-error'); })->name('device.restriction.error');
    Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->middleware('guest')->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('guest')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('guest')->name('password.update');

    // Authenticated Customer Profile & Dashboard
    Route::middleware(['auth', 'device.restriction'])->group(function() {
        Route::get('/dashboard', [ProfileController::class, 'index'])->name('dashboard');
        Route::get('/my-dashboard', [ProfileController::class, 'index'])->name('authenticated.dashboard');
        Route::get('/my-profile', [ProfileController::class, 'index'])->name('profile');
        Route::get('/account/profile', [ProfileController::class, 'index'])->name('users.profile');
        Route::put('/account/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    });

    // Admin Routes
    Route::middleware(['auth', 'check.role:Admin,Super Admin', 'super.admin.bypass'])->prefix('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('admin.dashboard');

        // Admin Notifications
        Route::get('/notifications', [App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('admin.notifications.index');
        Route::get('/notifications/fetch', [App\Http\Controllers\Admin\AdminNotificationController::class, 'fetch'])->name('admin.notifications.fetch');
        Route::post('/notifications/mark-read', [App\Http\Controllers\Admin\AdminNotificationController::class, 'markRead'])->name('admin.notifications.mark-read');
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\Admin\AdminNotificationController::class, 'markAllRead'])->name('admin.notifications.mark-all-read');

        // Traffic Analytics
        Route::get('/analytics', [App\Http\Controllers\Admin\TrafficAnalyticsController::class, 'index'])->name('admin.analytics');

        // Suggestions and Feedback management
        Route::get('/suggestions', [AdminSuggestionController::class, 'index'])->name('admin.suggestions.index');
        Route::get('/suggestions/{suggestion}', [AdminSuggestionController::class, 'show'])->name('admin.suggestions.show');
        Route::put('/suggestions/{suggestion}', [AdminSuggestionController::class, 'update'])->name('admin.suggestions.update');
        Route::delete('/suggestions/{suggestion}', [AdminSuggestionController::class, 'destroy'])->name('admin.suggestions.destroy');

        // FAQ Management
        Route::get('/faqs', [App\Http\Controllers\Admin\FaqController::class, 'index'])->name('admin.faqs.index');
        Route::get('/faqs/{faq}/edit', [App\Http\Controllers\Admin\FaqController::class, 'edit'])->name('admin.faqs.edit');
        Route::put('/faqs/{faq}', [App\Http\Controllers\Admin\FaqController::class, 'update'])->name('admin.faqs.update');
        Route::delete('/faqs/{faq}', [App\Http\Controllers\Admin\FaqController::class, 'destroy'])->name('admin.faqs.destroy');

        // Device management routes
        Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
        Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');
        Route::post('/devices/reset-user/{user}', [DeviceController::class, 'resetUserDevices'])->name('devices.reset.user');

        // Payment Methods management
        Route::get('/payment-methods', [App\Http\Controllers\Admin\PaymentMethodController::class, 'index'])->name('admin.payment-methods.index');
        Route::get('/payment-methods/{paymentMethod}/edit', [App\Http\Controllers\Admin\PaymentMethodController::class, 'edit'])->name('admin.payment-methods.edit');
        Route::put('/payment-methods/{paymentMethod}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'update'])->name('admin.payment-methods.update');
        Route::post('/payment-methods/{paymentMethod}/toggle-status', [App\Http\Controllers\Admin\PaymentMethodController::class, 'toggleStatus'])->name('admin.payment-methods.toggle-status');
        Route::post('/payment-methods/update-order', [App\Http\Controllers\Admin\PaymentMethodController::class, 'updateOrder'])->name('admin.payment-methods.update-order');

        // Customers management
        Route::get('/customers/export', [App\Http\Controllers\Admin\CustomerController::class, 'export'])->name('admin.customers.export');
        Route::post('/customers/{user}/toggle-status', [App\Http\Controllers\Admin\CustomerController::class, 'toggleStatus'])->name('admin.customers.toggle-status');
        Route::get('/customers', [App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('admin.customers.index');
        Route::post('/customers', [App\Http\Controllers\Admin\CustomerController::class, 'store'])->name('admin.customers.store');
        Route::put('/customers/{user}', [App\Http\Controllers\Admin\CustomerController::class, 'update'])->name('admin.customers.update');
        Route::delete('/customers/{user}', [App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('admin.customers.destroy');

        // Products management
        Route::get('/products/export', [ProductController::class, 'export'])->name('admin.products.export');
        Route::post('/products/import', [ProductController::class, 'import'])->name('admin.products.import');
        Route::post('/products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->name('admin.products.toggle-featured');
        Route::post('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');
        Route::post('/products/{product}/update-stock', [ProductController::class, 'updateStock'])->name('admin.products.update-stock');

        Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
        Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('admin.products.show');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        // Legacy Product aliases for admin
        Route::get('/courses', [ProductController::class, 'index'])->name('admin.courses');
        Route::get('/course/create', [ProductController::class, 'create'])->name('admin.course.create');
        Route::post('/course/store', [ProductController::class, 'store'])->name('admin.course.store');
        Route::get('/courses/{course}', [ProductController::class, 'show'])->name('admin.courses.show');

        // Blogs management
        Route::get('/blogs', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('admin.blogs.index');
        Route::get('/blogs/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('admin.blogs.create');
        Route::post('/blogs', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('admin.blogs.store');
        Route::get('/blogs/{blog}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('admin.blogs.edit');
        Route::put('/blogs/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('admin.blogs.update');
        Route::delete('/blogs/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('admin.blogs.destroy');

        // Categories management
        Route::post('categories/reorder', [App\Http\Controllers\Admin\CategoryController::class, 'reorder'])->name('admin.categories.reorder');
        Route::post('categories/{category}/toggle-status', [App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('admin.categories.toggle-status');
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->names([
            'index' => 'admin.categories.index', 'create' => 'admin.categories.create', 'store' => 'admin.categories.store',
            'show' => 'admin.categories.show', 'edit' => 'admin.categories.edit', 'update' => 'admin.categories.update',
            'destroy' => 'admin.categories.destroy'
        ]);

        // Users & Roles management
        Route::get('/users-roles', [App\Http\Controllers\Admin\UsersRolesController::class, 'index'])->name('admin.users-roles');
        Route::get('/users', [App\Http\Controllers\Admin\UsersRolesController::class, 'index'])->name('admin.users');
        Route::get('/roles', [App\Http\Controllers\Admin\UsersRolesController::class, 'index'])->name('admin.roles');

        Route::post('/users-roles/user', [App\Http\Controllers\Admin\UsersRolesController::class, 'storeUser'])->name('admin.users-roles.user.store');
        Route::put('/users-roles/user/{user}', [App\Http\Controllers\Admin\UsersRolesController::class, 'updateUser'])->name('admin.users-roles.user.update');
        Route::delete('/users-roles/user/{user}', [App\Http\Controllers\Admin\UsersRolesController::class, 'destroyUser'])->name('admin.users-roles.user.destroy');
        Route::post('/users-roles/user/{user}/status', [App\Http\Controllers\Admin\UsersRolesController::class, 'toggleUserStatus'])->name('admin.users-roles.user.status');
        Route::post('/users-roles/user/{user}/reset-password', [App\Http\Controllers\Admin\UsersRolesController::class, 'resetUserPassword'])->name('admin.users-roles.user.reset-password');

        Route::post('/users-roles/role', [App\Http\Controllers\Admin\UsersRolesController::class, 'storeRole'])->name('admin.users-roles.role.store');
        Route::put('/users-roles/role/{role}', [App\Http\Controllers\Admin\UsersRolesController::class, 'updateRole'])->name('admin.users-roles.role.update');
        Route::delete('/users-roles/role/{role}', [App\Http\Controllers\Admin\UsersRolesController::class, 'destroyRole'])->name('admin.users-roles.role.destroy');
        Route::get('/users-roles/export', [App\Http\Controllers\Admin\UsersRolesController::class, 'exportUsers'])->name('admin.users-roles.export');

        // Support & Tickets management
        Route::get('/support-tickets', [App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('admin.support-tickets');
        Route::post('/support-tickets', [App\Http\Controllers\Admin\SupportTicketController::class, 'store'])->name('admin.support-tickets.store');
        Route::get('/support-tickets/export', [App\Http\Controllers\Admin\SupportTicketController::class, 'exportTickets'])->name('admin.support-tickets.export');
        Route::get('/support-tickets/{ticket}', [App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('admin.support-tickets.show');
        Route::post('/support-tickets/{ticket}/reply', [App\Http\Controllers\Admin\SupportTicketController::class, 'reply'])->name('admin.support-tickets.reply');
        Route::put('/support-tickets/{ticket}/status', [App\Http\Controllers\Admin\SupportTicketController::class, 'updateStatus'])->name('admin.support-tickets.status');
        Route::delete('/support-tickets/{ticket}', [App\Http\Controllers\Admin\SupportTicketController::class, 'destroy'])->name('admin.support-tickets.destroy');
        Route::post('/support-tickets/department/store', [App\Http\Controllers\Admin\SupportTicketController::class, 'manageDepartment'])->name('admin.support-tickets.department.store');
        Route::post('/support-tickets/canned/store', [App\Http\Controllers\Admin\SupportTicketController::class, 'manageCannedResponse'])->name('admin.support-tickets.canned.store');

        // Coupons management
        Route::resource('coupons', App\Http\Controllers\Admin\CouponController::class)->names([
            'index' => 'admin.coupons.index', 'create' => 'admin.coupons.create', 'store' => 'admin.coupons.store',
            'show' => 'admin.coupons.show', 'edit' => 'admin.coupons.edit', 'update' => 'admin.coupons.update',
            'destroy' => 'admin.coupons.destroy'
        ]);
        Route::post('/coupons/{coupon}/duplicate', [App\Http\Controllers\Admin\CouponController::class, 'duplicate'])->name('admin.coupons.duplicate');
        Route::post('/coupons/{coupon}/toggle', [App\Http\Controllers\Admin\CouponController::class, 'toggleStatus'])->name('admin.coupons.toggle-status');

        // Reports management
        Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('admin.reports.export');

        // Traffic Analytics management
        Route::get('/traffic-analytics', [App\Http\Controllers\Admin\TrafficAnalyticsController::class, 'index'])->name('admin.analytics.index');

        // Settings management
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
        Route::post('/settings/upload-logo', [App\Http\Controllers\Admin\SettingController::class, 'uploadLogo'])->name('admin.settings.upload-logo');
        Route::post('/settings/security', [App\Http\Controllers\Admin\SettingController::class, 'security'])->name('admin.settings.security');
        Route::post('/settings/smtp', [App\Http\Controllers\Admin\SettingController::class, 'smtp'])->name('admin.settings.smtp');

        // Orders management
        Route::get('/orders/export', [App\Http\Controllers\Admin\OrderController::class, 'export'])->name('admin.orders.export');
        Route::post('/orders/import', [App\Http\Controllers\Admin\OrderController::class, 'import'])->name('admin.orders.import');
        Route::post('/orders/store', [App\Http\Controllers\Admin\OrderController::class, 'store'])->name('admin.orders.store');
        Route::post('/order/{order}/duplicate', [App\Http\Controllers\Admin\OrderController::class, 'duplicate'])->name('admin.orders.duplicate');
        Route::delete('/order/{order}/delete', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('admin.orders.destroy');

        Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders');
        Route::get('/order/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.order.show');
        Route::post('/order/{order}/approve', [App\Http\Controllers\Admin\OrderController::class, 'approve'])->name('admin.order.approve');
        Route::post('/order/{order}/reject', [App\Http\Controllers\Admin\OrderController::class, 'reject'])->name('admin.order.reject');
        Route::post('/order/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.order.update-status');
        Route::post('/order/{order}/update-address', [App\Http\Controllers\Admin\OrderController::class, 'updateAddress'])->name('admin.order.update-address');
        Route::post('/order/{order}/update-shipping', [App\Http\Controllers\Admin\OrderController::class, 'updateShipping'])->name('admin.order.update-shipping');
        Route::get('/order/{order}/print-images', [App\Http\Controllers\Admin\OrderController::class, 'printSlipWithImages'])->name('admin.order.print-images');

        // Accounting Management (Super Admin)
        Route::get('/accounting', [App\Http\Controllers\Admin\AccountingController::class, 'dashboard'])->name('admin.accounting.dashboard');
        Route::get('/accounting/transactions', [App\Http\Controllers\Admin\AccountingController::class, 'transactions'])->name('admin.accounting.transactions');
        Route::get('/accounting/transfers', [App\Http\Controllers\Admin\AccountingController::class, 'transfers'])->name('admin.accounting.transfers');
        Route::get('/accounting/journal-entries', [App\Http\Controllers\Admin\AccountingController::class, 'journalEntries'])->name('admin.accounting.journal-entries');
        Route::get('/accounting/reports', [App\Http\Controllers\Admin\AccountingController::class, 'report'])->name('admin.accounting.report');

        // Footer Settings
        Route::get('/footer', [FooterController::class, 'index'])->name('admin.footer.index');
        Route::put('/footer', [FooterController::class, 'update'])->name('admin.footer.update');

        // Banner Management
        Route::get('/banners', [App\Http\Controllers\Admin\CarouselController::class, 'index'])->name('admin.banners.index');
        Route::get('/banners/create', [App\Http\Controllers\Admin\CarouselController::class, 'create'])->name('admin.banners.create');
        Route::post('/banners', [App\Http\Controllers\Admin\CarouselController::class, 'store'])->name('admin.banners.store');
        Route::get('/banners/{slide}/edit', [App\Http\Controllers\Admin\CarouselController::class, 'edit'])->name('admin.banners.edit');
        Route::put('/banners/{slide}', [App\Http\Controllers\Admin\CarouselController::class, 'update'])->name('admin.banners.update');
        Route::delete('/banners/{slide}', [App\Http\Controllers\Admin\CarouselController::class, 'destroy'])->name('admin.banners.destroy');
        Route::post('/banners/reorder', [App\Http\Controllers\Admin\CarouselController::class, 'reorder'])->name('admin.banners.reorder');

        // Homepage Sections Management
        Route::resource('sections', App\Http\Controllers\Admin\HomepageSectionController::class)->names([
            'index' => 'admin.sections.index', 'create' => 'admin.sections.create', 'store' => 'admin.sections.store',
            'edit' => 'admin.sections.edit', 'update' => 'admin.sections.update', 'destroy' => 'admin.sections.destroy'
        ]);

        // Review management routes
        Route::get('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('admin.reviews.index');
        Route::post('/reviews', [App\Http\Controllers\Admin\ReviewController::class, 'store'])->name('admin.reviews.store');
        Route::put('/reviews/{rating}', [App\Http\Controllers\Admin\ReviewController::class, 'update'])->name('admin.reviews.update');
        Route::delete('/reviews/{rating}', [App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('admin.reviews.destroy');
        Route::post('/reviews/{rating}/approve', [App\Http\Controllers\Admin\ReviewController::class, 'approve'])->name('admin.reviews.approve');
        Route::post('/reviews/{rating}/reject', [App\Http\Controllers\Admin\ReviewController::class, 'reject'])->name('admin.reviews.reject');
        Route::post('/reviews/{rating}/pending', [App\Http\Controllers\Admin\ReviewController::class, 'pending'])->name('admin.reviews.pending');

        // Navigation Pages Management
        Route::get('/pages', [App\Http\Controllers\Admin\PageController::class, 'index'])->name('admin.pages.index');
        Route::get('/pages/create', [App\Http\Controllers\Admin\PageController::class, 'create'])->name('admin.pages.create');
        Route::post('/pages', [App\Http\Controllers\Admin\PageController::class, 'store'])->name('admin.pages.store');
        Route::get('/pages/{page}/edit', [App\Http\Controllers\Admin\PageController::class, 'edit'])->name('admin.pages.edit');
        Route::put('/pages/{page}', [App\Http\Controllers\Admin\PageController::class, 'update'])->name('admin.pages.update');
        Route::delete('/pages/{page}', [App\Http\Controllers\Admin\PageController::class, 'destroy'])->name('admin.pages.destroy');
        Route::post('/pages/reorder', [App\Http\Controllers\Admin\PageController::class, 'reorder'])->name('admin.pages.reorder');
    });

    // Super Admin Routes
    Route::middleware(['auth', 'super.admin'])->prefix('super-admin')->group(function () {
        Route::get('/assignments', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'index'])->name('admin.assignments.index');
        Route::get('/assignments/create', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'create'])->name('admin.assignments.create');
        Route::post('/assignments', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'store'])->name('admin.assignments.store');
        Route::get('/assignments/{assignment}', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'show'])->name('admin.assignments.show');
        Route::delete('/assignments/{assignment}', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'destroy'])->name('admin.assignments.destroy');
        Route::post('/assignments/batch', [App\Http\Controllers\Admin\AdminUserAssignmentController::class, 'batchAssign'])->name('admin.assignments.batch');
    });

});
