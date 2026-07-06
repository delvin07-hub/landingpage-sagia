<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subsidiary extends Model
{
    protected $fillable = [
        'business_sector_id', 'name', 'brand_name', 'tagline',
        'description', 'content', 'logo_path', 'website_url',
        'instagram_url', 'contact_phone', 'contact_email',
        'whatsapp', 'order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function sector()
    {
        return $this->belongsTo(BusinessSector::class, 'business_sector_id');
    }
}
