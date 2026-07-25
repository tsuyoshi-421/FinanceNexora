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

        $approvedQuery = DB::connection('procurement')
        ->table('purchase_orders')
        ->whereIn(DB::raw('LOWER(status)'), [
            'approved',
            'processing',
            'delivered',
            'completed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Approved Expense Totals
        |--------------------------------------------------------------------------
        */

        // Approved expenses THIS MONTH
        $thisMonthExpenses = (clone $approvedQuery)
            ->whereMonth('order_date', now()->month)
            ->whereYear('order_date', now()->year)
            ->selectRaw('COALESCE(SUM(qty * unit_price),0) as total')
            ->value('total');

        // Approved expenses ALL TIME
        $procurementTotal = (clone $approvedQuery)
            ->selectRaw('COALESCE(SUM(qty * unit_price),0) as total')
            ->value('total');

        // Overall expenses (currently only procurement exists)
        $overallExpenses = $procurementTotal;    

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

        $monthly = (clone $approvedQuery)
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
                    WHEN LOWER(status) = 'processing' THEN 2
                    WHEN LOWER(status) = 'delivered' THEN 3
                    WHEN LOWER(status) = 'completed' THEN 4
                    WHEN LOWER(status) = 'rejected' THEN 5
                    WHEN LOWER(status) = 'cancelled' THEN 6
                    ELSE 7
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

        $pendingCount    = $statusCounts['pending'] ?? 0;
        $approvedCount   = $statusCounts['approved'] ?? 0;
        $processingCount = $statusCounts['processing'] ?? 0;
        $deliveredCount  = $statusCounts['delivered'] ?? 0;
        $completedCount  = $statusCounts['completed'] ?? 0;
        $rejectedCount   = $statusCounts['rejected'] ?? 0;
        $cancelledCount  = $statusCounts['cancelled'] ?? 0;
        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */
        $expenseData = [
            'expenseThisMonth' => (float)$thisMonthExpenses,
            'budgetCap' => (float) $procurementTotal,
            'expenseAllTime' => (float) $overallExpenses,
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
                    'value' => (float)$thisMonthExpenses,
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

            'expenses'         => $expenses,
            'materialRequests' => $materialRequests,

            'thisMonthExpenses' => $thisMonthExpenses,
            'procurementTotal'  => $procurementTotal,
            'overallExpenses'   => $overallExpenses,
            'procurementPercent' => $procurementTotal > 0 ? 100 : 0,

            'labels' => $monthly->pluck('month')->all(),
            'totals' => $monthly
                            ->pluck('total')
                            ->map(fn($total) => (float) $total)
                            ->all(),

            'range' => $range,

            'pendingCount'    => $pendingCount,
            'approvedCount'   => $approvedCount,
            'processingCount' => $processingCount,
            'deliveredCount'  => $deliveredCount,
            'completedCount'  => $completedCount,
            'rejectedCount'   => $rejectedCount,
            'cancelledCount'  => $cancelledCount,
        ]);
    }
        public function updateStatus(Request $request, $id)
    {
        DB::connection('procurement')
            ->table('purchase_orders')
            ->where('id', $id)
            ->update([
                'status' => strtolower($request->status)
            ]);

        return response()->json([
            'success' => true
        ]);
    }
}