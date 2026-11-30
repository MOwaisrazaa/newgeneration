<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\PaymentMethod;
use App\Services\StoreSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Display the New Generation invoice preview page.
     */
    public function show(Order $order)
    {
        $this->authorizeInvoiceAccess($order);

        $data = $this->buildInvoiceData($order);

        return view('newgeneration.invoice', $data);
    }

    /**
     * Display the New Generation invoice print view (A4 sheet only).
     */
    public function print(Order $order, Request $request)
    {
        if (!$request->hasValidSignature()) {
            $this->authorizeInvoiceAccess($order);
        }

        $data = $this->buildInvoiceData($order);

        return view('newgeneration.invoice-print', $data);
    }

    /**
     * Download the New Generation invoice as a PDF file using headless Chrome.
     */
    public function pdf(Order $order, Request $request)
    {
        $this->authorizeInvoiceAccess($order);

        $data = $this->buildInvoiceData($order, true);
        $invoiceNumber = $data['invoiceNumber'];
        $filename = 'New_Generation_Invoice_' . str_replace(['#', '/'], '', $invoiceNumber) . '.pdf';

        $tmpDirectory = storage_path('app/tmp');
        if (!file_exists($tmpDirectory)) {
            @mkdir($tmpDirectory, 0755, true);
        }

        $fontsDirectory = storage_path('fonts');
        if (!file_exists($fontsDirectory)) {
            @mkdir($fontsDirectory, 0755, true);
        }

        $timestamp = microtime(true);
        $pdfPath = $tmpDirectory . '/invoice_' . $order->id . '_' . $timestamp . '.pdf';
        $htmlPath = $tmpDirectory . '/invoice_' . $order->id . '_' . $timestamp . '.html';
        $scriptPath = base_path('scripts/generate-invoice-pdf.mjs');

        // Render HTML file directly to avoid single-threaded PHP web server loopback deadlock
        file_put_contents($htmlPath, view('newgeneration.invoice-print', $data)->render());

        $command = sprintf('node %s %s %s 2>&1', escapeshellarg($scriptPath), escapeshellarg($htmlPath), escapeshellarg($pdfPath));
        exec($command, $output, $returnCode);

        @unlink($htmlPath);

        if ($returnCode === 0 && file_exists($pdfPath)) {
            return response()->download($pdfPath, $filename)->deleteFileAfterSend(true);
        }

        // Fallback to DomPDF if headless Chrome fails
        $pdf = Pdf::loadView('newgeneration.invoice-print', $data)
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'fontDir' => $fontsDirectory,
                'fontCache' => $fontsDirectory,
                'tempDir' => $tmpDirectory,
                'chroot' => realpath(base_path()),
            ]);

        return $pdf->download($filename);
    }

    /**
     * Check if current user is authorized to view/download this order invoice.
     */
    private function authorizeInvoiceAccess(Order $order): void
    {
        $user = Auth::user();

        // 1. Admin override
        if ($user && ($user->role === 'admin' || !empty($user->is_admin))) {
            return;
        }

        // 2. Customer ownership for logged-in users
        if ($user && (int) $order->user_id === (int) $user->id) {
            return;
        }

        // 3. Email match (billing email matches logged-in user email)
        $billingData = json_decode($order->billing_address ?? '{}', true) ?: [];
        $billingEmail = strtolower(trim($billingData['email'] ?? ''));
        $userEmail = strtolower(trim($user->email ?? ''));

        if ($userEmail && $billingEmail && $userEmail === $billingEmail) {
            return;
        }

        // 4. Session match for guest checkout & recent checkout sessions
        $authorizedSessionOrderIds = array_filter([
            session('recent_checkout_order_id'),
            session('last_order_id'),
            session('recent_order_id'),
            session('guest_order_id'),
            session('order_id'),
        ]);

        if (in_array((int) $order->id, array_map('intval', $authorizedSessionOrderIds), true)) {
            return;
        }

        abort(403, 'Unauthorized access to this order invoice.');
    }

    /**
     * Build invoice data context array.
     */
    private function buildInvoiceData(Order $order, bool $isPdf = false): array
    {
        $year = optional($order->created_at)->format('Y') ?? now()->format('Y');
        $invoiceNumber = sprintf('#BWT-INV-%s-%06d', $year, $order->id);
        $orderId = sprintf('BWT-%s-%05d', $year, $order->id);
        $invoiceDate = optional($order->created_at)->format('F j, Y') ?? now()->format('F j, Y');
        $orderDateTime = optional($order->created_at)->format('M j, Y g:i A') ?? now()->format('M j, Y g:i A');

        // Store Settings
        $rawStoreName = StoreSettingsService::get('public_store_name', StoreSettingsService::get('legal_business_name', 'NEW GENERATION'));
        $storeName = $rawStoreName ?: 'NEW GENERATION';
        $storeTagline = StoreSettingsService::get('store_tagline', 'Quality You Can Trust');
        $storeAddress = StoreSettingsService::getFormattedAddress();
        $storePhone = StoreSettingsService::get('primary_phone', '0314-0270274');
        $storeEmail = StoreSettingsService::get('support_email', 'info@bawanytraders.pk');
        $storeWebsite = 'www.bawanytraders.pk';

        $storeLogo = StoreSettingsService::get('store_logo', 'bawanytraders/assets/logo.png');

        $termsText = StoreSettingsService::get('invoice_terms', "Prices include applicable taxes where relevant.\nThis is a computer-generated invoice.\nNo signature is required.\nFor any queries, contact our support team.");
        $termsList = array_filter(array_map('trim', explode("\n", $termsText)));

        $signatureImage = StoreSettingsService::get('authorized_signature');

        // Customer Details
        $billingData = json_decode($order->billing_address ?? '{}', true) ?: [];
        $custFirstName = $billingData['first_name'] ?? '';
        $custLastName = $billingData['last_name'] ?? '';
        $custFullName = trim($custFirstName . ' ' . $custLastName) ?: ($order->user->name ?? 'Valued Customer');
        $custEmail = $billingData['email'] ?? ($order->user->email ?? 'customer@example.com');
        $custPhone = $billingData['phone'] ?? ($order->user->phone ?? '+92 321 4567890');

        $streetAddr = $billingData['address'] ?? ($billingData['address_line_1'] ?? '');
        $city = $billingData['city'] ?? 'Lahore';
        $state = $billingData['state'] ?? 'Punjab';
        $country = $billingData['country'] ?? 'Pakistan';
        $postalCode = $billingData['postal_code'] ?? '';

        $fullAddrLines = array_filter([$streetAddr, trim($city . ', ' . $state), trim($country . ($postalCode ? ' ' . $postalCode : ''))]);
        $formattedAddress = implode("\n", $fullAddrLines) ?: 'Lahore, Punjab, Pakistan';

        // Payment Method Label
        $pmModel = PaymentMethod::where('key', $order->payment_method)->first();
        $paymentLabel = $pmModel ? $pmModel->name : match ($order->payment_method) {
            'cash' => 'Cash on Delivery',
            'jazzcash' => 'Jazz Cash',
            'easypaisa' => 'Easypaisa',
            'banktransfer' => 'Bank Transfer',
            default => ucwords(str_replace(['_', '-'], ' ', $order->payment_method ?? 'Cash on Delivery')),
        };

        $shippingMethod = !empty($billingData['delivery_method'])
            ? ucwords(str_replace(['_', '-'], ' ', $billingData['delivery_method']))
            : (($order->shipping_cost > 0) ? 'Standard Delivery' : 'Free Delivery');

        // Order Items
        $cartItems = json_decode($order->cart_items ?? '[]', true) ?: [];
        $items = [];
        $itemCounter = 1;

        if (is_array($cartItems)) {
            foreach ($cartItems as $item) {
                $product = isset($item['course_id']) ? Product::find($item['course_id']) : null;
                $name = !empty($item['name']) ? $item['name'] : ($product ? $product->name : 'New Generation Product');
                $price = (float) ($item['price'] ?? ($product ? $product->weekly_price : 0));
                $quantity = (int) ($item['quantity'] ?? 1);
                $lineTotal = $price * $quantity;
                
                $rawImagePath = !empty($item['image_path'])
                    ? $item['image_path']
                    : (!empty($item['image']) ? $item['image'] : ($product->image_path ?? null));

                $imageSrc = $this->resolveInvoiceImageSrc($rawImagePath, $isPdf);

                $options = [];
                if (!empty($item['variation'])) $options[] = $item['variation'];
                if (!empty($item['color'])) $options[] = 'Color: ' . $item['color'];
                if (!empty($item['size'])) $options[] = 'Size: ' . $item['size'];

                $items[] = [
                    'sn' => $itemCounter++,
                    'name' => $name,
                    'options' => implode(' | ', $options),
                    'price' => $price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                    'image' => $imageSrc,
                    'image_local' => $imageSrc,
                ];
            }
        }

        // Financial Totals
        $subtotal = (float) ($order->total ?? 0);
        $discount = (float) ($order->discount ?? 0);
        $finalTotal = (float) ($order->final_total ?? $order->total ?? 0);
        $shippingCost = (float) ($order->shipping_cost ?? ($billingData['shipping_cost'] ?? max(0, $finalTotal - ($subtotal - $discount))));
        $tax = (float) ($order->tax ?? 0);
        $couponCode = $order->coupon_code ?? null;

        // Dynamic QR Code Data & SVG Generator
        $trackingUrl = route('bawany.track-order', array_filter(['order_number' => $orderId, 'email' => $custEmail]));
        $qrCodeSvg = $this->generateQrCodeSvg($trackingUrl);

        return [
            'order' => $order,
            'invoiceNumber' => $invoiceNumber,
            'invoiceDate' => $invoiceDate,
            'orderId' => $orderId,
            'orderDateTime' => $orderDateTime,
            'storeName' => $storeName,
            'storeTagline' => $storeTagline,
            'storeAddress' => $storeAddress,
            'storePhone' => $storePhone,
            'storeEmail' => $storeEmail,
            'storeWebsite' => $storeWebsite,
            'storeLogo' => $this->resolveInvoiceImageSrc(StoreSettingsService::get('store_logo', 'bawanytraders/images/logo.png'), $isPdf),
            'storeLogoLocal' => file_exists(public_path('bawanytraders/images/logo.png')) ? public_path('bawanytraders/images/logo.png') : public_path('bawanytraders/assets/logo.png'),
            'termsList' => $termsList,
            'signatureImage' => $signatureImage ? $this->resolveInvoiceImageSrc($signatureImage, $isPdf) : null,
            'signatureImageLocal' => $signatureImage ? (file_exists(public_path($signatureImage)) ? public_path($signatureImage) : null) : null,
            'custFullName' => $custFullName,
            'custEmail' => $custEmail,
            'custPhone' => $custPhone,
            'formattedAddress' => $formattedAddress,
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'paymentLabel' => $paymentLabel,
            'shippingMethod' => $shippingMethod,
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'couponCode' => $couponCode,
            'shippingCost' => $shippingCost,
            'tax' => $tax,
            'finalTotal' => $finalTotal,
            'trackingUrl' => $trackingUrl,
            'qrCodeSvg' => $qrCodeSvg,
            'isPdf' => $isPdf,
        ];
    }

    /**
     * Generate inline SVG QR code for Dompdf and web rendering without GD dependencies.
     */
    private function generateQrCodeSvg(string $url): string
    {
        $svgUrl = 'https://quickchart.io/qr?text=' . urlencode($url) . '&size=100&format=svg';
        $svgContent = @file_get_contents($svgUrl);
        if ($svgContent && str_contains($svgContent, '<svg')) {
            $svgContent = preg_replace('/<\?xml[^>]*\?>/i', '', $svgContent);
            return trim($svgContent);
        }

        return '<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
            <rect width="60" height="60" fill="#f8fafc" stroke="#cbd5e1" rx="6"/>
            <rect x="6" y="6" width="18" height="18" fill="#0d9488"/>
            <rect x="10" y="10" width="10" height="10" fill="#ffffff"/>
            <rect x="12" y="12" width="6" height="6" fill="#0d9488"/>
            <rect x="36" y="6" width="18" height="18" fill="#0d9488"/>
            <rect x="40" y="10" width="10" height="10" fill="#ffffff"/>
            <rect x="42" y="12" width="6" height="6" fill="#0d9488"/>
            <rect x="6" y="36" width="18" height="18" fill="#0d9488"/>
            <rect x="10" y="40" width="10" height="10" fill="#ffffff"/>
            <rect x="12" y="42" width="6" height="6" fill="#0d9488"/>
            <rect x="28" y="28" width="8" height="8" fill="#0d9488"/>
            <rect x="38" y="38" width="14" height="14" fill="#0d9488"/>
        </svg>';
    }

    /**
     * Resolve a product or logo image path for web browser asset URL vs PDF Data URI.
     */
    private function resolveInvoiceImageSrc(?string $imagePath, bool $isPdf = false): string
    {
        $defaultFallbackPath = 'bawanytraders/images/logo.png';
        if (empty($imagePath) || !is_string($imagePath)) {
            $imagePath = $defaultFallbackPath;
        }

        $cleanPath = trim($imagePath);

        // If a full HTTP/HTTPS URL was passed, extract the URL path component for local resolution
        if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://')) {
            $parsedPath = parse_url($cleanPath, PHP_URL_PATH);
            $cleanPath = $parsedPath ? $parsedPath : $cleanPath;
        }

        $cleanPath = ltrim(trim($cleanPath), '/');

        // For Web Browser ($isPdf = false): return direct public web asset URL
        if (!$isPdf) {
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
            if (str_starts_with($cleanPath, 'storage/')) {
                $stripped = str_replace('storage/', '', $cleanPath);
                if (file_exists(storage_path('app/public/' . $stripped))) {
                    return asset($cleanPath);
                }
            }
            if (file_exists(storage_path('app/public/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }
            return str_starts_with($imagePath, 'http') ? $imagePath : asset($cleanPath);
        }

        // For PDF ($isPdf = true): resolve local filesystem path & output Base64 Data URI
        $localPath = null;
        $candidates = [
            public_path($cleanPath),
            storage_path('app/public/' . $cleanPath),
            storage_path('app/' . $cleanPath),
            base_path($cleanPath),
        ];

        if (str_starts_with($cleanPath, 'storage/')) {
            $stripped = str_replace('storage/', '', $cleanPath);
            $candidates[] = storage_path('app/public/' . $stripped);
            $candidates[] = public_path($stripped);
            $candidates[] = storage_path('app/' . $stripped);
        }

        foreach ($candidates as $cand) {
            if (file_exists($cand) && is_file($cand)) {
                $localPath = $cand;
                break;
            }
        }

        // Fallback to default logo if specified file does not exist locally
        if (!$localPath && $cleanPath !== $defaultFallbackPath) {
            $logoCandidate = public_path($defaultFallbackPath);
            if (file_exists($logoCandidate) && is_file($logoCandidate)) {
                $localPath = $logoCandidate;
            }
        }

        if ($localPath && file_exists($localPath)) {
            try {
                $fileContent = @file_get_contents($localPath);
                if ($fileContent !== false && strlen($fileContent) > 0) {
                    $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));

                    $mime = match ($ext) {
                        'png' => 'image/png',
                        'jpg', 'jpeg' => 'image/jpeg',
                        'webp' => 'image/webp',
                        'gif' => 'image/gif',
                        'svg' => 'image/svg+xml',
                        default => 'image/png',
                    };
                    return 'data:' . $mime . ';base64,' . base64_encode($fileContent);
                }
            } catch (\Throwable $e) {}
        }

        // Inline SVG placeholder fallback for PDF if file missing
        return 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44"><rect width="44" height="44" fill="#f1f5f9" rx="6"/><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#94a3b8" font-size="9" font-family="sans-serif">IMAGE</text></svg>');
    }
}
