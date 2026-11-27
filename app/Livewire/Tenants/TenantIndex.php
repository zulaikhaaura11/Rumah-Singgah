<?php

namespace App\Livewire\Tenants;

use App\Jobs\CheckLowVacancyJob;
use App\Models\Room;
use App\Models\Tenant;
use App\Services\RoomOccupancyService;
use Closure;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app')]
#[Title('Penghuni')]
class TenantIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $roomFilter = '';

    public bool $showFormModal = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $phone = '';

    public string $entry_date = '';

    public string $room_id = '';

    public bool $showDeleteModal = false;

    public ?int $deletingId = null;

    public string $deletingName = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoomFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'roomFilter']);
        $this->resetPage();
    }

    /**
     * Open modal to register a new tenant.
     */
    public function openCreate(): void
    {
        $this->resetForm();
        $this->entry_date = now()->format('Y-m-d');
        $this->showFormModal = true;
    }

    /**
     * Open modal prefilled for editing an existing tenant.
     */
    public function openEdit(int $tenantId): void
    {
        $tenant = Tenant::query()->findOrFail($tenantId);

        $this->resetValidation();
        $this->editingId = $tenant->id;
        $this->name = $tenant->name;
        $this->phone = $tenant->phone;
        $this->entry_date = $tenant->entry_date?->format('Y-m-d') ?? '';
        $this->room_id = $tenant->room_id ? (string) $tenant->room_id : '';
        $this->showFormModal = true;
    }

    /**
     * Validate and save tenant data while syncing room occupancy status.
     */
    public function save(RoomOccupancyService $occupancyService): void
    {
        $currentTenant = $this->editingId ? Tenant::query()->findOrFail($this->editingId) : null;
        $currentRoomId = $currentTenant?->room_id;

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s]+$/'],
            'entry_date' => ['required', 'date'],
            'room_id' => [
                'nullable',
                'integer',
                'exists:rooms,id',
                function (string $attribute, mixed $value, Closure $fail) use ($currentRoomId): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $room = Room::query()->find((int) $value);
                    if (! $room) {
                        $fail('Kamar yang dipilih tidak ditemukan.');

                        return;
                    }

                    if ($room->id !== $currentRoomId && $room->status !== Room::STATUS_AVAILABLE) {
                        $fail('Hanya kamar berstatus kosong yang dapat dipilih.');
                    }
                },
            ],
        ], [
            'name.required' => 'Nama penghuni wajib diisi.',
            'name.min' => 'Nama penghuni minimal 2 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.min' => 'Nomor HP minimal 8 digit.',
            'phone.regex' => 'Format nomor HP hanya boleh berisi angka, spasi, + atau -.',
            'entry_date.required' => 'Tanggal masuk wajib diisi.',
            'entry_date.date' => 'Format tanggal masuk belum valid.',
            'room_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
        ]);

        $newRoomId = ($validated['room_id'] ?? '') !== '' && $validated['room_id'] !== null
            ? (int) $validated['room_id']
            : null;

        $tenant = $currentTenant ?? new Tenant();
        $tenant->fill([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'entry_date' => $validated['entry_date'],
        ]);

        $occupancyService->syncTenantRoom($tenant, $newRoomId, $currentRoomId);

        CheckLowVacancyJob::dispatch();

        $this->showFormModal = false;
        $this->resetForm();

        $this->dispatch('toast', [
            'message' => $currentTenant ? 'Perubahan tersimpan.' : 'Penghuni berhasil ditambahkan.',
            'type' => 'success',
        ]);
    }

    /**
     * Unassign a tenant from their room and revert the room back to available.
     */
    public function vacateRoom(int $tenantId, RoomOccupancyService $occupancyService): void
    {
        $tenant = Tenant::query()->findOrFail($tenantId);
        $previousRoomId = $tenant->room_id;

        if ($previousRoomId === null) {
            return;
        }

        $occupancyService->syncTenantRoom($tenant, null, $previousRoomId);
        CheckLowVacancyJob::dispatch();

        $this->dispatch('toast', [
            'message' => 'Kamar telah dikosongkan.',
            'type' => 'success',
        ]);
    }

    /**
     * Open confirmation modal before soft-deleting a tenant.
     */
    public function confirmDelete(int $tenantId): void
    {
        $tenant = Tenant::query()->findOrFail($tenantId);
        $this->deletingId = $tenant->id;
        $this->deletingName = $tenant->name;
        $this->showDeleteModal = true;
    }

    /**
     * Soft delete the tenant and release their occupied room if any.
     */
    public function delete(RoomOccupancyService $occupancyService): void
    {
        if ($this->deletingId === null) {
            return;
        }

        $tenant = Tenant::query()->findOrFail($this->deletingId);
        $previousRoomId = $tenant->room_id;

        $tenant->update(['room_id' => null]);
        $tenant->delete();
        $occupancyService->releaseRoomIfEmpty($previousRoomId);

        CheckLowVacancyJob::dispatch();

        $this->showDeleteModal = false;
        $this->reset(['deletingId', 'deletingName']);

        $this->dispatch('toast', [
            'message' => 'Data penghuni dihapus.',
            'type' => 'success',
        ]);
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'name', 'phone', 'entry_date', 'room_id']);
    }

    public function render(): View
    {
        $tenants = Tenant::query()
            ->with(['room.roomType'])
            ->when($this->search !== '', function ($q): void {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhereHas('room', fn ($rq) => $rq->where('name', 'like', $term)->orWhere('room_number', 'like', $term));
                });
            })
            ->when($this->roomFilter === 'assigned', fn ($q) => $q->whereNotNull('room_id'))
            ->when($this->roomFilter === 'unassigned', fn ($q) => $q->whereNull('room_id'))
            ->latest('entry_date')
            ->paginate(8);

        $currentRoomId = $this->editingId
            ? Tenant::query()->whereKey($this->editingId)->value('room_id')
            : null;

        $selectableRooms = Room::query()
            ->with('roomType')
            ->where(function ($q) use ($currentRoomId): void {
                $q->where('status', Room::STATUS_AVAILABLE);
                if ($currentRoomId !== null) {
                    $q->orWhere('id', $currentRoomId);
                }
            })
            ->orderBy('room_number')
            ->get();

        return view('livewire.tenants.tenant-index', [
            'tenants' => $tenants,
            'selectableRooms' => $selectableRooms,
        ]);
    }
}
