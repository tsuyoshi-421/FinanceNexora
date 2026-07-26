<?php

namespace Modules\Finance\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Finance\Models\Account;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Account Counts
        |--------------------------------------------------------------------------
        */

        $assetCount = Account::where('account_type', 'Asset')->count();

        $liabilityCount = Account::where('account_type', 'Liability')->count();

        $equityCount = Account::where('account_type', 'Equity')->count();

        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        */

        return view('finance::dashboard', [
            'assetCount'      => $assetCount,
            'liabilityCount'  => $liabilityCount,
            'equityCount'     => $equityCount,
        ]);
    }
}