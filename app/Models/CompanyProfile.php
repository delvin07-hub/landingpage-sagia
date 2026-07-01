<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name', 'brand_name', 'tagline', 'description',
        'logo_path', 'hero_image_path', 'about_image_path',
        'email', 'phone', 'address',
        'maps_url', 'instagram_url', 'linkedin_url',
    ];
}
