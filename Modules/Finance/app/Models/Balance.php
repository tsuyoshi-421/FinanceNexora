<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;

class Balance extends Model
{
    protected $connection = 'finance';

    protected $table = 'Balance';

    protected $fillable = [
        'Cash_Balance',
        'Updated_at'
    ];

    public $timestamps = false;
}