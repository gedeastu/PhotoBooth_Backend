<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class EventManagement extends Model
{
    use HasUuids;
    protected $table = 'events';
    protected $fillable = [
        'nama_event',
        'kouta_voucher',
        'with_voucher',
        'id_theme',
    ];
    protected $primaryKey = 'id_event';

    protected $keyType = 'string';

    public function themes()
    {
        return $this->belongsTo(Themes::class, 'id_theme', 'id_theme');
    }
    public function voucher()
    {
        return $this->hasMany(Vouchers::class,'id_voucher');
    }
}
