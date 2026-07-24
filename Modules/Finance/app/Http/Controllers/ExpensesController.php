<?php

namespace Modules\Finance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpensesController extends Controller
{
    public function index(Request $request)
    {
        
    

        $range = $request->string('range', '6months')->toString();

        $query = DB::connection('procurement')
            ->table('purchase_orders');


        /*
        |--------------------------------------------------------------------------
        | Expense Summary
        |--------------------------------------------------------------------------
        */

        $expenses = (clone $query)
            ->select(
                'po_number',
                'item',
                'brand',
                'qty',
                'unit_price',
                'status',
                'created_at'
            )
            ->get();

        $procurementTotal = (float) (clone $query)
            ->selectRaw('COALESCE(SUM(qty * unit_price), 0) as total')
            ->value('total');

        /*
        |--------------------------------------------------------------------------
        | Trend Chart
        |--------------------------------------------------------------------------
        */

        $from = match ($range) {
            'week'  => now()->subDays(6),
            'month' => now()->subMonth(),
            'year'  => now()->subYear(),
            default => now()->subMonths(6),
        };

        $dateFormat = match ($range) {
    'week'  => "TO_CHAR(order_date, 'Dy')",
    'month' => "CONCAT('Week ', EXTRACT(WEEK FROM order_date)::int)",
    default => "TO_CHAR(order_date, 'YYYY-MM')",
};

$monthly = (clone $query)
    ->selectRaw("
        {$dateFormat} as month,
        SUM(qty * unit_price) as total
    ")
    ->where('order_date', '>=', $from)
    ->groupByRaw($dateFormat)
    ->orderByRaw('MIN(order_date)')
    ->get();
        /*
        |--------------------------------------------------------------------------
        | Material Purchase Requests
        |--------------------------------------------------------------------------
        */

        $materialRequests = (clone $query)
            ->select(
                'id',
                'po_number',
                'item',
                'brand',
                'qty',
                'unit_price',
                'status'
            )
            ->orderByRaw("
                CASE
                    WHEN LOWER(status) = 'pending' THEN 0
                    WHEN LOWER(status) = 'approved' THEN 1
                    WHEN LOWER(status) = 'rejected' THEN 2
                    ELSE 3
                END
            ")
            ->orderByDesc('id')
            ->get();

            /*
|--------------------------------------------------------------------------
| Material Request Status Counts
|--------------------------------------------------------------------------
*/

$statusCounts = (clone $query)
    ->selectRaw("
        LOWER(status) as status,
        COUNT(*) as total
    ")
    ->groupByRaw("LOWER(status)")
    ->pluck('total', 'status');

$pendingCount  = $statusCounts['pending']  ?? 0;
$approvedCount = $statusCounts['approved'] ?? 0;
$rejectedCount = $statusCounts['rejected'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */
        $expenseData = [
            'budgetCap' => $procurementTotal,

            'months' => $monthly
                ->pluck('month')
                ->values()
                ->all(),

            'selectedRange' => match ($range) {
                'week'  => 'LAST WEEK',
                'month' => 'LAST MONTH',
                'year'  => 'LAST YEAR',
                default => 'LAST 6 MONTHS',
            },

            'categories' => [

                [
                    'key' => 'procurement',
                    'label' => 'Procurement',
                    'color' => '#4ca6ff',          // Blue card
                    'capacity' => $procurementTotal,
                    'value' => $procurementTotal,
                    'prevValue' => 0,

                    'trend' => $monthly
                        ->pluck('total')
                        ->map(fn ($total) => (float) $total)
                        ->values()
                        ->all(),
                ],

            ],
        ];

        return view('finance::expensesdash', [

            'expenseData' => $expenseData,

            'expenses'           => $expenses,
            'materialRequests'   => $materialRequests,

            'procurementTotal'   => $procurementTotal,
            'overallExpenses'    => $procurementTotal,
            'procurementPercent' => $procurementTotal > 0 ? 100 : 0,

            'labels'             => $monthly->pluck('month')->all(),
            'totals'             => $monthly
                                        ->pluck('total')
                                        ->map(fn ($total) => (float) $total)
                                        ->all(),

            'range'              => $range,

            'pendingCount'  => $pendingCount,
    'approvedCount' => $approvedCount,
    'rejectedCount' => $rejectedCount,
        ]);
    }
}