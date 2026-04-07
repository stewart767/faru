<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'logo',
        'primary_color',
        'secondary_color',
        'font_family',
        'about_title',
        'about_description',
        'about_image',
        'mission',
        'vision',
        'footer_description',
        'footer_email',
        'footer_phone',
        'footer_address',
        'copyright_text',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'twitter_url',
        'contact_email',
        'contact_phone',
        'contact_address',
        'google_map_iframe',
    ];
}
