<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Themes extends Model
{
    use HasUuids;
    protected $table = 'themes';
    protected $primaryKey = 'id_theme';
    protected $keyType = 'string';
    protected $fillable = [
        'nama_theme',
        'status_theme',
    ];
}
