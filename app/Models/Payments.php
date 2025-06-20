<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasUuids;
    protected $table = 'payments';
    protected $primaryKey = 'id_payment';
    protected $keyType = 'string';
    protected $fillable = [
        'order_id',
        'payment_type',
        'bank',
        'va_number',
        'status',
        'amount',
        'transaction_type',
        'pay_at',
        'status_payment',
    ];
}
