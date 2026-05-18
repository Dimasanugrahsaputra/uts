<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'problem_analysis',
        'system_requirement',
        'tech_stack',
        'thumbnail',
        'erd_image',
        'is_active',
    ];
}
