# Bawany Traders Official

Bawany Traders Official is a modern Laravel-powered e-commerce storefront & admin management platform specializing in Smart Watches, Home & Kitchen Accessories, Kids Accessories.

## Product Categories
- **Smart Watches:** Smartwatches, fitness bands, and wearable smart accessories.
- **Home Accessories:** Home decor, utility items, and living space essentials.
- **Kitchen Accessories:** Kitchen gadgets, tools, storage solutions, and cooking accessories.
- **Bathroom Categories:** Bathroom organizers, bath accessories, and sanitation items.
- **Kids Accessories:** Toys, learning accessories, and kids' daily lifestyle items.

## System Features
- **Storefront Navigation:** Responsive catalog browsing, collection filtering, wishlist management, shopping cart, and live order tracking.
- **Checkout & Payments:** Cash on Delivery (COD), Easypaisa, JazzCash, and Bank Transfer with automated order invoice generation (PDF / Print).
- **Admin Dashboard:** Comprehensive product management, category configuration, live order tracking, customer administration, coupon management, sales reports, and store settings.

## Environment & Setup
1. Clone repository and install PHP dependencies:
   ```bash
   composer install
   ```
2. Copy environment file and set database credentials:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Run dev server:
   ```bash
   php artisan serve
   ```
