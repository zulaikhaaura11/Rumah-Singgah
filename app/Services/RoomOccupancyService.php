<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class RoomOccupancyService
{
    /**
     * Save a tenant and synchronize both previous and target room statuses.
     */
    public function syncTenantRoom(Tenant $tenant, ?int $newRoomId, ?int $previousRoomId = null): Tenant
    {
        return DB::transaction(function () use ($tenant, $newRoomId, $previousRoomId): Tenant {
            $tenant->room_id = $newRoomId;
            $tenant->save();

            if ($previousRoomId !== null && $previousRoomId !== $newRoomId) {
                $this->releaseRoomIfEmpty($previousRoomId);
            }

            if ($newRoomId !== null) {
                Room::query()
                    ->whereKey($newRoomId)
                    ->update(['status' => Room::STATUS_OCCUPIED]);
            }

            BoardingCache::flush();

            return $tenant;
        });
    }

    /**
     * Mark a room as available when it no longer has any active tenant.
     */
    public function releaseRoomIfEmpty(?int $roomId): void
    {
        if ($roomId === null) {
            return;
        }

        $room = Room::query()->find($roomId);
        if ($room === null) {
            return;
        }

        $hasActiveTenant = Tenant::query()
            ->where('room_id', $roomId)
            ->exists();

        if (! $hasActiveTenant && $room->status === Room::STATUS_OCCUPIED) {
            $room->update(['status' => Room::STATUS_AVAILABLE]);
        }

        BoardingCache::flush();
    }

    /**
     * Soft-delete a room and detach any active tenant so occupancy stays consistent.
     */
    public function softDeleteRoom(Room $room): void
    {
        DB::transaction(function () use ($room): void {
            $room->tenants()->update(['room_id' => null]);

            if ($room->status === Room::STATUS_OCCUPIED) {
                $room->update(['status' => Room::STATUS_AVAILABLE]);
            }

            $room->delete();
            BoardingCache::flush();
        });
    }
}
