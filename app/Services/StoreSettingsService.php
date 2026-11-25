<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\FooterSetting;
use Illuminate\Support\Facades\Cache;

class StoreSettingsService
{
    protected static ?array $cachedSettings = null;

    /**
     * Central default values for all Bawany Traders store settings.
     */
    public static function defaults(): array
    {
        return [
            // General
            'store_name' => 'BAWANY TRADERS OFFICIAL',
            'store_email' => 'info@bawanytradersofficial.com',
            'store_phone' => '0314-0270274',
            'store_currency' => 'PKR',
            'store_timezone' => 'Asia/Karachi',
            'date_format' => 'F d, Y',
            'time_format' => '12h',
            'items_per_page' => '20',

            // Store Information - Business Details
            'public_store_name' => 'BAWANY TRADERS OFFICIAL',
            'legal_business_name' => 'Bawany Traders Official',
            'short_store_description' => 'Your trusted destination for premium baby care products, battery-operated ride-on bikes & electric cars.',
            'detailed_business_description' => 'Bawany Traders Official provides high-quality baby care items, ride-on bikes, electric cars, and smart accessories across Pakistan.',
            'support_email' => 'info@bawanytradersofficial.com',
            'sales_email' => 'info@bawanytradersofficial.com',
            'primary_phone' => '0314-0270274',
            'secondary_phone' => '0314-0270274',
            'whatsapp_number' => '0314-0270274',

            // Address
            'address_line_1' => 'Main Market',
            'address_line_2' => 'Commercial Area',
            'city' => 'Karachi',
            'state' => 'Sindh',
            'country' => 'Pakistan',
            'postal_code' => '75500',
            'google_maps_url' => 'https://maps.google.com',
            'google_maps_embed_url' => '',

            // Business Hours
            'business_hours_mon_sat_open' => '10:00 AM',
            'business_hours_mon_sat_close' => '09:00 PM',
            'business_hours_sunday_status' => 'closed',
            'business_hours_sunday_open' => '11:00 AM',
            'business_hours_sunday_close' => '06:00 PM',
            'business_hours_custom_text' => "Monday - Saturday: 10:00 AM - 9:00 PM\nSunday: Closed",

            // Store Branding
            'store_logo' => 'bawanytraders/images/logo.png',
            'store_logo_light' => '',
            'store_logo_dark' => '',
            'store_favicon' => 'bawanytraders/images/logo.png',
            'footer_logo' => '',
            'store_tagline' => 'Premium & Smart Accessories',
            'store_website_url' => 'www.bawanytradersofficial.com',
            'invoice_terms' => "Prices include applicable taxes where relevant.\nThis is a computer-generated invoice.\nNo signature is required.\nFor any queries, contact our support team.",
            'authorized_signature' => '',

            // Header Settings
            'topbar_announcement_text' => 'JOIN OUR COMMUNITY GROUP TODAY - SEND YOUR NAME, CITY & AREA TO 0314-0270274',
            'topbar_free_shipping_text' => 'JOIN OUR COMMUNITY GROUP TODAY - SEND YOUR NAME, CITY & AREA TO 0314-0270274',
            'topbar_quality_text' => '100% Genuine & Premium Quality',
            'topbar_support_text' => '',
            'header_support_phone' => '0314-0270274',
            'track_order_btn_label' => 'Track Order',
            'header_search_placeholder' => 'Search for products, brands and more...',
            'show_top_info_bar' => '1',
            'show_header_social_icons' => '1',

            // Footer Settings
            'footer_description' => 'Your trusted destination for the latest gadgets, electronics & smart accessories in Pakistan.',
            'footer_phone' => '',
            'footer_email' => '',
            'footer_address' => '',
            'footer_business_hours' => '',
            'copyright_text' => 'All Rights Reserved.',
            'copyright_name' => 'BAWANY TRADERS OFFICIAL',
            'newsletter_heading' => 'Subscribe to Newsletter',
            'newsletter_description' => 'Subscribe to get updates on new arrivals, exclusive deals & offers.',
            'newsletter_button_label' => 'Subscribe',
            'show_payment_logos' => '1',

            // Social Media
            'facebook_url' => 'https://facebook.com/bawanytradersofficial',
            'facebook_enabled' => '1',
            'instagram_url' => 'https://instagram.com/bawanytradersofficial',
            'instagram_enabled' => '1',
            'youtube_url' => 'https://youtube.com',
            'youtube_enabled' => '1',
            'tiktok_url' => 'https://tiktok.com',
            'tiktok_enabled' => '1',
            'whatsapp_url' => 'https://wa.me/923140270274',
            'whatsapp_enabled' => '1',
            'twitter_url' => '',
            'twitter_enabled' => '0',
            'linkedin_url' => '',
            'linkedin_enabled' => '0',

            // Shipping Information
            'shipping_flat_rate' => '250',
            'shipping_free_threshold' => '5000',
            'shipping_estimate_days' => '2-4 Working Days',
            'shipping_coverage_text' => 'We deliver across all major cities and regions in Pakistan.',
            'courier_support_phone' => '0314-0270274',

            // Tax & Appearance
            'tax_rate_percent' => '0',
            'tax_pricing_mode' => 'exclusive',
            'theme' => 'light',
            'primary_color' => 'teal',
        ];
    }

