<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // NOTE: projects() relationship removed - region_id column was dropped from projects table
    // Dashboard uses $project->region->name via Project::getRegionAttribute() instead
    // public function projects(): HasMany
    // {
    //     return $this->hasMany(Project::class);
    // }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
