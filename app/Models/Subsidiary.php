<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subsidiary extends Model
{
    protected $fillable = [
        'business_sector_id', 'name', 'brand_name', 'tagline',
        'description', 'content', 'logo_path', 'website_url',
        'contact_email',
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

    public function servicePortfolios(): HasMany
    {
        return $this->hasMany(ServicePortfolio::class);
    }
}
