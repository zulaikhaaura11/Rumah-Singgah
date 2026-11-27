<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Tenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BoardingCache
{
    public const KEY_DASHBOARD_STATS = 'rumah_singgah.dashboard_stats';
    public const KEY_ROOM_TYPES = 'rumah_singgah.room_types';

    /**
     * Retrieve cached dashboard statistics for rooms and tenants.
     *
     * @return array<string, int|float|bool>
     */
    public static function dashboardStats(): array
    {
        return Cache::remember(self::KEY_DASHBOARD_STATS, now()->addMinutes(10), function (): array {
            $totalRooms = Room::count();
            $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)->count();
            $occupiedRooms = Room::where('status', Room::STATUS_OCCUPIED)->count();
            $maintenanceRooms = Room::where('status', Room::STATUS_MAINTENANCE)->count();

            $occupancyRate = $totalRooms > 0
                ? round(($occupiedRooms / $totalRooms) * 100, 1)
                : 0.0;

            $potentialMonthlyRevenue = (int) Room::where('status', '!=', Room::STATUS_MAINTENANCE)->sum('price');
            $actualMonthlyRevenue = (int) Room::where('status', Room::STATUS_OCCUPIED)->sum('price');
            $activeTenants = Tenant::whereNotNull('room_id')->count();

            return [
                'total_rooms' => $totalRooms,
                'available_rooms' => $availableRooms,
                'occupied_rooms' => $occupiedRooms,
                'maintenance_rooms' => $maintenanceRooms,
                'occupancy_rate' => $occupancyRate,
                'potential_monthly_revenue' => $potentialMonthlyRevenue,
                'actual_monthly_revenue' => $actualMonthlyRevenue,
                'active_tenants' => $activeTenants,
                'low_vacancy' => $availableRooms <= 3,
            ];
        });
    }

    /**
     * Retrieve cached list of room types stored as plain arrays to remain safe with strict serialization.
     *
     * @return Collection<int, object{id: int, name: string}>
     */
    public static function roomTypes(): Collection
    {
        $rows = Cache::remember(self::KEY_ROOM_TYPES, now()->addHours(1), function (): array {
            return RoomType::query()
                ->orderBy('id')
                ->get(['id', 'name'])
                ->map(fn (RoomType $type): array => [
                    'id' => (int) $type->id,
                    'name' => (string) $type->name,
                ])
                ->all();
        });

        return collect($rows)->map(fn (array $row): object => (object) $row);
    }

    /**
     * Invalidate all boarding house cached entries.
     */
    public static function flush(): void
    {
        Cache::forget(self::KEY_DASHBOARD_STATS);
        Cache::forget(self::KEY_ROOM_TYPES);
    }
}
