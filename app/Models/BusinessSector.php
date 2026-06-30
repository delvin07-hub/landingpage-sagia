<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSector extends Model
{
    protected $fillable = [
        'name', 'description', 'image_path',
        'icon_path', 'order', 'is_active',
    ];

    public function subsidiaries()
    {
        return $this->hasMany(Subsidiary::class);
    }
}
