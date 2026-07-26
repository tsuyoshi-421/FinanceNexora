<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Finance\Models\Account;
use Modules\Finance\Models\Invoice;
use Modules\Finance\Models\Balance;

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

        // Paid Invoices
        $paidInvoices = Invoice::where('payment_status', 'Paid')
            ->sum('paid_amount');

        // Asset Accounts
        $assetAccounts = Account::where('account_type', 'Asset')
            ->sum('balance');

        // Cash Inflow
        $cashInflow = $paidInvoices + $assetAccounts;

        // Cash Outflow
        $cashOutflow = $procurementExpenses + $liabilityExpenses;

        // Current Cash On Hand
        $balance = Balance::find(1);

        $cashOnHand = $balance
            ? $balance->Cash_Balance
            : 0;

        // Net Cash Flow
        $netCashFlow = $cashInflow - $cashOutflow;

        // Beginning Balance
        $beginningCashBalance = $cashOnHand - $netCashFlow;

        return view('finance::cashflowdash', compact(
            'cashOutflow',
            'cashInflow',
            'cashOnHand',
            'netCashFlow',
            'beginningCashBalance'
        ));
    }
}