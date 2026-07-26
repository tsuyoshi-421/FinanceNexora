<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Finance\Models\Account;

class CashFlowController extends Controller
{
    public function index()
    {
        // Procurement Expenses
        $procurementExpenses = DB::connection('procurement')
            ->table('purchase_orders')
            ->whereIn(DB::raw('LOWER(status)'), [
                'approved',
                'processing',
                'delivered',
                'completed',
            ])
            ->sum(DB::raw('qty * unit_price'));

        // Liability Expenses
        $liabilityExpenses = Account::where('account_type', 'Liability')
            ->sum('balance');

        // Cash Outflow
        $cashOutflow = $procurementExpenses + $liabilityExpenses;

        return view('finance::cashflowdash', compact(
            'cashOutflow'
        ));
    }
}