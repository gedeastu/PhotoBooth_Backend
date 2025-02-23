<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ImagesTheme extends Model
{
    use HasUuids;
    protected $table = 'images_theme';
    protected $fillable = [
        'id_images_theme',
        'image',
        'status_images_theme',
        'id_theme',
        'nama_page'
    ];
    protected $primaryKey = 'id_images_theme';

    protected $keyType = 'string';

    public function themes()
    {
        return $this->belongsTo(Themes::class, 'id_theme', 'id_theme');
    }
}