    /**
     * Normalize multiline string values by converting literal entity representations
     * and line endings into standard Unix line breaks (\n).
     */
    public static function normalizeValue($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $value = preg_replace('/&(?:amp;)?#(?:13|0*13|x0*d);?/i', '', $value);
        $value = preg_replace('/&(?:amp;)?#(?:10|0*10|x0*a);?/i', "\n", $value);
        $value = str_replace(["\r\n", "\r"], "\n", $value);

        // Normalize legacy encoded HTML entities (e.g. &#38;, &amp;, &#39;) into canonical plain text
        while (is_string($value) && preg_match('/&(?:#\d+|#[xX][0-9a-fA-F]+|[a-zA-Z]+);/', $value)) {
            $prev = $value;
            $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($prev === $value) {
                break;
            }
        }

        return $value;
    }

    /**
     * Ensure database settings table exists.
     */
    public static function ensureTableExists(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                \Illuminate\Support\Facades\Schema::create('settings', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('key')->unique();
                    $table->text('value')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Ignore if permissions limited or concurrently created
        }
    }

    /**
     * Fetch all settings using a single cached query per request.
     */
    public static function all(): array
    {
        if (self::$cachedSettings !== null) {
            return self::$cachedSettings;
        }

        self::$cachedSettings = Cache::remember('store_settings_cache_v3', 3600, function () {
            $defaults = self::defaults();
            try {
                self::ensureTableExists();
                $dbSettings = Setting::all()->pluck('value', 'key')->toArray();
                foreach ($dbSettings as $k => $v) {
                    $decoded = json_decode($v, true);
                    $val = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $v;
                    $dbSettings[$k] = is_string($val) ? self::normalizeValue($val) : $val;
                }
                $merged = array_merge($defaults, $dbSettings);
                foreach ($merged as $mk => $mv) {
                    if (is_string($mv)) {
                        $merged[$mk] = self::normalizeValue($mv);
                    }
                }
                return $merged;
            } catch (\Throwable $e) {
                return $defaults;
            }
        });

        return self::$cachedSettings;
    }

    /**
     * Retrieve a setting value by key with safe fallback.
     */
    public static function get(string $key, $default = null)
    {
        $all = self::all();
        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return is_string($all[$key]) ? self::normalizeValue($all[$key]) : $all[$key];
        }

        if ($default !== null) {
            return is_string($default) ? self::normalizeValue($default) : $default;
        }

