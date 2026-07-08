<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePortfolioImage extends Model
{
    protected $fillable = [
        'service_portfolio_id',
        'image_path',
        'order',
    ];

    public function servicePortfolio(): BelongsTo
    {
        return $this->belongsTo(ServicePortfolio::class);
    }
}
