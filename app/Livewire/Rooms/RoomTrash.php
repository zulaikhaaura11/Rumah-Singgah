<?php

namespace App\Livewire\Rooms;

use App\Models\Room;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Arsip Kamar')]
class RoomTrash extends Component
{
    use WithPagination;

    public bool $showForceDeleteModal = false;

    public ?int $deletingId = null;

    public string $deletingName = '';

    /**
     * Restore a soft-deleted room back into the active catalog.
     */
    public function restore(int $roomId): void
    {
        $room = Room::onlyTrashed()->findOrFail($roomId);
        $room->restore();

        $this->dispatch('toast', [
            'message' => 'Kamar berhasil dipulihkan.',
            'type' => 'success',
        ]);
    }

    /**
     * Open permanent deletion confirmation modal.
     */
    public function confirmForceDelete(int $roomId): void
    {
        $room = Room::onlyTrashed()->findOrFail($roomId);
        $this->deletingId = $room->id;
        $this->deletingName = "{$room->name} (No. {$room->room_number})";
        $this->showForceDeleteModal = true;
    }

    /**
     * Permanently remove a soft-deleted room from storage.
     */
    public function forceDelete(): void
    {
        if ($this->deletingId === null) {
            return;
        }

        $room = Room::onlyTrashed()->findOrFail($this->deletingId);
        $room->forceDelete();

        $this->showForceDeleteModal = false;
        $this->reset(['deletingId', 'deletingName']);

        $this->dispatch('toast', [
            'message' => 'Kamar dihapus secara permanen.',
            'type' => 'success',
        ]);
    }

    public function render(): View
    {
        $trashedRooms = Room::onlyTrashed()
            ->with('roomType')
            ->latest('deleted_at')
            ->paginate(8);

        return view('livewire.rooms.room-trash', [
            'trashedRooms' => $trashedRooms,
        ]);
    }
}
