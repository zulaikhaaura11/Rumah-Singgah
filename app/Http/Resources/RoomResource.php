<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Room
 */
class RoomResource extends JsonResource
{
    /**
     * Transform the room model into a consistent JSON API structure.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_number' => $this->room_number,
            'name' => $this->name,
            'floor' => $this->floor,
            'price' => $this->price,
            'formatted_price' => $this->formatted_price,
            'facilities' => $this->facilities,
            'description' => $this->description,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'room_type' => $this->whenLoaded('roomType', fn () => [
                'id' => $this->roomType->id,
                'name' => $this->roomType->name,
            ]),
            'active_tenant' => $this->whenLoaded('activeTenant', fn () => $this->activeTenant ? [
                'id' => $this->activeTenant->id,
                'name' => $this->activeTenant->name,
                'phone' => $this->activeTenant->phone,
                'entry_date' => $this->activeTenant->entry_date?->format('Y-m-d'),
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
