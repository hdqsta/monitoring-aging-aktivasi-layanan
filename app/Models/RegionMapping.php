<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegionMapping extends Model
{
    protected $fillable = ['pic_sub_bidang_value', 'region_id'];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Resolve a pic_sub_bidang string to a region_id.
     * Returns null if no mapping exists.
     */
    public static function resolveRegionId(string $picSubBidang): ?int
    {
        $mapping = static::where('pic_sub_bidang_value', $picSubBidang)->first();
        return $mapping?->region_id;
    }

    /**
     * Bulk resolve: returns [pic_sub_bidang => region_id] map.
     */
    public static function allMappings(): array
    {
        return static::pluck('region_id', 'pic_sub_bidang_value')->toArray();
    }
}
