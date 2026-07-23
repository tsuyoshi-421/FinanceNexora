<?php

namespace Modules\Finance\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class invoice extends Model
{
    use HasFactory;


    protected $connection = 'finance';

    protected $table = 'invoice';

    protected $primaryKey = 'invoice_id';


    public $timestamps = false;


    protected $fillable = [
        'order_id',

        'issue_date',
        'due_date',

        'status',
        'payment_status',

        'paid_amount',
        'outstanding_amount',

        'payment_method',
        'payment_details',
        'reference_number',
    ];


    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',

        'paid_amount' => 'decimal:2',
        'outstanding_amount' => 'decimal:2',
    ];


    public function order()
{
    return $this->belongsTo(Order::class, 'order_id', 'id');
}
}
