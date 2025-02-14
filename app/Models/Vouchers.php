<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Vouchers extends Model
{
    use HasUuids;
    protected $table = 'vouchers';
    protected $primaryKey = 'id_voucher';
    protected $keyType = 'string';
    protected $fillable = [
        'id_voucher',
        'kode_voucher',
        'status_voucher',
        'id_event'
    ];

    public function eventManagement()
    {
        return $this->belongsTo(EventManagement::class, 'id_event', 'id_event');
    }
}
