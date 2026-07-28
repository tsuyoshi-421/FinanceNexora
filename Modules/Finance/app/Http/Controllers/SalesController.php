<?php

namespace Modules\Finance\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Finance\Models\invoice;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->get('range', 'week');

        // Load paid invoices together with their order items
        $query = invoice::with('order.items')
            ->where('payment_status', 'Paid');

        /*
        |--------------------------------------------------------------------------
        | Date Filter
        |--------------------------------------------------------------------------
        */

        switch ($range) {

            case 'last_week':

                $query->whereBetween('issue_date', [
                    Carbon::now()->subWeek()->startOfWeek(),
                    Carbon::now()->subWeek()->endOfWeek(),
                ]);

                break;

            case 'month':

                $query->whereMonth('issue_date', Carbon::now()->month)
                      ->whereYear('issue_date', Carbon::now()->year);

                break;

            case 'year':

                $query->whereYear('issue_date', Carbon::now()->year);

                break;

            case 'week':
            default:

                $query->whereBetween('issue_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);

                break;
        }

        $paidInvoices = $query->get();

        /*
        |--------------------------------------------------------------------------
        | Total Sales
        |--------------------------------------------------------------------------
        */

        $totalSales = $paidInvoices->sum('paid_amount');
        
            /*
            |--------------------------------------------------------------------------
            | Top Products
            |--------------------------------------------------------------------------
            */

            $topProducts = [];

            foreach ($paidInvoices as $invoice) {

                foreach ($invoice->order->items as $item) {

                    $name = $item->product_name;

                    if (!isset($topProducts[$name])) {

                        $topProducts[$name] = 0;

                    }

                    $topProducts[$name] +=
                        $item->qty * $item->product_amount;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Sort Highest Revenue First
            |--------------------------------------------------------------------------
            */

            arsort($topProducts);

            $topProducts = collect($topProducts)
                ->map(function ($value, $name) {

                    return [

                        'name'  => $name,
                        'value' => $value,

                    ];

                })
                ->values()
                ->take(5);
        /*
        |--------------------------------------------------------------------------
        | Revenue Streams
        |--------------------------------------------------------------------------
        */

        $revenueStreams = $topProducts
            ->groupBy(function ($product) {

                $name = strtolower($product['name']);

                if (str_contains($name, 'laptop')) {
                    return 'Computers';
                }

                if (
                    str_contains($name, 'rtx') ||
                    str_contains($name, 'graphics') ||
                    str_contains($name, 'gpu')
                ) {
                    return 'Components';
                }

                if (
                    str_contains($name, 'monitor') ||
                    str_contains($name, 'display')
                ) {
                    return 'Displays';
                }

                if (
                    str_contains($name, 'router') ||
                    str_contains($name, 'wifi')
                ) {
                    return 'Networking';
                }

                if (
                    str_contains($name, 'speaker') ||
                    str_contains($name, 'keyboard') ||
                    str_contains($name, 'mouse')
                ) {
                    return 'Accessories';
                }

                return 'Other';

            })
            ->map(function ($products, $category) {

                return [
                    'label' => $category,
                    'value' => $products->sum('value')
                ];

            })
            ->values();

            $trendValues = [];

                switch ($range) {

                    case 'week':

                        for ($i = 0; $i < 7; $i++) {

                            $day = Carbon::now()->startOfWeek()->copy()->addDays($i);

                            $trendValues[] = $paidInvoices
                                ->filter(fn($invoice) =>
                                    Carbon::parse($invoice->issue_date)->isSameDay($day)
                                )
                                ->sum('paid_amount');
                        }

                        break;

                    case 'last_week':

                        for ($i = 0; $i < 7; $i++) {

                            $day = Carbon::now()->subWeek()->startOfWeek()->copy()->addDays($i);

                            $trendValues[] = $paidInvoices
                                ->filter(fn($invoice) =>
                                    Carbon::parse($invoice->issue_date)->isSameDay($day)
                                )
                                ->sum('paid_amount');
                        }

                        break;

                    case 'month':

                        for ($week = 1; $week <= 4; $week++) {

                            $trendValues[] = $paidInvoices
                                ->filter(function ($invoice) use ($week) {

                                    $day = Carbon::parse($invoice->issue_date)->day;

                                    if ($week == 1) return $day <= 7;
                                    if ($week == 2) return $day >= 8 && $day <= 14;
                                    if ($week == 3) return $day >= 15 && $day <= 21;

                                    return $day >= 22;
                                })
                                ->sum('paid_amount');
                        }

                        break;

                    case 'year':

                        for ($month = 1; $month <= 12; $month++) {

                            $trendValues[] = $paidInvoices
                                ->filter(fn($invoice) =>
                                    Carbon::parse($invoice->issue_date)->month == $month
                                )
                                ->sum('paid_amount');
                        }

                        break;
                }
       return view('finance::salesdash', [

            'totalSales'      => $totalSales,
            'paidInvoices'    => $paidInvoices,
            'topProducts'     => $topProducts,
            'revenueStreams'  => $revenueStreams,
            'trendValues'     => $trendValues,
            'range'           => $range,

        ]);
    }
}