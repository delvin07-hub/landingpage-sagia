<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subsidiary extends Model
{
    protected $fillable = [
        'business_sector_id', 'name', 'brand_name',
        'description', 'logo_path', 'website_url',
        'order', 'is_active',
    ];

    public function sector()
    {
        return $this->belongsTo(BusinessSector::class, 'business_sector_id');
    }
}
