<?php

namespace App\Models;

use App\Services\BoardingCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_LABELS = [
        self::STATUS_AVAILABLE => 'Kosong',
        self::STATUS_OCCUPIED => 'Terisi',
        self::STATUS_MAINTENANCE => 'Perbaikan',
    ];

    protected $fillable = [
        'room_number',
        'name',
        'room_type_id',
        'floor',
        'price',
        'facilities',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'price' => 'integer',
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
     * Get the room type for this room.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Get all tenants ever assigned to this room.
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * Get the current active tenant occupying this room.
     */
    public function activeTenant(): HasOne
    {
        return $this->hasOne(Tenant::class)->latestOfMany();
    }

    /**
     * Get the human-readable Indonesian label for the room status.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Format monthly price in Indonesian Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