        $defaults = self::defaults();
        $fallback = $defaults[$key] ?? null;
        return is_string($fallback) ? self::normalizeValue($fallback) : $fallback;
    }

    /**
     * Persist a setting value in database and flush cache.
     */
    public static function set(string $key, $value): void
    {
        self::ensureTableExists();
        $normalized = is_string($value) ? self::normalizeValue($value) : $value;
        Setting::set($key, $normalized);
        self::clearCache();
        self::syncFooterSetting();
    }

    /**
     * Persist multiple setting key-values in database and flush cache.
     */
    public static function setMultiple(array $settings): void
    {
        self::ensureTableExists();
        foreach ($settings as $key => $value) {
            $normalized = is_string($value) ? self::normalizeValue($value) : $value;
            Setting::set($key, $normalized);
        }
        self::clearCache();
        self::syncFooterSetting();
    }

    /**
     * Clear and refresh the settings cache.
     */
    public static function clearCache(): void
    {
        self::$cachedSettings = null;
        Cache::forget('store_settings_cache_v3');
    }

    /**
     * Get single formatted store address string.
     */
    public static function getFormattedAddress(): string
    {
        $customAddr = self::get('footer_address');
        if ($customAddr && trim($customAddr) !== '') {
            return $customAddr;
        }

        $addrParts = array_filter([
            self::get('address_line_1'),
            self::get('address_line_2'),
            self::get('city'),
            self::get('state'),
            self::get('country'),
        ]);
        return implode(', ', $addrParts) ?: 'Shop # F-6, Central Mall, Saddar, Karachi, Pakistan.';
    }

    /**
     * Get business hours string.
     */
    public static function getBusinessHours(): string
    {
        $customHours = self::get('business_hours_custom_text');
        if ($customHours && trim($customHours) !== '') {
            return $customHours;
        }

        $footerHours = self::get('footer_business_hours');
        if ($footerHours && trim($footerHours) !== '') {
            return $footerHours;
        }

        $monSatOpen = self::get('business_hours_mon_sat_open', '10:00 AM');
        $monSatClose = self::get('business_hours_mon_sat_close', '08:00 PM');
        $sunStatus = self::get('business_hours_sunday_status', 'closed');

        if ($sunStatus === 'open') {
            $sunOpen = self::get('business_hours_sunday_open', '11:00 AM - 06:00 PM');
            return "Mon - Sat ({$monSatOpen} - {$monSatClose}), Sun ({$sunOpen})";
        }

        return "Mon - Sat ({$monSatOpen} - {$monSatClose})";
    }

    /**
     * Get WhatsApp normalized direct chat URL.
     */
    public static function getWhatsAppUrl(): string
    {
        $raw = self::get('whatsapp_number') ?: (self::get('whatsapp_url') ?: self::get('primary_phone'));
        if (!$raw || trim($raw) === '') {
            return '';
        }

        $raw = trim($raw);
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '0')) {
            $digits = '92' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    /**
     * Get formatted WhatsApp display number.
     */
    public static function getWhatsAppDisplayNumber(): string
    {
        $rawNum = self::get('whatsapp_number');
        if ($rawNum && trim($rawNum) !== '') {
            return trim($rawNum);
        }

        $rawUrl = self::get('whatsapp_url');
        if ($rawUrl && preg_match('/wa\.me\/(\d+)/', $rawUrl, $matches)) {
            $num = $matches[1];
            if (str_starts_with($num, '92') && strlen($num) === 12) {
                return '0' . substr($num, 2, 3) . '-' . substr($num, 5);
            }
            return '+' . $num;
        }

        return self::get('primary_phone', self::get('store_phone', '0311-2678863'));
    }

    /**
     * Synchronize legacy FooterSetting model table for full backward compatibility.
     */
    public static function syncFooterSetting(): void
    {
        try {
            $footer = FooterSetting::firstOrCreate([]);
            $phone = self::get('footer_phone') ?: (self::get('primary_phone') ?: self::get('store_phone', '0314-0270274'));
            $email = self::get('footer_email') ?: (self::get('support_email') ?: self::get('store_email', 'info@bawanytradersofficial.com'));
            
            $addrParts = array_filter([
                self::get('address_line_1'),
                self::get('address_line_2'),
                self::get('city'),
                self::get('state'),
                self::get('country')
            ]);
            $addr = self::get('footer_address') ?: implode(', ', $addrParts);

            $footer->update([
                'brand_name' => self::get('public_store_name', self::get('store_name', 'BAWANY TRADERS OFFICIAL')),
                'brand_tagline' => self::get('store_tagline', 'Premium & Smart Accessories'),
                'brand_description' => self::get('footer_description', self::get('short_store_description')),
                'facebook_url' => (self::get('facebook_enabled') == '1' && self::get('facebook_url')) ? self::get('facebook_url') : null,
                'instagram_url' => (self::get('instagram_enabled') == '1' && self::get('instagram_url')) ? self::get('instagram_url') : null,
                'tiktok_url' => (self::get('tiktok_enabled') == '1' && self::get('tiktok_url')) ? self::get('tiktok_url') : null,
                'youtube_url' => (self::get('youtube_enabled') == '1' && self::get('youtube_url')) ? self::get('youtube_url') : null,
                'linkedin_url' => (self::get('linkedin_enabled') == '1' && self::get('linkedin_url')) ? self::get('linkedin_url') : null,
                'address' => $addr,
                'email' => $email,
                'phone' => $phone,
                'copyright_name' => self::get('copyright_name', 'BAWANY TRADERS OFFICIAL'),
                'footer_text' => self::get('copyright_text', 'All Rights Reserved.'),
            ]);
        } catch (\Exception $e) {
            // Ignore during setup
        }
    }
}
