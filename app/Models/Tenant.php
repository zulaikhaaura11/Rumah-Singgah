<?php

namespace App\Models;

use App\Services\BoardingCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'entry_date',
        'room_id',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => BoardingCache::flush());
        static::deleted(fn () => BoardingCache::flush());
        static::restored(fn () => BoardingCache::flush());
        static::forceDeleted(fn () => BoardingCache::flush());
    }

    /**
     * Get the room currently occupied by this tenant.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
