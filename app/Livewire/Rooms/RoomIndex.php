<?php

namespace App\Livewire\Rooms;

use App\Jobs\CheckLowVacancyJob;
use App\Models\Room;
use App\Services\BoardingCache;
use App\Services\RoomOccupancyService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Daftar Kamar')]
class RoomIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $typeFilter = '';

    #[Url(except: '')]
    public string $status = '';

    public bool $onlyAvailable = false;

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $room_number = '';

    public string $name = '';

    public string $room_type_id = '';

    public int|string $floor = 1;

    public int|string $price = '';

    public string $facilities = '';

    public string $description = '';

    public string $room_status = Room::STATUS_AVAILABLE;

    public bool $showDeleteModal = false;

    public ?int $deletingId = null;

    public string $deletingName = '';

    public function mount(): void
    {
        $this->onlyAvailable = $this->status === Room::STATUS_AVAILABLE;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(string $value): void
    {
        $this->onlyAvailable = $value === Room::STATUS_AVAILABLE;
        $this->resetPage();
    }

    public function updatedOnlyAvailable(bool $value): void
    {
        $this->status = $value ? Room::STATUS_AVAILABLE : '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'typeFilter', 'status', 'onlyAvailable']);
        $this->resetPage();
    }

    /**
     * Open the modal form to create a new room.
     */
    public function openCreate(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    /**
     * Open the modal form prefilled for editing an existing room.
     */
    public function openEdit(int $roomId): void
    {
        $room = Room::query()->findOrFail($roomId);

        $this->resetValidation();
        $this->editingId = $room->id;
        $this->room_number = $room->room_number;
        $this->name = $room->name;
        $this->room_type_id = (string) $room->room_type_id;
        $this->floor = $room->floor;
        $this->price = $room->price;
        $this->facilities = $room->facilities;
        $this->description = (string) ($room->description ?? '');
        $this->room_status = $room->status;
        $this->showFormModal = true;
    }

    /**
     * Validate and persist room creation or update.
     */
    public function save(): void
    {
        $validated = $this->validate([
            'room_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'room_number')->ignore($this->editingId),
            ],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'price' => ['required', 'integer', 'min:100000', 'max:50000000'],
            'facilities' => ['required', 'string', 'min:3', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
            'room_status' => ['required', Rule::in([
                Room::STATUS_AVAILABLE,
                Room::STATUS_OCCUPIED,
                Room::STATUS_MAINTENANCE,
            ])],
        ], [
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.unique' => 'Nomor kamar ini sudah digunakan.',
            'name.required' => 'Nama kamar wajib diisi.',
            'name.min' => 'Nama kamar minimal 3 karakter.',
            'room_type_id.required' => 'Tipe kamar wajib dipilih.',
            'room_type_id.exists' => 'Tipe kamar tidak valid.',
            'floor.required' => 'Lantai wajib diisi.',
            'floor.min' => 'Lantai minimal 1.',
            'price.required' => 'Harga sewa per bulan wajib diisi.',
            'price.min' => 'Harga sewa minimal Rp 100.000.',
            'facilities.required' => 'Fasilitas kamar wajib diisi.',
            'room_status.required' => 'Status kamar wajib dipilih.',
        ]);

        $payload = [
            'room_number' => trim($validated['room_number']),
            'name' => trim($validated['name']),
            'room_type_id' => (int) $validated['room_type_id'],
            'floor' => (int) $validated['floor'],
            'price' => (int) $validated['price'],
            'facilities' => trim($validated['facilities']),
            'description' => trim((string) ($validated['description'] ?? '')) ?: null,
            'status' => $validated['room_status'],
        ];

        $isEditing = $this->editingId !== null;

        if ($isEditing) {
            $room = Room::query()->findOrFail($this->editingId);
            $room->update($payload);
        } else {
            Room::query()->create($payload);
        }

        CheckLowVacancyJob::dispatch();

        $this->showFormModal = false;
        $this->resetForm();

        $this->dispatch('toast', [
            'message' => $isEditing ? 'Perubahan tersimpan.' : 'Kamar berhasil ditambahkan.',
            'type' => 'success',
        ]);
    }

    /**
     * Open soft-delete confirmation modal for the selected room.
     */
    public function confirmDelete(int $roomId): void
    {
        $room = Room::query()->findOrFail($roomId);
        $this->deletingId = $room->id;
        $this->deletingName = "{$room->name} (No. {$room->room_number})";
        $this->showDeleteModal = true;
    }

    /**
     * Soft delete the confirmed room and detach any active tenant.
     */
    public function delete(RoomOccupancyService $occupancyService): void
    {
        if ($this->deletingId === null) {
            return;
        }

        $room = Room::query()->findOrFail($this->deletingId);
        $occupancyService->softDeleteRoom($room);

        CheckLowVacancyJob::dispatch();

        $this->showDeleteModal = false;
        $this->reset(['deletingId', 'deletingName']);

        $this->dispatch('toast', [
            'message' => 'Kamar dipindahkan ke arsip.',
            'type' => 'success',
        ]);
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset([
            'editingId',
            'room_number',
            'name',
            'room_type_id',
            'price',
            'facilities',
            'description',
        ]);
        $this->floor = 1;
        $this->room_status = Room::STATUS_AVAILABLE;
    }

    public function render(): View
    {
        $query = Room::query()
            ->with(['roomType', 'activeTenant'])
            ->when($this->search !== '', function ($q): void {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('room_number', 'like', $term)
                        ->orWhere('name', 'like', $term)
                        ->orWhere('facilities', 'like', $term);
                });
            })
            ->when($this->typeFilter !== '', fn ($q) => $q->where('room_type_id', $this->typeFilter))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->orderBy('room_number');

        return view('livewire.rooms.room-index', [
            'rooms' => $query->paginate(8),
            'roomTypes' => BoardingCache::roomTypes(),
            'trashedCount' => Room::onlyTrashed()->count(),
        ]);
    }
}
