<?php

namespace App\Models;

use App\Services\BoardingCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    protected static function booted(): void
    {
        static::saved(fn () => BoardingCache::flush());
        static::deleted(fn () => BoardingCache::flush());
    }

    /**
     * Get rooms belonging to this room type.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
