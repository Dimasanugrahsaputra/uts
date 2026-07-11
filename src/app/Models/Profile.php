<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo_text',
        'name',
        'full_name',
        'display_name',
        'role',
        'headline',
        'avatar_path',
        'short_bio',
        'bio',
        'about',
        'email',
        'phone',
        'location',
        'github_url',
        'instagram_url',
    ];
}