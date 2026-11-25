<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrafficLog;
use App\Models\SearchLog;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class TrafficAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30_days');
        $startDate = Carbon::now()->subDays(30)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        switch ($period) {
            case 'today':
                $startDate = Carbon::now()->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
            case '7_days':
            case '7':
                $startDate = Carbon::now()->subDays(7)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
            case '30_days':
            case '30':
                $startDate = Carbon::now()->subDays(30)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
            case '90_days':
            case '90':
                $startDate = Carbon::now()->subDays(90)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
            case 'this_month':
            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    try {
                        $parsedStart = Carbon::parse($request->start_date)->startOfDay();
                        $parsedEnd = Carbon::parse($request->end_date)->endOfDay();
                        if ($parsedStart->lte($parsedEnd)) {
                            $startDate = $parsedStart;
                            $endDate = $parsedEnd;
                        } else {
                            $period = '30_days';
                        }
                    } catch (\Exception $e) {
                        $period = '30_days';
                    }
                } else {
                    $period = '30_days';
                }
                break;
            default:
                $period = '30_days';
                $startDate = Carbon::now()->subDays(30)->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
        }

        $hasTrafficTable = Schema::hasTable('traffic_logs');
        $hasSearchTable = Schema::hasTable('search_logs');

        // 1. Summary Cards Metrics
        $totalVisits = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])->count() : 0;
        $uniqueVisitors = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])->distinct('ip_address')->count('ip_address') : 0;
        $totalPageViews = $totalVisits;
        $productViews = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->where(function($q) {
                $q->where('url', 'like', '%/product/%')
                  ->orWhere('url', 'like', '%/course/%');
            })->count() : 0;

        // 2. Daily Traffic Chart Data (Visits & Unique Visitors)
        $dailyVisitsRaw = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total_visits'),
                DB::raw('count(distinct ip_address) as unique_visitors')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get() : collect();

        // 3. Top Visited Pages
        $topPages = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->select('url', DB::raw('count(*) as views'), DB::raw('count(distinct ip_address) as unique_views'))
            ->groupBy('url')
            ->orderByDesc('views')
            ->limit(10)
            ->get() : collect();

        // 4. Most Viewed Products
        $mostViewedProducts = collect();
        if ($hasTrafficTable) {
            $productLogUrls = TrafficLog::whereBetween('created_at', [$startDate, $endDate])
                ->where('url', 'like', '%/product/%')
                ->select('url', DB::raw('count(*) as views'))
                ->groupBy('url')
                ->orderByDesc('views')
                ->limit(10)
                ->get();

            foreach ($productLogUrls as $item) {
                $parsedPath = parse_url($item->url, PHP_URL_PATH);
                $slug = basename($parsedPath);
                if ($slug) {
                    $product = Product::where('slug', $slug)->orWhere('id', $slug)->first();
                    if ($product) {
                        $mostViewedProducts->push([
                            'product' => $product,
                            'views' => $item->views,
                            'url' => $item->url,
                        ]);
                    }
                }
            }
        }

        // 5. Traffic Sources Breakdown (Categorizing Referrers)
        $sourcesSummary = [
            'Direct' => 0,
            'Google' => 0,
            'Facebook' => 0,
            'Instagram' => 0,
            'WhatsApp' => 0,
            'Other' => 0,
        ];
        $topReferrersList = collect();

        if ($hasTrafficTable) {
            $referrers = TrafficLog::whereBetween('created_at', [$startDate, $endDate])
                ->select('referer', DB::raw('count(*) as total'))
                ->groupBy('referer')
                ->get();

            $domain = parse_url(config('app.url'), PHP_URL_HOST) ?? '127.0.0.1';

            foreach ($referrers as $ref) {
                $refUrl = $ref->referer;
                if (empty($refUrl)) {
                    $sourcesSummary['Direct'] += $ref->total;
                } else {
                    $host = strtolower(parse_url($refUrl, PHP_URL_HOST) ?? '');
                    if (empty($host) || str_contains($host, $domain) || str_contains($host, 'localhost') || str_contains($host, '127.0.0.1')) {
                        $sourcesSummary['Direct'] += $ref->total;
                    } elseif (str_contains($host, 'google.')) {
                        $sourcesSummary['Google'] += $ref->total;
                        $topReferrersList->push($ref);
                    } elseif (str_contains($host, 'facebook.com') || str_contains($host, 'fb.com') || str_contains($host, 'm.facebook.com')) {
                        $sourcesSummary['Facebook'] += $ref->total;
                        $topReferrersList->push($ref);
                    } elseif (str_contains($host, 'instagram.com')) {
                        $sourcesSummary['Instagram'] += $ref->total;
                        $topReferrersList->push($ref);
                    } elseif (str_contains($host, 'whatsapp.com') || str_contains($host, 'wa.me')) {
                        $sourcesSummary['WhatsApp'] += $ref->total;
                        $topReferrersList->push($ref);
                    } else {
                        $sourcesSummary['Other'] += $ref->total;
                        $topReferrersList->push($ref);
                    }
                }
            }
        }

        // 6. Internal Search Keywords
        $topSearches = collect();
        if ($hasSearchTable) {
            $topSearches = SearchLog::whereBetween('created_at', [$startDate, $endDate])
                ->select('keyword', DB::raw('count(*) as search_count'), DB::raw('avg(results_count) as avg_results'), DB::raw('MAX(created_at) as last_searched'))
                ->groupBy('keyword')
                ->orderByDesc('search_count')
                ->limit(10)
                ->get();
        } elseif ($hasTrafficTable) {
            // Derive search keywords from traffic_logs.url query parameters (e.g. ?q=..., ?search=..., ?query=...)
            $searchLogUrls = TrafficLog::whereBetween('created_at', [$startDate, $endDate])
                ->where(function($q) {
                    $q->where('url', 'like', '%?q=%')
                      ->orWhere('url', 'like', '%&q=%')
                      ->orWhere('url', 'like', '%?search=%')
                      ->orWhere('url', 'like', '%&search=%')
                      ->orWhere('url', 'like', '%?query=%')
                      ->orWhere('url', 'like', '%&query=%');
                })
                ->select('url')
                ->get();

            $keywordCounts = [];
            foreach ($searchLogUrls as $log) {
                $queryString = parse_url($log->url, PHP_URL_QUERY);
                if ($queryString) {
                    parse_str($queryString, $queryParams);
                    $term = $queryParams['q'] ?? $queryParams['search'] ?? $queryParams['query'] ?? null;
                    if ($term !== null && trim((string)$term) !== '') {
                        $keyword = strtolower(trim((string)$term));
                        $keywordCounts[$keyword] = ($keywordCounts[$keyword] ?? 0) + 1;
                    }
                }
            }

            arsort($keywordCounts);
            $topSearches = collect(array_slice($keywordCounts, 0, 10, true))->map(function($count, $keyword) {
                return (object)[
                    'keyword' => $keyword,
                    'search_count' => $count,
                    'avg_results' => null, // Displayed as N/A
                ];
            })->values();
        }

        // 7. Device & Browser Breakdown
        $deviceStats = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->select('device_type', DB::raw('count(*) as total'))
            ->groupBy('device_type')
            ->get() : collect();

        $browserStats = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->select('browser', DB::raw('count(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(5)
            ->get() : collect();

        // 8. Location Distribution
        $countryMap = [
            'PK' => 'Pakistan',
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'AE' => 'United Arab Emirates',
            'SA' => 'Saudi Arabia',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'IN' => 'India',
            'DE' => 'Germany',
            'FR' => 'France',
            'IT' => 'Italy',
            'ES' => 'Spain',
            'CN' => 'China',
            'JP' => 'Japan',
            'KR' => 'South Korea',
            'MY' => 'Malaysia',
            'SG' => 'Singapore',
            'TR' => 'Turkey',
            'OM' => 'Oman',
            'QA' => 'Qatar',
            'KW' => 'Kuwait',
            'BH' => 'Bahrain',
        ];

        $visitsByCountryRaw = $hasTrafficTable ? TrafficLog::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->where('country', '!=', 'XX')
            ->where('country', '!=', 'T1')
            ->select('country', DB::raw('count(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(10)
            ->get() : collect();

        $visitsByCountry = $visitsByCountryRaw->map(function($item) use ($countryMap) {
            $code = strtoupper(trim($item->country));
            $displayName = $countryMap[$code] ?? (strlen($code) > 2 ? ucfirst($item->country) : $code);
            return (object)[
                'country' => $displayName,
                'total' => $item->total,
            ];
        });

        return view('admin.analytics.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalVisits',
            'uniqueVisitors',
            'totalPageViews',
            'productViews',
            'dailyVisitsRaw',
            'topPages',
            'mostViewedProducts',
            'sourcesSummary',
            'topReferrersList',
            'topSearches',
            'deviceStats',
            'browserStats',
            'visitsByCountry'
        ));
    }
}
