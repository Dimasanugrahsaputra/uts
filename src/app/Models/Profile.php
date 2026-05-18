<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'headline',
        'short_bio',
        'about',
        'email',
        'phone',
        'location',
        'github_url',
        'instagram_url',
        'avatar_path',
    ];
}
