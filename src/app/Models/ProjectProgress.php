<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProgress extends Model
{
    protected $table = 'project_progress';

    protected $fillable = [
        'title',
        'percentage',
        'description',
    ];
}
