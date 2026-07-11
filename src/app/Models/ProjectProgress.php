<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectProgress extends Model
{
    use HasFactory;

    protected $table = 'project_progress';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'percentage' => 'integer',
            'progress' => 'integer',
            'sort_order' => 'integer',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}