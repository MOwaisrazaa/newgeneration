<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ImportStaticCatalog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bawany:import-static-catalog';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Safely import static New Generation catalog into dynamic Category & Product database tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting New Generation static catalog import...');

        // 1. Categories Data
        $categoriesData = [
            ['name' => 'Smart Watches', 'slug' => 'smart-watches'],
            ['name' => 'Audio / Earbuds', 'slug' => 'audio-earbuds'],
            ['name' => 'Charging & Cables', 'slug' => 'charging-cables'],
            ['name' => 'Smart Home', 'slug' => 'smart-home'],
            ['name' => 'Car Accessories', 'slug' => 'car-accessories'],
        ];

        $categoryMap = [];

        foreach ($categoriesData as $catData) {
            $category = Category::where('slug', $catData['slug'])
                ->orWhere('slug', Str::slug($catData['name']))
                ->orWhere('name', 'like', '%' . $catData['name'] . '%')
                ->first();

            if (!$category) {
                $category = Category::create([
                    'name' => $catData['name'],
                    'slug' => $catData['slug'],
                ]);
                $this->info("Created Category: {$category->name} (ID: {$category->id})");
            } else {
                $category->update([
                    'name' => $catData['name'],
                    'slug' => $catData['slug'],
                ]);
                $this->info("Updated Category: {$category->name} (ID: {$category->id})");
            }

            $categoryMap[$catData['slug']] = $category->id;
            $categoryMap[$catData['name']] = $category->id;
        }

        // 2. Products Data
        $productsData = [
            [
                'id' => 'galaxywatch',
                'name' => 'Samsung Galaxy Watch 6 Classic 47mm',
                'slug' => 'samsung-galaxy-watch-6-classic-47mm',
                'category_slug' => 'smart-watches',
                'price' => 60000,
                'sale_price' => 50999,
                'image_path' => 'bawanytraders/images/prod-galaxywatch.png',
                'sku' => 'BT-SG6C47',
                'brief' => 'Experience the timeless styling of a rotating bezel paired with Samsung\'s most advanced health monitoring features, long battery life, and vibrant AMOLED display.',
                'description' => '<p>The Samsung Galaxy Watch 6 Classic features a sleek, iconic rotating bezel that makes navigation intuitive and fast. Its premium stainless steel body housing is designed to withstand daily wear while looking professional.</p><p>With advanced sleep tracking, personalized heart rate zones, and body composition analysis, it is more than just a watch—it\'s a comprehensive wellness companion. Enjoy seamless connectivity with your Galaxy smartphone, custom watch faces, and days of power on a single charge.</p>',
                'colors' => ['#0B1325', '#E2E8F0'],
                'is_featured' => 1,
            ],
            [
                'id' => 'airpods',
                'name' => 'Apple AirPods Pro 2nd Generation (USB-C)',
                'slug' => 'apple-airpods-pro-2nd-generation-usb-c',
                'category_slug' => 'audio-earbuds',
                'price' => 49999,
                'sale_price' => 39999,
                'image_path' => 'bawanytraders/images/prod-airpods.png',
                'sku' => 'BT-AP2USBC',
                'brief' => 'Re-engineered for richer audio, next-level Active Noise Cancellation, and Adaptive Audio. Equipped with the H2 chip and a USB-C charging MagSafe case.',
                'description' => '<p>Apple AirPods Pro 2nd Gen features double the noise cancellation of their predecessor, allowing you to focus on your music or podcasts in noisy environments. The H2 chip delivers advanced audio performance, custom-engineered drivers, and low-distortion sound.</p><p>Equipped with touch control, you can adjust volume with a swipe, play/pause music, or switch between noise cancellation modes. Includes four sizes of silicone tips for a perfect acoustic seal and customizable comfort.</p>',
                'colors' => ['#FFFFFF'],
                'is_featured' => 1,
            ],
            [
                'id' => 'sony',
                'name' => 'Sony WF-1000XM5 Wireless Earbuds',
                'slug' => 'sony-wf-1000xm5-wireless-earbuds',
                'category_slug' => 'audio-earbuds',
                'price' => 44999,
                'sale_price' => 36999,
                'image_path' => 'bawanytraders/images/prod-sony.png',
                'sku' => 'BT-WF1000XM5',
                'brief' => 'Sony\'s best-ever noise cancelling earbuds, featuring three microphones on each earbud, dynamic sound quality, and ultra-clear call clarity.',
                'description' => '<p>The WF-1000XM5 earbuds reduce external noise over a wide bandwidth, from low to high frequencies. They contain two proprietary processors, the Integrated Processor V2 and High-Definition Noise Cancelling Processor QN2e, for exceptional performance.</p><p>With support for High-Resolution Audio Wireless and LDAC, you can listen to premium sound quality. The ergonomic design ensures a secure, comfortable fit for hours of continuous listening.</p>',
                'colors' => ['#0F0F0F', '#F5F5DC'],
                'is_featured' => 1,
            ],
            [
                'id' => 'anker',
                'name' => 'Anker 737 Power Bank (PowerCore 24K)',
                'slug' => 'anker-737-power-bank-powercore-24k',
                'category_slug' => 'charging-cables',
                'price' => 29999,
                'sale_price' => 23499,
                'image_path' => 'bawanytraders/images/prod-anker.png',
                'sku' => 'BT-A73724K',
                'brief' => 'Ultra-high capacity 24,000mAh portable charger with 140W fast-charging capabilities, dynamic smart display, and active protection.',
                'description' => '<p>Equipped with Power Delivery 3.1 and bi-directional technology, the Anker 737 lets you charge your devices or recharge the power bank at a blazing fast 140W speed. It features a digital screen that displays input/output power, estimated recharge time, and battery health.</p><p>The massive 24,000mAh capacity provides multiple charges for smartphones, tablets, and even laptops, making it the perfect travel accessory.</p>',
                'colors' => ['#1C2833'],
                'is_featured' => 1,
            ],
            [
                'id' => 'baseuscable',
                'name' => 'Baseus 100W USB-C to Lightning Cable (1m)',
                'slug' => 'baseus-100w-usb-c-to-lightning-cable-1m',
                'category_slug' => 'charging-cables',
                'price' => 2499,
                'sale_price' => 1999,
                'image_path' => 'bawanytraders/images/cat-charging.png',
                'sku' => 'BT-B100W1M',
                'brief' => 'Ultra-durable, premium nylon braided 100W high-speed charging and sync cable with a smart power display chip.',
                'description' => '<p>The Baseus 100W cable provides safe high-speed power delivery for your laptops, tablets, and flagship smartphones. Its durable nylon braid construction prevents tangles and offers tested resistance to over 10,000 bends.</p><p>Built-in smart chips dynamically monitor charging power and adjust current to protect your device battery health.</p>',
                'colors' => ['#000000', '#FFFFFF', '#1B4F72'],
                'is_featured' => 0,
            ],
            [
                'id' => 'jblspeaker',
                'name' => 'JBL Flip 6 Portable Bluetooth Speaker',
                'slug' => 'jbl-flip-6-portable-bluetooth-speaker',
                'category_slug' => 'audio-earbuds',
                'price' => 24999,
                'sale_price' => 20999,
                'image_path' => 'bawanytraders/images/cat-audio.png',
                'sku' => 'BT-JBLF6',
                'brief' => 'Powerful, loud sound with deep bass. IP67 waterproof and dustproof design, with up to 12 hours of playtime.',
                'description' => '<p>The JBL Flip 6 is engineered to deliver loud, crystal clear, powerful sound. Its 2-way speaker system features an optimized racetrack-shaped driver, a separate tweeter, and dual pumping bass radiators.</p><p>Easily link multiple speakers using PartyBoost, and stream wirelessly from your phone or tablet. Its rugged design ensures it is ready for pool parties, beach trips, and outdoor adventures.</p>',
                'colors' => ['#1B2631', '#922B21', '#1E8449'],
                'is_featured' => 0,
            ],
            [
                'id' => 'xiaomicamera',
                'name' => 'Xiaomi Smart Camera C300 1080p',
                'slug' => 'xiaomi-smart-camera-c300-1080p',
                'category_slug' => 'smart-home',
                'price' => 6999,
                'sale_price' => 5699,
                'image_path' => 'bawanytraders/images/cat-smarthome.png',
                'sku' => 'BT-XSC300',
                'brief' => '360-degree pan-tilt-zoom home security camera with 1296p 2K resolution, AI human detection, and enhanced night vision.',
                'description' => '<p>The Xiaomi Smart Camera C300 uses ultra-clear HD technology to capture detailed images. Enjoy an upgraded visual experience with fully upgraded 2K ultra-clear HD technology.</p><p>It features a dual-motor pan-tilt-zoom design, with a 360° horizontal viewing angle and 108.5° vertical viewing angle, leaving zero blind spots. Support two-way voice calls in real time so you can chat with family whenever you want.</p>',
                'colors' => ['#FFFFFF'],
                'is_featured' => 0,
            ],
            [
                'id' => 'sonyheadphones',
                'name' => 'Sony WH-CH720N Wireless Headphones',
                'slug' => 'sony-wh-ch720n-wireless-headphones',
                'category_slug' => 'audio-earbuds',
                'price' => 24999,
                'sale_price' => 19799,
                'image_path' => 'bawanytraders/images/cat-audio.png',
                'sku' => 'BT-WHCH720N',
                'brief' => 'Lightweight wireless over-ear noise cancelling headphones, featuring dual noise sensor technology and up to 35 hours battery life.',
                'description' => '<p>Enjoy comfort all day without the noise. With Dual Noise Sensor technology and the Integrated Processor V1, the WH-CH720N delivers Sony\'s lightweight ANC experience.</p><p>Its ergonomic design weighs only 192g, making it comfortable to wear for long listening sessions. Features precise voice pickup technology and wind noise reduction for crystal clear calls.</p>',
                'colors' => ['#0F0F0F', '#1F3A60'],
                'is_featured' => 0,
            ],
            [
                'id' => 'ugreenstand',
                'name' => 'UGREEN Adjustable Phone Stand',
                'slug' => 'ugreen-adjustable-phone-stand',
                'category_slug' => 'smart-home',
                'price' => 1759,
                'sale_price' => 1549,
                'image_path' => 'bawanytraders/images/cat-smarthome.png',
                'sku' => 'BT-UGAPS',
                'brief' => 'Multi-angle adjustable aluminum desktop stand for smartphones and mini tablets, featuring a fully foldable design.',
                'description' => '<p>This premium aluminum alloy phone stand provides stable support for your mobile devices while you watch videos, make video calls, or study. Non-slip silicone pads on the cradle and bottom protect your phone and table from scratches.</p><p>Foldable and compact, it fits easily into a pocket or bag, making it a perfect desk accessory on the go.</p>',
                'colors' => ['#2C3E50', '#7F8C8D'],
                'is_featured' => 0,
            ],
            [
                'id' => 'ankercarcharger',
                'name' => 'Anker PowerDrive III Car Charger 36W',
                'slug' => 'anker-powerdrive-iii-car-charger-36w',
                'category_slug' => 'car-accessories',
                'price' => 2499,
                'sale_price' => 1999,
                'image_path' => 'bawanytraders/images/cat-car.png',
                'sku' => 'BT-APD336',
                'brief' => 'Dual-port USB-C fast car charger featuring PowerIQ 3.0 technology for rapid charging on road trips.',
                'description' => '<p>PowerDrive III features dual 18W USB-C ports to charge two devices at high speed simultaneously. Our exclusive PowerIQ 3.0 technology delivers optimized high-speed charging to almost any mobile device.</p><p>Built with our MultiProtect safety system, it ensures complete protection for you and your car\'s electrical systems.</p>',
                'colors' => ['#1B2631'],
                'is_featured' => 0,
            ],
            [
                'id' => 'logitechmouse',
                'name' => 'Logitech M331 Silent Wireless Mouse',
                'slug' => 'logitech-m331-silent-wireless-mouse',
                'category_slug' => 'smart-home',
                'price' => 2699,
                'sale_price' => 2199,
                'image_path' => 'bawanytraders/images/cat-smarthome.png',
                'sku' => 'BT-LM331',
                'brief' => 'Enjoy the sound of silence. Comfortable contoured wireless mouse featuring over 90% noise reduction on clicks.',
                'description' => '<p>The Logitech M331 Silent Plus provides advanced clicking comfort with quiet clicks. It offers over 90% noise reduction on the click sound while maintaining the same click feel.</p><p>Features a 24-month battery life with auto-sleep power management, a reliable 10-meter wireless connection, and advanced optical tracking for precise movements on almost any surface.</p>',
                'colors' => ['#0F0F0F', '#922B21', '#1B4F72'],
                'is_featured' => 0,
            ],
        ];

        foreach ($productsData as $pData) {
            $catId = $categoryMap[$pData['category_slug']] ?? null;

            $product = Product::where('sku', $pData['sku'])
                ->orWhere('slug', $pData['slug'])
                ->orWhere('slug', $pData['id'])
                ->first();

            $attributes = [
                'name' => $pData['name'],
                'slug' => $pData['slug'],
                'sku' => $pData['sku'],
                'description' => $pData['brief'],
                'long_description' => $pData['description'],
                'weekly_price' => $pData['price'],
                'sale_price' => $pData['sale_price'],
                'monthly_price' => $pData['sale_price'] ?? 0,
                'image_path' => $pData['image_path'],
                'category_id' => $catId,
                'stock' => 50,
                'low_stock_threshold' => 5,
                'status' => 'active',
                'is_featured' => $pData['is_featured'],
                'is_free' => 0,
            ];

            if (!$product) {
                $product = Product::create($attributes);
                $this->info("Created Product: {$product->name} (SKU: {$product->sku}, Price: Rs. {$product->weekly_price})");
            } else {
                $product->update($attributes);
                $this->info("Updated Product: {$product->name} (SKU: {$product->sku}, Price: Rs. {$product->weekly_price})");
            }

            if (!empty($pData['colors'])) {
                $product->colors = $pData['colors'];
                $product->save();
            }
        }

        $this->info('Static catalog import completed successfully!');
    }
}
